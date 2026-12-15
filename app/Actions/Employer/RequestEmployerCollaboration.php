<?php

namespace App\Actions\Employer;

use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\User;
use App\Notifications\EmployerCollaborationRequested;
use App\Support\Notifications\PortalNotifier;

class RequestEmployerCollaboration
{
    public function __construct(
        protected NotifyEmployerOfCollaboration $notifyEmployer,
        protected PortalNotifier $notifier,
    ) {}

    public function handle(Employer $employer, Institution $institution, ?User $actor = null): string
    {
        if (! $institution->is_active) {
            return __('This institution is not open for a new request.');
        }

        $collaboration = EmployerInstitution::query()->firstOrNew([
            'employer_id' => $employer->id,
            'institution_id' => $institution->id,
        ]);

        if ($collaboration->exists && $collaboration->status === EmployerInstitutionStatus::Accepted) {
            return __('You are already a partner of this institution.');
        }

        if ($collaboration->exists && $collaboration->status === EmployerInstitutionStatus::Pending) {
            return __('A request is already waiting with this institution.');
        }

        $collaboration->fill([
            'status' => EmployerInstitutionStatus::Pending,
            'rejection_reason' => null,
            'responded_at' => null,
            'responded_by' => null,
        ]);
        $collaboration->save();

        activity()
            ->causedBy($actor)
            ->performedOn($collaboration)
            ->withProperties([
                'employer_id' => $employer->id,
                'institution_id' => $institution->id,
            ])
            ->log('employer.collaboration.requested');

        $officers = User::role(Role::Institute->value)
            ->where('institution_id', $institution->id)
            ->get();

        $this->notifier->send($officers, new EmployerCollaborationRequested($employer, $collaboration));
        $this->notifyEmployer->requestSent($employer, $institution);

        return __('Collaboration request sent to :institution.', ['institution' => $institution->name]);
    }
}
