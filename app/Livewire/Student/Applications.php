<?php

namespace App\Livewire\Student;

use App\Actions\Student\AcceptOffer;
use App\Actions\Student\DeclineOffer;
use App\Actions\Student\LeaveJob;
use App\Actions\Student\WithdrawApplication;
use App\Enums\ApplicationStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\JobApplication;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Applications extends Component
{
    use InteractsWithPortal;

    public string $filter = 'all';

    public string $leaveReason = '';

    public ?int $leavingId = null;

    public function mount(): void
    {
        $this->filter = (string) request()->query('filter', 'all');
    }

    public function withdraw(int $id, WithdrawApplication $action): void
    {
        $application = JobApplication::query()->findOrFail($id);
        $action->handle(Auth::user(), $application);
        $this->toast(__('Application withdrawn.'));
    }

    public function accept(int $id, AcceptOffer $action): void
    {
        $application = JobApplication::query()->findOrFail($id);
        $action->handle(Auth::user(), $application);
        $this->toast(__('Offer accepted. You are hired for this role.'));
    }

    public function decline(int $id, DeclineOffer $action): void
    {
        $application = JobApplication::query()->findOrFail($id);
        $action->handle(Auth::user(), $application);
        $this->toast(__('Offer declined.'));
    }

    public function startLeaving(int $id): void
    {
        $this->leavingId = $id;
        $this->leaveReason = '';
        $this->resetValidation();
    }

    public function cancelLeaving(): void
    {
        $this->leavingId = null;
        $this->leaveReason = '';
        $this->resetValidation();
    }

    public function leave(int $id, LeaveJob $action): void
    {
        $application = JobApplication::query()->findOrFail($id);
        $action->handle(Auth::user(), $application, $this->leaveReason);
        $this->leavingId = null;
        $this->leaveReason = '';
        $this->toast(__('You left this job. Those hours no longer count toward your weekly cap.'));
    }

    public function render()
    {
        $profile = Auth::user()?->studentProfile;
        $query = JobApplication::query()
            ->with(['jobListing.sector'])
            ->where('student_profile_id', $profile?->id ?? 0)
            ->latest();

        if ($this->filter !== 'all') {
            $status = ApplicationStatus::tryFrom($this->filter);
            if ($status !== null) {
                $query->where('status', $status);
            }
        }

        return $this->portalView(
            'livewire.student.applications',
            'applications',
            'Applications',
            'My applications',
            [
                'applications' => $query->get(),
                'encoder' => app(JobIdEncoder::class),
                'statuses' => ApplicationStatus::cases(),
            ],
            'Student Portal',
        );
    }
}
