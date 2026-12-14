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
use App\Services\Student\StudentAccountPurger;
use App\Services\Student\StudentDocumentRequirements;
use App\Services\Student\StudentDocumentReviewer;
use App\Support\Academic\FindValidProgramRoutine;
use App\Support\Academic\ResolveStudentSemester;
use App\Support\Auth\UniversityEmailGate;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class StudentShow extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;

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

        $profile->update([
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
            'passport_no' => $validated['passport_no'] ?: null,
            'residence_doc_no' => $needsResidence ? ($validated['residence_doc_no'] ?: null) : null,
            'residence_doc_type' => $needsResidence ? $requirements->residenceDocumentType($status) : null,
            'documents_status' => $validated['documents_status'] !== '' ? $validated['documents_status'] : null,
            'is_first_semester' => $validated['is_first_semester'],
            'has_no_job_experience' => $validated['has_no_job_experience'],
        ]);

        $this->editing = false;
        $this->toast(__('Student record updated.'));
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
                    ? $requirements->residenceDocumentType($status)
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
