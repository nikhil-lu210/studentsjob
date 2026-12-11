<?php

namespace App\Livewire\Institute;

use App\Actions\Employer\AcceptEmployerCollaboration;
use App\Actions\Employer\RejectEmployerCollaboration;
use App\Enums\EmployerInstitutionStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\EmployerInstitution;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Employers extends Component
{
    use InteractsWithPortal;

    public string $filter = 'pending';

    public bool $drawerOpen = false;

    public ?int $selectedId = null;

    public string $rejectionReason = '';

    public function mount(): void
    {
        $this->filter = (string) request()->query('filter', 'pending');
    }

    public function openDrawer(?int $id = null): void
    {
        $this->selectedId = $id;
        $this->rejectionReason = '';
        $this->drawerOpen = true;
    }

    public function accept(int $id, AcceptEmployerCollaboration $action): void
    {
        $collaboration = EmployerInstitution::query()->findOrFail($id);
        $action->handle($collaboration, Auth::user());
        $this->drawerOpen = false;
        $this->toast(__('Collaboration accepted.'));
    }

    public function reject(int $id, RejectEmployerCollaboration $action): void
    {
        $collaboration = EmployerInstitution::query()->findOrFail($id);
        $action->handle($collaboration, Auth::user(), $this->rejectionReason);
        $this->drawerOpen = false;
        $this->rejectionReason = '';
        $this->toast(__('Collaboration rejected.'));
    }

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;

        $collaborations = collect();

        if ($institutionId !== null) {
            $query = EmployerInstitution::query()
                ->with(['employer.user'])
                ->where('institution_id', $institutionId)
                ->latest();

            if ($this->filter !== 'all') {
                $status = EmployerInstitutionStatus::tryFrom($this->filter);
                if ($status !== null) {
                    $query->where('status', $status);
                }
            }

            $collaborations = $query->get();
        }

        $selected = $this->selectedId
            ? $collaborations->firstWhere('id', $this->selectedId)
            : null;

        return $this->portalView(
            'livewire.institute.employers',
            'employers',
            'Employers',
            'Collaboration requests',
            [
                'collaborations' => $collaborations,
                'selected' => $selected,
            ],
            'Institute Admin',
        );
    }
}