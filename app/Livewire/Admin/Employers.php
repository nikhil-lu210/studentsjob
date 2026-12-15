<?php

namespace App\Livewire\Admin;

use App\Actions\Employer\ApproveEmployer;
use App\Actions\Employer\RejectEmployer;
use App\Actions\Employer\SuspendEmployer;
use App\Enums\EmployerApprovalStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\Employer;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Employers extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public string $filter = 'pending';

    public bool $drawerOpen = false;

    public ?int $selectedId = null;

    public string $rejectionReason = '';

    public function mount(): void
    {
        $this->filter = (string) request()->query('filter', 'pending');
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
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
        $employers = Employer::query()
            ->with(['user', 'reviewer'])
            ->when($this->filter !== 'all', function ($q): void {
                $status = EmployerApprovalStatus::tryFrom($this->filter);
                if ($status !== null) {
                    $q->where('approval_status', $status);
                }
            })
            ->when(trim($this->search) !== '', function ($q): void {
                $like = '%'.trim($this->search).'%';
                $q->where(function ($inner) use ($like): void {
                    $inner->where('company_name', 'like', $like)
                        ->orWhere('registration_id', 'like', $like)
                        ->orWhere('phone', 'like', $like)
                        ->orWhereHas('user', function ($user) use ($like): void {
                            $user->where('email', 'like', $like)
                                ->orWhere('name', 'like', $like);
                        });
                });
            })
            ->latest()
            ->paginate($this->perPage);

        $selected = $this->selectedId
            ? Employer::query()->with(['user', 'reviewer'])->find($this->selectedId)
            : null;

        return $this->portalView(
            'livewire.admin.employers',
            $this->navKey(),
            'Employers',
            'Employers',
            [
                'employers' => $employers,
                'selected' => $selected,
            ],
            'Super Admin',
        );
    }

    protected function navKey(): string
    {
        return match ($this->filter) {
            'pending' => 'employers-pending',
            'approved' => 'employers-approved',
            'rejected' => 'employers-rejected',
            'suspended' => 'employers-suspended',
            default => 'employers',
        };
    }
}