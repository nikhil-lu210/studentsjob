<?php

namespace App\Livewire\Institute;

use App\Actions\Employer\SuspendEmployer;
use App\Enums\EmployerInstitutionStatus;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\EmployerInstitution;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Employers extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;

    public bool $drawerOpen = false;

    public ?int $selectedId = null;

    public string $suspendReason = '';

    public function openDrawer(?int $id = null): void
    {
        $this->selectedId = $id;
        $this->suspendReason = '';
        $this->drawerOpen = true;
    }

    public function suspend(int $collaborationId, SuspendEmployer $action): void
    {
        $collaboration = EmployerInstitution::query()
            ->with('employer')
            ->where('institution_id', $this->institutionId())
            ->where('status', EmployerInstitutionStatus::Accepted)
            ->findOrFail($collaborationId);

        try {
            $action->handle($collaboration->employer, Auth::user(), $this->suspendReason);
        } catch (ValidationException $exception) {
            $first = collect($exception->errors())->flatten()->first();
            $this->addError('reason', $first ?? __('Could not suspend employer.'));

            return;
        }

        $this->drawerOpen = false;
        $this->suspendReason = '';
        $this->toast(__('Employer suspended.'));
    }

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;

        $collaborations = collect();

        if ($institutionId !== null) {
            $collaborations = EmployerInstitution::query()
                ->with(['employer.user'])
                ->where('institution_id', $institutionId)
                ->where('status', EmployerInstitutionStatus::Accepted)
                ->latest()
                ->get();
        }

        $selected = $this->selectedId
            ? $collaborations->firstWhere('id', $this->selectedId)
            : null;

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