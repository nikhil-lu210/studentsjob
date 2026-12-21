<?php

namespace App\Actions\Employer;

use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Models\EmployerInstitution;
use App\Models\User;
use App\Support\Text\PlainTextSanitizer;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RejectEmployerCollaboration
{
    public function __construct(
        protected PlainTextSanitizer $sanitizer,
    ) {}

    public function handle(EmployerInstitution $collaboration, User $actor, string $reason): EmployerInstitution
    {
        $this->assertActorMayRespond($actor);
        $this->assertActorOwnsInstitution($collaboration, $actor);

        $cleanReason = $this->sanitizer->clean($reason);

        if (mb_strlen($cleanReason) < 5) {
            throw ValidationException::withMessages([
                'reason' => __('A rejection reason of at least 5 characters is required.'),
            ]);
        }

        $saved = DB::transaction(function () use ($collaboration, $actor, $cleanReason): EmployerInstitution {
            $collaboration->fill([
                'status' => EmployerInstitutionStatus::Rejected,
                'rejection_reason' => $cleanReason,
                'responded_at' => now(),
                'responded_by' => $actor->id,
            ]);
            $collaboration->save();

            activity()
                ->performedOn($collaboration)
                ->causedBy($actor)
                ->withProperties([
                    'status' => EmployerInstitutionStatus::Rejected->value,
                    'employer_id' => $collaboration->employer_id,
                    'institution_id' => $collaboration->institution_id,
                ])
                ->log('employer.collaboration.rejected');

            return $collaboration->refresh();
        });

        $saved->loadMissing(['employer.user', 'institution']);

        if ($saved->employer !== null && $saved->institution !== null) {
            app(NotifyEmployerOfCollaboration::class)->declined(
                $saved->employer,
                $saved->institution,
                $cleanReason,
            );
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
