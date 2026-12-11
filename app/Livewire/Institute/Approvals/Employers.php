<?php

namespace App\Livewire\Institute\Approvals;

use App\Actions\Employer\AcceptEmployerCollaboration;
use App\Actions\Employer\RejectEmployerCollaboration;
use App\Enums\EmployerInstitutionStatus;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\EmployerInstitution;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Employers extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;

    public bool $drawerOpen = false;

    public ?int $selectedId = null;

    public string $rejectionReason = '';

    public function openDrawer(?int $id = null): void
    {
        $this->selectedId = $id;
        $this->rejectionReason = '';
        $this->drawerOpen = true;
    }

    public function accept(int $id, AcceptEmployerCollaboration $action): void
    {
        $collaboration = $this->scopedCollaboration($id);
        $action->handle($collaboration, Auth::user());
        $this->drawerOpen = false;
        $this->toast(__('Collaboration accepted.'));
    }

    public function reject(int $id, RejectEmployerCollaboration $action): void
    {
        $collaboration = $this->scopedCollaboration($id);
        $action->handle($collaboration, Auth::user(), $this->rejectionReason);
        $this->drawerOpen = false;
        $this->rejectionReason = '';
        $this->toast(__('Collaboration rejected.'));
    }

    protected function scopedCollaboration(int $id): EmployerInstitution
    {
        return EmployerInstitution::query()
            ->where('institution_id', $this->institutionId())
            ->findOrFail($id);
    }

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;

        $collaborations = collect();

        if ($institutionId !== null) {
            $collaborations = EmployerInstitution::query()
                ->with(['employer.user'])
                ->where('institution_id', $institutionId)
                ->where('status', EmployerInstitutionStatus::Pending)
                ->latest()
                ->get();
        }

        $selected = $this->selectedId
            ? $collaborations->firstWhere('id', $this->selectedId)
            : null;

        return $this->portalView(
            'livewire.institute.approvals.employers',
            'approvals-employers',
            'Approvals',
            'Employers',
            compact('collaborations', 'selected'),
            'Career Office',
        );
    }
}