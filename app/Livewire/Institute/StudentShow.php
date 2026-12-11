<?php

namespace App\Livewire\Institute;

use App\Enums\DocumentsStatus;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\AcademicSession;
use App\Models\StudentProfile;
use App\Services\Student\StudentDocumentRequirements;
use App\Services\Student\StudentDocumentReviewer;
use App\Support\Academic\FindValidProgramRoutine;
use App\Support\Academic\ResolveStudentSemester;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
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
            ->where(function ($query) use ($institutionId): void {
                $query->where('institution_id', $institutionId)
                    ->orWhereHas('user', fn ($user) => $user->where('institution_id', $institutionId));
            })
            ->whereKey($this->profileId)
            ->firstOrFail();
    }
}
