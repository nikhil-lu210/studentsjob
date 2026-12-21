<?php

namespace App\Livewire\Admin;

use App\Enums\DocumentsStatus;
use App\Enums\IntakeSeason;
use App\Enums\Role;
use App\Enums\StudentStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\AcademicSession;
use App\Models\Institution;
use App\Models\Program;
use App\Models\StudentProfile;
use App\Models\User;
use App\Notifications\PortalNotice;
use App\Services\Student\StudentAccountPurger;
use App\Services\Student\StudentDocumentRequirements;
use App\Services\Student\StudentDocumentReviewer;
use App\Services\Student\StudentDocumentStorage;
use App\Support\Auth\UniversityEmailGate;
use App\Support\Notifications\PortalNotifier;
use App\Support\Student\StudentAcademicSnapshot;
use App\Support\Text\PlainTextSanitizer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class StudentShow extends Component
{
    use InteractsWithPortal;
    use WithFileUploads;

    public StudentProfile $profile;

    #[Url(except: 'personal')]
    public string $tab = 'personal';

    public string $routineDay = 'all';

    public bool $banOpen = false;

    public bool $impersonateOpen = false;

    public string $banReason = '';

    public bool $editOpen = false;

    public string $editName = '';

    public string $editEmail = '';

    public string $editStudentId = '';

    public string $editPhone = '';

    public string $editSecondaryPhone = '';

    public string $editEmergencyName = '';

    public string $editEmergencyPhone = '';

    public string $editPreferred = 'email';

    public string $editAddress = '';

    public string $editInstitutionId = '';

    public string $editProgramId = '';

    public string $editSessionId = '';

    public string $editStartYear = '';

    public string $editHours = '';

    public string $editStatus = '';

    public string $editDocuments = '';

    public string $editIntake = '';

    public bool $editFirstSemester = false;

    public string $editPassport = '';

    public string $editResidence = '';

    public bool $rejectModalOpen = false;

    public bool $approveModalOpen = false;

    public bool $deleteModalOpen = false;

    public string $rejectionReason = '';

    public ?TemporaryUploadedFile $cv_upload = null;

    public ?TemporaryUploadedFile $certificate_upload = null;

    public ?TemporaryUploadedFile $transcript_upload = null;

    public ?TemporaryUploadedFile $passport_upload = null;

    public ?TemporaryUploadedFile $residence_upload = null;

    public function mount(StudentProfile $profile): void
    {
        $this->profile = $profile;

        if (request()->boolean('edit')) {
            $this->openEdit();
        }
    }

    public function showTab(string $tab): void
    {
        if (! in_array($tab, ['personal', 'academic', 'applications', 'documents'], true)) {
            return;
        }

        $this->tab = $tab;
    }

    public function setRoutineDay(string $day): void
    {
        if (! in_array($day, ['all', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'], true)) {
            return;
        }

        $this->routineDay = $day;
    }

    public function openEdit(): void
    {
        $profile = $this->profile->loadMissing('user');
        $this->editName = (string) $profile->user?->name;
        $this->editEmail = (string) $profile->user?->email;
        $this->editStudentId = (string) $profile->student_id;
        $this->editPhone = (string) $profile->phone;
        $this->editSecondaryPhone = (string) $profile->secondary_phone;
        $this->editEmergencyName = (string) $profile->emergency_contact_name;
        $this->editEmergencyPhone = (string) $profile->emergency_contact_phone;
        $this->editPreferred = (string) ($profile->preferred_contact_method ?: 'email');
        $this->editAddress = (string) $profile->house_address;
        $this->editInstitutionId = (string) ($profile->institution_id ?? '');
        $this->editProgramId = (string) ($profile->program_id ?? '');
        $this->editSessionId = (string) ($profile->academic_session_id ?? '');
        $this->editStartYear = (string) ($profile->start_year ?? '');
        $this->editHours = (string) ($profile->max_weekly_hours ?? '');
        $this->editStatus = (string) ($profile->student_status?->value ?? StudentStatus::Cypriot->value);
        $this->editDocuments = (string) ($profile->documents_status?->value ?? DocumentsStatus::Pending->value);
        $this->editIntake = (string) ($profile->intake_season?->value ?? '');
        $this->editFirstSemester = (bool) $profile->is_first_semester;
        $this->editPassport = (string) $profile->passport_no;
        $this->editResidence = (string) $profile->residence_doc_no;
        $this->resetErrorBag();
        $this->editOpen = true;
    }

    public function updatedEditInstitutionId(): void
    {
        $this->editProgramId = '';
        $this->editSessionId = '';
    }

    public function saveStudent(UniversityEmailGate $emailGate, StudentDocumentRequirements $requirements): void
    {
        foreach (['editProgramId', 'editSessionId', 'editStartYear', 'editHours', 'editIntake', 'editPhone', 'editSecondaryPhone', 'editEmergencyName', 'editEmergencyPhone', 'editAddress', 'editPassport', 'editResidence'] as $field) {
            if ($this->{$field} === '') {
                $this->{$field} = null;
            }
        }

        $validated = $this->validate([
            'editName' => ['required', 'string', 'max:255'],
            'editEmail' => ['required', 'string', 'email', 'max:255'],
            'editStudentId' => ['required', 'string', 'max:64'],
            'editPhone' => ['nullable', 'string', 'max:32'],
            'editSecondaryPhone' => ['nullable', 'string', 'max:32'],
            'editEmergencyName' => ['nullable', 'string', 'max:255'],
            'editEmergencyPhone' => ['nullable', 'string', 'max:32'],
            'editPreferred' => ['required', Rule::in(['email', 'phone', 'whatsapp'])],
            'editAddress' => ['nullable', 'string', 'max:500'],
            'editInstitutionId' => ['required', 'integer', Rule::exists('institutions', 'id')],
            'editProgramId' => ['nullable', 'integer', Rule::exists('programs', 'id')->where('institution_id', (int) $this->editInstitutionId)],
            'editSessionId' => ['nullable', 'integer', Rule::exists('academic_sessions', 'id')->where('institution_id', (int) $this->editInstitutionId)],
            'editStartYear' => ['nullable', 'integer', 'min:1990', 'max:'.((int) now()->year + 1)],
            'editHours' => ['nullable', 'integer', 'min:1', 'max:40'],
            'editStatus' => ['required', Rule::in(array_column(StudentStatus::cases(), 'value'))],
            'editDocuments' => ['required', Rule::in(array_column(DocumentsStatus::cases(), 'value'))],
            'editIntake' => ['nullable', Rule::in(array_column(IntakeSeason::cases(), 'value'))],
            'editFirstSemester' => ['boolean'],
            'editPassport' => ['nullable', 'string', 'max:64'],
            'editResidence' => ['nullable', 'string', 'max:64'],
        ]);

        $evaluation = $emailGate->evaluate($validated['editEmail']);
        $institutionId = (int) $validated['editInstitutionId'];

        if (! $evaluation->approved || $evaluation->normalizedEmail === null || (int) $evaluation->institutionId !== $institutionId) {
            throw ValidationException::withMessages([
                'editEmail' => __('Use an email on this institution’s domain.'),
            ]);
        }

        $profile = $this->profile;
        $user = $profile->user;

        if ($user === null) {
            abort(404);
        }

        if (User::query()->where('email', $evaluation->normalizedEmail)->whereKeyNot($user->id)->exists()) {
            throw ValidationException::withMessages([
                'editEmail' => __('That email is already in use.'),
            ]);
        }

        $idErrors = StudentProfile::studentIdUniquenessErrors($validated['editStudentId'], $profile->id);

        if ($idErrors !== []) {
            throw ValidationException::withMessages([
                'editStudentId' => $idErrors['student_id'][0],
            ]);
        }

        $program = filled($validated['editProgramId'])
            ? Program::query()->where('institution_id', $institutionId)->find($validated['editProgramId'])
            : null;

        $status = StudentStatus::from($validated['editStatus']);
        $needsResidence = $requirements->requiresResidenceDocument($status);
        $passport = filled($validated['editPassport']) ? $validated['editPassport'] : null;
        $residence = $needsResidence && filled($validated['editResidence']) ? $validated['editResidence'] : null;

        $user->fill([
            'name' => trim($validated['editName']),
            'email' => $evaluation->normalizedEmail,
            'institution_id' => $institutionId,
        ])->save();

        $attributes = [
            'institution_id' => $institutionId,
            'program_id' => $program?->id,
            'degree_type_id' => $program?->degree_type_id,
            'academic_session_id' => filled($validated['editSessionId']) ? (int) $validated['editSessionId'] : null,
            'student_id' => $validated['editStudentId'],
            'student_status' => $status,
            'documents_status' => DocumentsStatus::from($validated['editDocuments']),
            'residence_doc_type' => $needsResidence ? $requirements->residenceDocumentType($status) : null,
            'intake_season' => filled($validated['editIntake']) ? IntakeSeason::from($validated['editIntake']) : null,
            'start_year' => filled($validated['editStartYear']) ? (int) $validated['editStartYear'] : null,
            'max_weekly_hours' => filled($validated['editHours']) ? (int) $validated['editHours'] : null,
            'phone' => filled($validated['editPhone']) ? $validated['editPhone'] : null,
            'secondary_phone' => filled($validated['editSecondaryPhone']) ? $validated['editSecondaryPhone'] : null,
            'emergency_contact_name' => filled($validated['editEmergencyName']) ? $validated['editEmergencyName'] : null,
            'emergency_contact_phone' => filled($validated['editEmergencyPhone']) ? $validated['editEmergencyPhone'] : null,
            'preferred_contact_method' => $validated['editPreferred'],
            'house_address' => filled($validated['editAddress']) ? $validated['editAddress'] : null,
            'is_first_semester' => $validated['editFirstSemester'],
        ];

        if ($passport !== $profile->passport_no) {
            $attributes['passport_no'] = $passport;
        }

        if ($residence !== $profile->residence_doc_no) {
            $attributes['residence_doc_no'] = $residence;
        }

        $documentsBefore = $profile->documents_status?->value;
        $profile->fill($attributes)->save();
        app(StudentDocumentReviewer::class)->notifyIfChanged(
            $profile->fresh(),
            $documentsBefore,
            $profile->documents_status?->value,
        );

        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->withProperties(['student_profile_id' => $profile->id])
            ->log('student.updated');

        $this->profile->refresh()->load(['user', 'institution', 'program', 'degreeType', 'academicSession']);
        $this->editOpen = false;
        $this->toast(__('Student updated.'));
    }

    public function openBan(): void
    {
        $this->banReason = '';
        $this->resetErrorBag();
        $this->banOpen = true;
    }

    public function banStudent(PlainTextSanitizer $sanitizer, PortalNotifier $notifier): void
    {
        $reason = $sanitizer->clean($this->banReason);

        if (mb_strlen($reason) < 5) {
            throw ValidationException::withMessages([
                'banReason' => __('A reason of at least 5 characters is required.'),
            ]);
        }

        $user = $this->profile->user;
        if ($user === null || $user->hasRole(Role::Superadmin->value) || $user->is(Auth::user())) {
            abort(403);
        }

        $user->banned_at = now();
        $user->save();
        DB::table('sessions')->where('user_id', $user->id)->delete();

        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->withProperties(['reason' => $reason, 'student_profile_id' => $this->profile->id])
            ->log('student.banned');

        $notifier->send($user, new PortalNotice(
            __('Account suspended'),
            __('Your account was suspended. :reason', ['reason' => $reason]),
            '/login',
            __('Sign in'),
        ));

        $this->banOpen = false;
        $this->profile->refresh()->load('user');
        $this->toast(__('Student banned. They can no longer sign in.'));
    }

    public function unbanStudent(PortalNotifier $notifier): void
    {
        $user = $this->profile->user;
        if ($user === null) {
            abort(404);
        }

        $user->banned_at = null;
        $user->save();

        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->log('student.unbanned');

        $notifier->send($user, new PortalNotice(
            __('Account restored'),
            __('Your account can sign in again.'),
            '/login',
            __('Sign in'),
        ));

        $this->profile->refresh()->load('user');
        $this->toast(__('Student restored.'));
    }

    public function openApproveModal(): void
    {
        $this->approveModalOpen = true;
    }

    public function closeApproveModal(): void
    {
        $this->approveModalOpen = false;
    }

    public function approve(StudentDocumentReviewer $reviewer): void
    {
        if ($this->profile->documents_status === DocumentsStatus::Approved) {
            $this->closeApproveModal();

            return;
        }

        $reviewer->approve(Auth::user(), $this->profile);
        $this->profile->refresh();
        $this->closeApproveModal();
        $this->toast(__('Documents approved.'));
    }

    public function openRejectModal(): void
    {
        $this->rejectionReason = '';
        $this->resetErrorBag('reason');
        $this->rejectModalOpen = true;
    }

    public function closeRejectModal(): void
    {
        $this->rejectModalOpen = false;
        $this->rejectionReason = '';
        $this->resetErrorBag('reason');
    }

    public function reject(StudentDocumentReviewer $reviewer): void
    {
        try {
            $reviewer->reject(Auth::user(), $this->profile, $this->rejectionReason);
        } catch (ValidationException $exception) {
            $this->addError('reason', $exception->errors()['reason'][0] ?? __('A reason is required.'));

            return;
        }

        $this->profile->refresh();
        $this->closeRejectModal();
        $this->toast(__('Documents rejected.'));
    }

    public function openDeleteModal(): void
    {
        $this->deleteModalOpen = true;
    }

    public function closeDeleteModal(): void
    {
        $this->deleteModalOpen = false;
    }

    public function deleteStudent(StudentAccountPurger $purger): void
    {
        $user = $this->profile->user;

        if ($user !== null) {
            $purger->purge($user);
            $user->delete();
        } else {
            $this->profile->delete();
        }

        $this->redirect(route('admin.students'), navigate: true);
    }

    public function updatedCvUpload(): void
    {
        $this->storeStudentFile('cv_path', $this->cv_upload, 'cv_upload');
    }

    public function updatedCertificateUpload(): void
    {
        $this->storeStudentFile('certificate_path', $this->certificate_upload, 'certificate_upload');
    }

    public function updatedTranscriptUpload(): void
    {
        $this->storeStudentFile('transcript_path', $this->transcript_upload, 'transcript_upload');
    }

    public function updatedPassportUpload(): void
    {
        $this->storeStudentFile('passport_document_path', $this->passport_upload, 'passport_upload');
    }

    public function updatedResidenceUpload(): void
    {
        $this->storeStudentFile('residence_document_path', $this->residence_upload, 'residence_upload');
    }

    protected function storeStudentFile(string $column, ?TemporaryUploadedFile $file, string $property): void
    {
        if ($file === null) {
            return;
        }

        $path = app(StudentDocumentStorage::class)->storeForProfile(
            $this->profile,
            $file,
            $this->profile->{$column},
            $property,
        );

        $this->profile->update([$column => $path]);
        $this->reset($property);
        $this->profile->refresh();
        $this->toast(__('File saved.'));
    }

    public function render(StudentDocumentRequirements $requirements, StudentAcademicSnapshot $snapshot)
    {
        $this->profile->loadMissing([
            'user.roles',
            'institution',
            'program',
            'degreeType',
            'academicSession',
            'educations',
            'experiences',
            'skills.skill',
            'availabilityPeriods',
            'documentsReviewedBy',
        ]);

        $status = $this->profile->student_status;
        $institutionId = $this->editOpen ? (int) $this->editInstitutionId : 0;
        $academic = $snapshot->forProfile($this->profile, Carbon::now()->startOfDay());

        return $this->portalView(
            'livewire.admin.student-show',
            'students',
            'Students',
            $this->profile->user?->name ?: __('Student'),
            [
                'profile' => $this->profile,
                'applications' => $this->profile->jobApplications()
                    ->with(['jobListing.employer'])
                    ->latest('id')
                    ->get(),
                'needsResidence' => $status !== null && $requirements->requiresResidenceDocument($status),
                'residenceLabel' => $status !== null ? $requirements->residenceDocumentLabel($status) : null,
                ...$academic,
                'institutions' => $this->editOpen ? Institution::query()->orderBy('name')->get(['id', 'name']) : collect(),
                'programs' => $this->editOpen && $institutionId > 0
                    ? Program::query()->where('institution_id', $institutionId)->orderBy('name')->get(['id', 'name'])
                    : collect(),
                'sessions' => $this->editOpen && $institutionId > 0
                    ? AcademicSession::query()->where('institution_id', $institutionId)->orderBy('sort_order')->orderBy('name')->get(['id', 'name'])
                    : collect(),
            ],
            'Super Admin',
        );
    }
}
