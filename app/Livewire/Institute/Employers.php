<?php

namespace App\Livewire\Institute;

use App\Actions\Employer\ApproveEmployer;
use App\Actions\Employer\RejectEmployer;
use App\Actions\Employer\SuspendEmployer;
use App\Enums\EmployerApprovalStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\Employer;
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

    public function approve(int $id, ApproveEmployer $action): void
    {
        $employer = Employer::query()->findOrFail($id);
        $action->handle($employer, Auth::user());
        $this->drawerOpen = false;
        $this->toast(__('Employer approved.'));
    }

    public function reject(int $id, RejectEmployer $action): void
    {
        $employer = Employer::query()->findOrFail($id);
        $action->handle($employer, Auth::user(), $this->rejectionReason);
        $this->drawerOpen = false;
        $this->rejectionReason = '';
        $this->toast(__('Employer rejected.'));
    }

    public function suspend(int $id, SuspendEmployer $action): void
    {
        $employer = Employer::query()->findOrFail($id);
        $action->handle($employer, Auth::user(), $this->rejectionReason);
        $this->drawerOpen = false;
        $this->rejectionReason = '';
        $this->toast(__('Employer suspended. Live listings unpublished.'));
    }

    public function render()
    {
        $query = Employer::query()->with(['user', 'reviewer'])->latest();

        if ($this->filter !== 'all') {
            $status = EmployerApprovalStatus::tryFrom($this->filter);
            if ($status !== null) {
                $query->where('approval_status', $status);
            }
        }

        $employers = $query->get();
        $selected = $this->selectedId
            ? $employers->firstWhere('id', $this->selectedId)
            : null;

        return $this->portalView(
            'livewire.institute.employers',
            'employers',
            'Employers',
            'Employers Workspace',
            [
                'employers' => $employers,
                'selected' => $selected,
            ],
            'Institute Admin',
        );
    }
}
