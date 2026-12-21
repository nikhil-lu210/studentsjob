<?php

namespace App\Actions\Employer;

use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Models\EmployerInstitution;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AcceptEmployerCollaboration
{
    public function handle(EmployerInstitution $collaboration, User $actor): EmployerInstitution
    {
        $this->assertActorMayRespond($actor);
        $this->assertActorOwnsInstitution($collaboration, $actor);

        $saved = DB::transaction(function () use ($collaboration, $actor): EmployerInstitution {
            $collaboration->fill([
                'status' => EmployerInstitutionStatus::Accepted,
                'rejection_reason' => null,
                'responded_at' => now(),
                'responded_by' => $actor->id,
            ]);
            $collaboration->save();

            activity()
                ->performedOn($collaboration)
                ->causedBy($actor)
                ->withProperties([
                    'status' => EmployerInstitutionStatus::Accepted->value,
                    'employer_id' => $collaboration->employer_id,
                    'institution_id' => $collaboration->institution_id,
                ])
                ->log('employer.collaboration.accepted');

            return $collaboration->refresh();
        });

        $saved->loadMissing(['employer.user', 'institution']);

        if ($saved->employer !== null && $saved->institution !== null) {
            app(NotifyEmployerOfCollaboration::class)->accepted($saved->employer, $saved->institution);
            app(NotifyInstitutionStudentsOfPartner::class)->handle($saved->employer, $saved->institution);
        }

        return $saved;
    }

    protected function assertActorMayRespond(User $actor): void
    {
        if (! $actor->hasAnyRole([Role::Institute->value, Role::Superadmin->value])) {
            throw ValidationException::withMessages([
                'collaboration' => __('Only Career Office or Super Admin can respond to collaboration requests.'),
            ]);
        }
    }

    protected function assertActorOwnsInstitution(EmployerInstitution $collaboration, User $actor): void
    {
        if ($actor->hasRole(Role::Superadmin->value)) {
            return;
        }

        if ($actor->institution_id !== $collaboration->institution_id) {
            throw new AuthorizationException(__('You can only respond to collaborations for your institution.'));
        }
    }
}
