<?php

namespace App\Livewire\Institute\Approvals;

use App\Actions\Institute\ConfirmInternshipMatch;
use App\Actions\Institute\RejectInternshipMatch;
use App\Enums\ApplicationStatus;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Internships extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;

    public string $rejectReason = '';

    protected function scopedApplication(int $id): JobApplication
    {
        return JobApplication::query()
            ->where('status', ApplicationStatus::Accepted)
            ->where('internship_awaiting_confirmation', true)
            ->whereHas('studentProfile', fn ($profile) => $profile->where('institution_id', $this->institutionId()))
            ->findOrFail($id);
    }

    public function confirm(int $id, ConfirmInternshipMatch $action): void
    {
        $action->handle(Auth::user(), $this->scopedApplication($id));
        $this->toast(__('Internship match confirmed. Hours now count.'));
    }

    public function reject(int $id, RejectInternshipMatch $action): void
    {
        $action->handle(Auth::user(), $this->scopedApplication($id), $this->rejectReason);
        $this->rejectReason = '';
        $this->toast(__('Internship match rejected.'));
    }

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;

        $pending = collect();

        if ($institutionId !== null) {
            $pending = JobApplication::query()
                ->with(['jobListing', 'studentProfile.user'])
                ->where('status', ApplicationStatus::Accepted)
                ->where('internship_awaiting_confirmation', true)
                ->whereHas('studentProfile', fn ($profile) => $profile->where('institution_id', $institutionId))
                ->latest('decided_at')
                ->get();
        }

        return $this->portalView(
            'livewire.institute.approvals.internships',
            'approvals-internships',
            'Approvals',
            'Internship confirmations',
            compact('pending'),
            'Career Office',
        );
    }
}