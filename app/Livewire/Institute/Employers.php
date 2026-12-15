<?php

namespace App\Livewire\Institute;

use App\Actions\Employer\EndEmployerCollaboration;
use App\Actions\Employer\ReportEmployer;
use App\Enums\EmployerApprovalStatus;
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

    public string $filter = 'all';

    public bool $drawerOpen = false;

    public ?int $selectedId = null;

    public string $note = '';

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function openDrawer(?int $id = null): void
    {
        $this->selectedId = $id;
        $this->note = '';
        $this->resetErrorBag();
        $this->drawerOpen = true;
    }

    public function closeDrawer(): void
    {
        $this->drawerOpen = false;
        $this->selectedId = null;
        $this->note = '';
        $this->resetErrorBag();
    }

    public function endCollaboration(int $collaborationId, EndEmployerCollaboration $action): void
    {
        $collaboration = $this->acceptedCollaboration($collaborationId);

        try {
            $action->handle($collaboration, Auth::user(), $this->note);
        } catch (ValidationException $exception) {
            $first = collect($exception->errors())->flatten()->first();
            $this->addError('reason', $first ?? __('Could not end this collaboration.'));

            return;
        }

        $this->closeDrawer();
        $this->toast(__('Collaboration ended. This employer is no longer a partner.'));
    }

    public function report(int $collaborationId, ReportEmployer $action): void
    {
        $collaboration = $this->acceptedCollaboration($collaborationId);

        try {
            $action->handle($collaboration->employer, Auth::user(), $this->note);
        } catch (ValidationException $exception) {
            $first = collect($exception->errors())->flatten()->first();
            $this->addError('reason', $first ?? __('Could not send this report.'));

            return;
        }

        $this->closeDrawer();
        $this->toast(__('Report sent to the Super Admin.'));
    }

    protected function acceptedCollaboration(int $collaborationId): EmployerInstitution
    {
        return EmployerInstitution::query()
            ->with('employer')
            ->where('institution_id', $this->institutionId())
            ->where('status', EmployerInstitutionStatus::Accepted)
            ->findOrFail($collaborationId);
    }

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;

        $collaborations = EmployerInstitution::query()
            ->with([
                'employer' => fn ($q) => $q->withCount('jobListings')->with('user'),
            ])
            ->when($institutionId === null, fn ($q) => $q->whereRaw('1 = 0'))
            ->when($institutionId !== null, fn ($q) => $q
                ->where('institution_id', $institutionId)
                ->where('status', EmployerInstitutionStatus::Accepted))
            ->when($this->filter === 'approved', function ($q): void {
                $q->whereHas(
                    'employer',
                    fn ($employer) => $employer->where('approval_status', EmployerApprovalStatus::Approved),
                );
            })
            ->when($this->filter === 'suspended', function ($q): void {
                $q->whereHas(
                    'employer',
                    fn ($employer) => $employer->where('approval_status', EmployerApprovalStatus::Suspended),
                );
            })
            ->when(trim($this->search) !== '', function ($q): void {
                $like = '%'.trim($this->search).'%';
                $q->whereHas('employer', function ($employer) use ($like): void {
                    $employer->where(function ($inner) use ($like): void {
                        $inner->where('company_name', 'like', $like)
                            ->orWhere('phone', 'like', $like)
                            ->orWhere('registration_id', 'like', $like)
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
                ->where('status', EmployerInstitutionStatus::Accepted)
                ->find($this->selectedId);
        }

        return $this->portalView(
            'livewire.institute.employers-directory',
            'employers',
            'Employers',
            'Partners',
            compact('collaborations', 'selected'),
            'Career Office',
        );
    }
}
