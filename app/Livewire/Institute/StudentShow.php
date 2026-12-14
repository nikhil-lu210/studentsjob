<?php

namespace App\Livewire\Institute;

use App\Enums\DocumentsStatus;
use App\Enums\StudentStatus;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\AcademicSession;
use App\Models\DegreeType;
use App\Models\Program;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Academic\SyncStudentLifecycle;
use App\Services\Student\StudentAccountPurger;
use App\Services\Student\StudentDocumentRequirements;
use App\Services\Student\StudentDocumentStorage;
use App\Services\Student\StudentDocumentReviewer;
use App\Support\Academic\FindValidProgramRoutine;
use App\Support\Academic\ResolveStudentSemester;
use App\Support\Auth\UniversityEmailGate;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class StudentShow extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;
    use WithFileUploads;

    public int $profileId;

    public string $rejectionReason = '';

    public bool $rejectModalOpen = false;

    public bool $approveModalOpen = false;

    public bool $editing = false;

    public bool $deleteModalOpen = false;

    public string $name = '';

    public string $email = '';

    public string $student_id = '';

    public string $student_status = '';

    public ?int $degree_type_id = null;

    public ?int $program_id = null;

    public ?int $academic_session_id = null;

    public ?int $start_year = null;

    public ?int $max_weekly_hours = null;

    public string $house_address = '';

    public string $phone = '';

    public string $secondary_phone = '';

    public string $emergency_contact_name = '';

    public string $emergency_contact_phone = '';

    public string $preferred_contact_method = '';

    public string $passport_no = '';

    public string $residence_doc_no = '';

    public string $documents_status = '';

    public bool $is_first_semester = false;

    public bool $has_no_job_experience = false;

    public ?TemporaryUploadedFile $cv_upload = null;

    public ?TemporaryUploadedFile $certificate_upload = null;

    public ?TemporaryUploadedFile $transcript_upload = null;

    public ?TemporaryUploadedFile $passport_upload = null;

    public ?TemporaryUploadedFile $residence_upload = null;

    /** @var string 'all'|Mon|Tue|... */
    public string $routineDay = 'all';

    public function mount(StudentProfile|int $profile): void
    {
        $this->profileId = $profile instanceof StudentProfile
            ? (int) $profile->id
            : (int) $profile;

        $this->scopedProfile();
    }

    public function setRoutineDay(string $day): void
    {
        $allowed = ['all', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        if (! in_array($day, $allowed, true)) {
            return;
        }

        $this->routineDay = $day;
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
        $profile = $this->scopedProfile();

        if ($profile->documents_status === DocumentsStatus::Approved) {
            $this->closeApproveModal();

            return;
        }

        $reviewer->approve(Auth::user(), $profile);
        $this->closeApproveModal();
        $this->toast(__('Documents approved.'));
    }

    public function reject(StudentDocumentReviewer $reviewer): void
    {
        try {
            $profile = $this->scopedProfile();
            $reviewer->reject(Auth::user(), $profile, $this->rejectionReason);
        } catch (ValidationException $exception) {
            $this->addError('reason', $exception->errors()['reason'][0] ?? __('A reason is required.'));

            return;
        }

        $this->closeRejectModal();
        $this->toast(__('Documents rejected.'));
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

        $profile = $this->scopedProfile();
        $path = app(StudentDocumentStorage::class)->storeForProfile(
            $profile,
            $file,
            $profile->{$column},
            $property,
        );

        $profile->update([$column => $path]);
        $this->reset($property);
        $this->toast(__('File saved.'));
    }

    public function startEditing(): void
    {
        $profile = $this->scopedProfile();
        $this->name = (string) $profile->user?->name;
        $this->email = (string) $profile->user?->email;
        $this->student_id = (string) $profile->student_id;
        $this->student_status = (string) ($profile->student_status?->value ?? '');
        $this->degree_type_id = $profile->degree_type_id;
        $this->program_id = $profile->program_id;
        $this->academic_session_id = $profile->academic_session_id;
        $this->start_year = $profile->start_year;
        $this->max_weekly_hours = $profile->max_weekly_hours;
        $this->house_address = (string) $profile->house_address;
        $this->phone = (string) $profile->phone;
        $this->secondary_phone = (string) $profile->secondary_phone;
        $this->emergency_contact_name = (string) $profile->emergency_contact_name;
        $this->emergency_contact_phone = (string) $profile->emergency_contact_phone;
        $this->preferred_contact_method = (string) $profile->preferred_contact_method;
        $this->passport_no = (string) $profile->passport_no;
        $this->residence_doc_no = (string) $profile->residence_doc_no;
        $this->documents_status = (string) ($profile->documents_status?->value ?? '');
        $this->is_first_semester = (bool) $profile->is_first_semester;
        $this->has_no_job_experience = (bool) $profile->has_no_job_experience;
        $this->editing = true;
    }

    public function cancelEditing(): void
    {
        $this->editing = false;
        $this->resetErrorBag();
    }

    public function saveStudent(UniversityEmailGate $emailGate, StudentDocumentRequirements $requirements): void
    {
        $profile = $this->scopedProfile();
        $institutionId = $this->institutionId();

        $this->degree_type_id = $this->blankToNull($this->degree_type_id);
        $this->program_id = $this->blankToNull($this->program_id);

        if ($this->program_id !== null) {
            $selectedProgram = Program::query()
                ->where('institution_id', $institutionId)
                ->find($this->program_id);

            if ($selectedProgram !== null) {
                $this->degree_type_id = $selectedProgram->degree_type_id;
            }
        }
        $this->academic_session_id = $this->blankToNull($this->academic_session_id);
        $this->start_year = $this->blankToNull($this->start_year);
        $this->max_weekly_hours = $this->blankToNull($this->max_weekly_hours);
        $this->student_status = $this->student_status === '' ? '' : $this->student_status;

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'student_id' => ['required', 'string', 'max:64'],
            'student_status' => ['required', 'string', Rule::in(array_column(StudentStatus::cases(), 'value'))],
            'degree_type_id' => ['required', 'integer', Rule::exists('degree_types', 'id')->where('institution_id', $institutionId)],
            'program_id' => ['required', 'integer', Rule::exists('programs', 'id')->where(fn ($query) => $query->where('institution_id', $institutionId)->where('degree_type_id', $this->degree_type_id))],
            'academic_session_id' => ['required', 'integer', Rule::exists('academic_sessions', 'id')->where('institution_id', $institutionId)],
            'start_year' => ['required', 'integer', 'min:1990', 'max:'.((int) now()->year + 1)],
            'max_weekly_hours' => ['required', 'integer', 'min:1', 'max:40'],
            'house_address' => ['required', 'string', 'max:500'],
            'phone' => ['required', 'string', 'max:32'],
            'secondary_phone' => ['nullable', 'string', 'max:32'],
            'emergency_contact_name' => ['nullable', 'string', 'max:255'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:32'],
            'preferred_contact_method' => ['required', Rule::in(['email', 'phone', 'whatsapp'])],
            'passport_no' => ['nullable', 'string', 'max:64'],
            'residence_doc_no' => ['nullable', 'string', 'max:64'],
            'documents_status' => ['nullable', Rule::in(['', ...array_column(DocumentsStatus::cases(), 'value')])],
            'is_first_semester' => ['boolean'],
            'has_no_job_experience' => ['boolean'],
        ]);

        $evaluation = $emailGate->evaluate($validated['email']);

        if (! $evaluation->approved || $evaluation->normalizedEmail === null || (int) $evaluation->institutionId !== $institutionId) {
            $this->addError('email', __('Use an email on this institution’s domain.'));

            return;
        }

        if (User::query()->where('email', $evaluation->normalizedEmail)->whereKeyNot($profile->user_id)->exists()) {
            $this->addError('email', __('That email is already in use.'));

            return;
        }

        $idErrors = StudentProfile::studentIdUniquenessErrors($validated['student_id'], $profile->id);

        if ($idErrors !== []) {
            $this->addError('student_id', $idErrors['student_id'][0]);

            return;
        }

        $profile->user?->update([
            'name' => $validated['name'],
            'email' => $evaluation->normalizedEmail,
        ]);

        $status = StudentStatus::from($validated['student_status']);
        $needsResidence = $requirements->requiresResidenceDocument($status);
        $passport = $validated['passport_no'] !== '' ? $validated['passport_no'] : null;
        $residence = $needsResidence && $validated['residence_doc_no'] !== '' ? $validated['residence_doc_no'] : null;
        $documentsStatus = $validated['documents_status'] !== '' ? $validated['documents_status'] : null;

        $attributes = [
            'student_id' => $validated['student_id'],
            'student_status' => $status,
            'degree_type_id' => $validated['degree_type_id'],
            'program_id' => $validated['program_id'],
            'academic_session_id' => $validated['academic_session_id'],
            'start_year' => $validated['start_year'],
            'max_weekly_hours' => $validated['max_weekly_hours'],
            'house_address' => $validated['house_address'],
            'phone' => $validated['phone'],
            'secondary_phone' => $validated['secondary_phone'] ?: null,
            'emergency_contact_name' => $validated['emergency_contact_name'] ?: null,
            'emergency_contact_phone' => $validated['emergency_contact_phone'] ?: null,
            'preferred_contact_method' => $validated['preferred_contact_method'],
            'residence_doc_type' => $needsResidence ? $requirements->residenceDocumentType($status) : null,
            'is_first_semester' => $validated['is_first_semester'],
            'has_no_job_experience' => $validated['has_no_job_experience'],
        ];

        if ($passport !== $profile->passport_no) {
            $attributes['passport_no'] = $passport;
        }

        if ($residence !== $profile->residence_doc_no) {
            $attributes['residence_doc_no'] = $residence;
        }

        $profile->update($attributes);

        $storedStatus = $profile->fresh()->documents_status?->value;

        if ($storedStatus !== $documentsStatus) {
            StudentProfile::query()->whereKey($profile->id)->update([
                'documents_status' => $documentsStatus,
                'documents_reviewed_at' => $documentsStatus === null ? null : now(),
                'documents_reviewed_by' => $documentsStatus === null ? null : Auth::id(),
                'documents_rejection_reason' => $documentsStatus === DocumentsStatus::Rejected->value
                    ? $profile->documents_rejection_reason
                    : null,
            ]);
        }

        $this->syncCurrentEnrolment($profile->fresh(['program.degreeType', 'institution']));
        app(SyncStudentLifecycle::class)->promoteIfFinished($profile->fresh(['user', 'program', 'academicSession', 'institution']));

        $this->editing = false;
        $this->toast(__('Student record updated.'));
    }

    protected function syncCurrentEnrolment(StudentProfile $profile): void
    {
        $education = $profile->educations()
            ->where(function ($query): void {
                $query->where('is_current', true)
                    ->orWhere('is_current_nup_enrolment', true);
            })
            ->first();

        $values = [
            'institution' => $profile->institution?->name,
            'programme' => $profile->program?->name,
            'level' => $profile->program?->degreeType?->name ?? $profile->degreeType?->name,
            'field_of_study' => $profile->program?->name,
            'start_year' => $profile->start_year,
            'is_current' => true,
            'is_current_nup_enrolment' => true,
        ];

        if ($education === null) {
            $profile->educations()->create($values);

            return;
        }

        $education->update($values);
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
        $profile = $this->scopedProfile();
        $user = $profile->user;

        if ($user !== null) {
            $purger->purge($user);
            $user->delete();
        } else {
            $profile->delete();
        }

        $this->redirect(route('institute.students'), navigate: true);
    }

    protected function blankToNull(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (int) $value;
    }

    public function render(
        StudentDocumentRequirements $requirements,
        ResolveStudentSemester $semesterResolver,
        FindValidProgramRoutine $routineFinder,
    ) {
        $profile = $this->scopedProfile();
        $status = $profile->student_status;
        $needsResidence = $status !== null && $requirements->requiresResidenceDocument($status);
        $docs = $profile->documents_status;

        app(SyncStudentLifecycle::class)->promoteIfFinished($profile);
        $profile->unsetRelation('user');
        $profile->load('user');

        $today = Carbon::now()->startOfDay();
        $resolution = $semesterResolver->forProfile($profile, $today);
        $routine = $routineFinder->forProfile($profile, $today);
        $slots = $routine?->slots ?? collect();

        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        $slotsByDay = collect($days)->mapWithKeys(fn (string $day) => [$day => collect()]);
        foreach ($slots as $slot) {
            if (! $slotsByDay->has($slot->day)) {
                continue;
            }
            $slotsByDay[$slot->day] = $slotsByDay[$slot->day]->push($slot);
        }
        $slotsByDay = $slotsByDay->map(
            fn ($daySlots) => $daySlots->sortBy(fn ($s) => (string) $s->start_time)->values()
        );
        $routineCounts = $slotsByDay->map->count();
        $visibleRoutineDays = $this->routineDay === 'all' ? $days : [$this->routineDay];

        $routineSession = $routine?->academicSession;
        if ($routineSession === null && $resolution['academic_session_id']) {
            $routineSession = AcademicSession::query()->find($resolution['academic_session_id']);
        }

        return $this->portalView(
            'livewire.institute.student-show',
            'students',
            'Students',
            $profile->user?->name ?? __('Profile'),
            [
                'profile' => $profile,
                'needsResidence' => $needsResidence,
                'residenceLabel' => $status !== null
                    ? $requirements->residenceDocumentLabel($status)
                    : null,
                'canApprove' => $docs !== DocumentsStatus::Approved,
                'canReject' => $docs !== DocumentsStatus::Rejected,
                'isPending' => $docs === DocumentsStatus::Pending,
                'resolution' => $resolution,
                'routine' => $routine,
                'slotsByDay' => $slotsByDay,
                'routineCounts' => $routineCounts,
                'routineDays' => $days,
                'visibleRoutineDays' => $visibleRoutineDays,
                'routineSession' => $routineSession,
                'totalRoutineSlots' => $slots->count(),
                'degreeTypes' => DegreeType::query()->where('institution_id', $profile->institution_id ?? $this->institutionId())->orderBy('name')->get(),
                'programs' => Program::query()->with('degreeType')->where('institution_id', $profile->institution_id ?? $this->institutionId())->orderBy('name')->get(),
                'sessions' => AcademicSession::query()->where('institution_id', $profile->institution_id ?? $this->institutionId())->orderBy('sort_order')->get(),
            ],
            'Career Office',
        );
    }

    protected function scopedProfile(): StudentProfile
    {
        $institutionId = $this->institutionId();

        return StudentProfile::query()
            ->with([
                'user',
                'degreeType',
                'program',
                'academicSession',
                'institution',
                'educations',
                'experiences',
                'skills',
            ])
            ->forInstitution($institutionId)
            ->whereKey($this->profileId)
            ->firstOrFail();
    }
}
