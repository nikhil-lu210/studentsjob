<?php

namespace App\Listeners;

use App\Actions\Employer\NotifyEmployerOfCollaboration;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Models\User;
use App\Notifications\EmployerCollaborationRequested;
use App\Support\Notifications\PortalNotifier;
use Illuminate\Auth\Events\Verified;

class SendEmployerCollaborationRequests
{
    public function handle(Verified $event): void
    {
        $user = $event->user;
        if (! $user instanceof User || ! $user->hasRole(Role::Employer->value)) {
            return;
        }

        $employer = $user->employer;
        if ($employer === null) {
            return;
        }

        $pending = $employer->collaborations()
            ->where('status', EmployerInstitutionStatus::Pending)
            ->whereHas('institution', fn ($query) => $query->where('is_active', true))
            ->get();

        foreach ($pending as $pivot) {
            $officers = User::role(Role::Institute->value)
                ->where('institution_id', $pivot->institution_id)
                ->get();

            app(PortalNotifier::class)->send($officers, new EmployerCollaborationRequested($employer, $pivot));

            $institution = $pivot->institution;

            if ($institution !== null) {
                app(NotifyEmployerOfCollaboration::class)->requestSent($employer, $institution);
            }
        }
    }
}
