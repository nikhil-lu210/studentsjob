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

class EndEmployerCollaboration
{
    public function __construct(
        protected PlainTextSanitizer $sanitizer,
    ) {}

    public function handle(EmployerInstitution $collaboration, User $actor, string $reason): EmployerInstitution
    {
        if (! $actor->hasAnyRole([Role::Institute->value, Role::Superadmin->value])) {
            throw ValidationException::withMessages([
                'collaboration' => __('Only the Career Office can end a collaboration.'),
            ]);
        }

        if (! $actor->hasRole(Role::Superadmin->value) && $actor->institution_id !== $collaboration->institution_id) {
            throw new AuthorizationException(__('You can only end collaborations for your institution.'));
        }

        if ($collaboration->status !== EmployerInstitutionStatus::Accepted) {
            throw ValidationException::withMessages([
                'collaboration' => __('Only an active collaboration can be ended.'),
            ]);
        }

        $cleanReason = $this->sanitizer->clean($reason);

        if (mb_strlen($cleanReason) < 5) {
            throw ValidationException::withMessages([
                'reason' => __('A reason of at least 5 characters is required.'),
            ]);
        }

        $saved = DB::transaction(function () use ($collaboration, $actor, $cleanReason): EmployerInstitution {
            $collaboration->fill([
                'status' => EmployerInstitutionStatus::Ended,
                'rejection_reason' => $cleanReason,
                'responded_at' => now(),
                'responded_by' => $actor->id,
            ]);
            $collaboration->save();

            activity()
                ->performedOn($collaboration)
                ->causedBy($actor)
                ->withProperties([
                    'status' => EmployerInstitutionStatus::Ended->value,
                    'employer_id' => $collaboration->employer_id,
                    'institution_id' => $collaboration->institution_id,
                ])
                ->log('employer.collaboration.ended');

            return $collaboration->refresh();
        });

        $saved->loadMissing(['employer.user', 'institution']);

        if ($saved->employer !== null && $saved->institution !== null) {
            app(NotifyEmployerOfCollaboration::class)->ended(
                $saved->employer,
                $saved->institution,
                $cleanReason,
            );
        }

        return $saved;
    }
}
