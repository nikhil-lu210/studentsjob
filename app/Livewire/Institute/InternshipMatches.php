<?php

namespace App\Livewire\Institute;

use App\Actions\Institute\ConfirmInternshipMatch;
use App\Actions\Institute\RejectInternshipMatch;
use App\Enums\ApplicationStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class InternshipMatches extends Component
{
    use InteractsWithPortal;

    public string $rejectReason = '';

    public function confirm(int $id, ConfirmInternshipMatch $action): void
    {
        $action->handle(Auth::user(), JobApplication::query()->findOrFail($id));
        $this->toast(__('Internship match confirmed. Hours now count.'));
    }

    public function reject(int $id, RejectInternshipMatch $action): void
    {
        $action->handle(Auth::user(), JobApplication::query()->findOrFail($id), $this->rejectReason);
        $this->rejectReason = '';
        $this->toast(__('Internship match rejected.'));
    }

    public function render()
    {
        $pending = JobApplication::query()
            ->with(['jobListing', 'studentProfile.user'])
            ->where('status', ApplicationStatus::Accepted)
            ->where('internship_awaiting_confirmation', true)
            ->latest('decided_at')
            ->get();

        return $this->portalView(
            'livewire.institute.internship-matches',
            'internships',
            'Internships',
            'Internship matches',
            ['pending' => $pending],
            'Institute Admin',
        );
    }
}
