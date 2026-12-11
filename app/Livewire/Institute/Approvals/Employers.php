<?php

namespace App\Livewire\Institute\Approvals;

use App\Actions\Employer\AcceptEmployerCollaboration;
use App\Actions\Employer\RejectEmployerCollaboration;
use App\Enums\EmployerInstitutionStatus;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\EmployerInstitution;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Employers extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;
    use WithSearchableTable;

    public bool $drawerOpen = false;

    public ?int $selectedId = null;

    public string $rejectionReason = '';

    public function openDrawer(?int $id = null): void
    {
        $this->selectedId = $id;
        $this->rejectionReason = '';
        $this->resetErrorBag();
        $this->drawerOpen = true;
    }

    public function closeDrawer(): void
    {
        $this->drawerOpen = false;
        $this->selectedId = null;
        $this->rejectionReason = '';
        $this->resetErrorBag();
    }

    public function accept(int $id, AcceptEmployerCollaboration $action): void
    {
        $collaboration = $this->scopedCollaboration($id);
        $action->handle($collaboration, Auth::user());
        $this->closeDrawer();
        $this->toast(__('Collaboration accepted.'));
    }

    public function reject(int $id, RejectEmployerCollaboration $action): void
    {
        try {
            $collaboration = $this->scopedCollaboration($id);
            $action->handle($collaboration, Auth::user(), $this->rejectionReason);
        } catch (ValidationException $exception) {
            $this->addError('reason', collect($exception->errors())->flatten()->first() ?? __('A reason is required.'));

            return;
        }

        $this->closeDrawer();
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

        $collaborations = EmployerInstitution::query()
            ->with(['employer.user'])
            ->when($institutionId === null, fn ($q) => $q->whereRaw('1 = 0'))
            ->when($institutionId !== null, fn ($q) => $q
                ->where('institution_id', $institutionId)
                ->where('status', EmployerInstitutionStatus::Pending))
            ->when(trim($this->search) !== '', function ($q): void {
                $like = '%'.trim($this->search).'%';
                $q->whereHas('employer', function ($employer) use ($like): void {
                    $employer->where(function ($inner) use ($like): void {
                        $inner->where('company_name', 'like', $like)
                            ->orWhere('phone', 'like', $like)
                            ->orWhereHas('user', function ($user) use ($like): void {
                                $user->where('email', 'like', $like)
                                    ->orWhere('name', 'like', $like);
                            });
                    });
                });
            })
            ->latest()
            ->paginate($this->perPage);

        $selected = null;
        if ($this->selectedId !== null && $institutionId !== null) {
            $selected = EmployerInstitution::query()
                ->with(['employer.user'])
                ->where('institution_id', $institutionId)
                ->where('status', EmployerInstitutionStatus::Pending)
                ->find($this->selectedId);
        }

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