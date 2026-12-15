<?php

namespace App\Livewire\Institute;

use App\Actions\Employer\NotifyEmployerOfCollaboration;
use App\Actions\Employer\NotifyInstitutionStudentsOfPartner;
use App\Enums\EmployerApprovalStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CollaborateEmployer extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;
    use WithSearchableTable;

    public function collaborate(int $employerId): void
    {
        $institutionId = $this->institutionId();

        $employer = Employer::query()
            ->whereKey($employerId)
            ->where('approval_status', EmployerApprovalStatus::Approved)
            ->firstOrFail();

        $collaboration = EmployerInstitution::query()->firstOrNew([
            'employer_id' => $employer->id,
            'institution_id' => $institutionId,
        ]);

        if ($collaboration->exists && $collaboration->status === EmployerInstitutionStatus::Accepted) {
            $this->toast(__('This employer is already a partner.'));

            return;
        }

        $collaboration->fill([
            'status' => EmployerInstitutionStatus::Accepted,
            'rejection_reason' => null,
            'responded_at' => now(),
            'responded_by' => Auth::id(),
        ]);
        $collaboration->save();

        activity()
            ->causedBy(Auth::user())
            ->performedOn($collaboration)
            ->withProperties([
                'employer_id' => $employer->id,
                'institution_id' => $institutionId,
            ])
            ->log('employer.collaboration.started');

        $institution = Institution::query()->find($institutionId);

        if ($institution !== null) {
            $employer->loadMissing('user');
            app(NotifyEmployerOfCollaboration::class)->started($employer, $institution);
            app(NotifyInstitutionStudentsOfPartner::class)->handle($employer, $institution);
        }

        $this->toast(__('Collaboration started.'));
    }

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;
        $term = trim($this->search);

        $employers = Employer::query()
            ->with('user')
            ->where('approval_status', EmployerApprovalStatus::Approved)
            ->when($institutionId === null, fn ($query) => $query->whereRaw('1 = 0'))
            ->when($institutionId !== null, function ($query) use ($institutionId): void {
                $query->whereDoesntHave('collaborations', function ($collaboration) use ($institutionId): void {
                    $collaboration->where('institution_id', $institutionId)
                        ->where('status', EmployerInstitutionStatus::Accepted);
                });
            })
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('company_name', 'like', $like)
                        ->orWhere('registration_id', 'like', $like)
                        ->orWhereHas('user', fn ($user) => $user->where('email', 'like', $like));
                });
            })
            ->orderBy('company_name')
            ->paginate($this->perPage);

        return $this->portalView(
            'livewire.institute.collaborate-employer',
            'employers-collaborate',
            'Employers',
            'Collaborate New',
            compact('employers'),
            'Career Office',
        );
    }
}
