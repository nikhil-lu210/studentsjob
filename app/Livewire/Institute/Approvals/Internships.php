<?php

namespace App\Livewire\Institute\Approvals;

use App\Actions\Institute\ConfirmInternshipMatch;
use App\Actions\Institute\RejectInternshipMatch;
use App\Enums\ApplicationStatus;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\JobApplication;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Internships extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;
    use WithSearchableTable;

    public bool $drawerOpen = false;

    public ?int $selectedApplicationId = null;

    public string $rejectReason = '';

    public function openDrawer(int $applicationId): void
    {
        $this->selectedApplicationId = $applicationId;
        $this->rejectReason = '';
        $this->resetErrorBag();
        $this->drawerOpen = true;
    }

    public function closeDrawer(): void
    {
        $this->drawerOpen = false;
        $this->selectedApplicationId = null;
        $this->rejectReason = '';
        $this->resetErrorBag();
    }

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
        $this->closeDrawer();
        $this->toast(__('Internship match confirmed. Hours now count.'));
    }

    public function reject(int $id, RejectInternshipMatch $action): void
    {
        $action->handle(Auth::user(), $this->scopedApplication($id), $this->rejectReason);
        $this->closeDrawer();
        $this->toast(__('Internship match rejected.'));
    }

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;

        $pending = JobApplication::query()
            ->with(['jobListing.employer', 'studentProfile.user'])
            ->when($institutionId === null, fn ($q) => $q->whereRaw('1 = 0'))
            ->when($institutionId !== null, function ($q) use ($institutionId): void {
                $q->where('status', ApplicationStatus::Accepted)
                    ->where('internship_awaiting_confirmation', true)
                    ->whereHas('studentProfile', fn ($profile) => $profile->where('institution_id', $institutionId));
            })
            ->when(trim($this->search) !== '', function ($q): void {
                $like = '%'.trim($this->search).'%';
                $q->where(function ($inner) use ($like): void {
                    $inner->whereHas('studentProfile.user', function ($user) use ($like): void {
                        $user->where('name', 'like', $like)
                            ->orWhere('email', 'like', $like);
                    })
                        ->orWhereHas('jobListing', function ($listing) use ($like): void {
                            $listing->where('title', 'like', $like)
                                ->orWhere('company_name', 'like', $like);
                        });
                });
            })
            ->latest('decided_at')
            ->paginate($this->perPage);

        $selected = null;
        if ($this->selectedApplicationId !== null && $institutionId !== null) {
            $selected = JobApplication::query()
                ->with(['jobListing.employer', 'studentProfile.user'])
                ->where('status', ApplicationStatus::Accepted)
                ->where('internship_awaiting_confirmation', true)
                ->whereHas('studentProfile', fn ($profile) => $profile->where('institution_id', $institutionId))
                ->find($this->selectedApplicationId);
        }

        return $this->portalView(
            'livewire.institute.approvals.internships',
            'approvals-internships',
            'Applications',
            'Internship confirmations',
            [
                'pending' => $pending,
                'selected' => $selected,
                'encoder' => app(JobIdEncoder::class),
            ],
            'Career Office',
        );
    }
}
