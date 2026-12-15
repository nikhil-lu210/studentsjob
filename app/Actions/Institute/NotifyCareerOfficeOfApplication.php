<?php

namespace App\Actions\Institute;

use App\Enums\Role;
use App\Models\JobApplication;
use App\Models\User;
use App\Notifications\CareerOfficeApplicationReceived;
use App\Support\Notifications\PortalNotifier;

class NotifyCareerOfficeOfApplication
{
    public function __construct(protected PortalNotifier $notifier) {}

    public function handle(JobApplication $application): void
    {
        $application->loadMissing(['jobListing', 'studentProfile']);
        $institutionIds = collect([
            $application->jobListing?->posted_by_institution_id,
            $application->studentProfile?->institution_id,
        ])->filter()->unique()->values();

        if ($institutionIds->isEmpty()) {
            return;
        }

        $officers = User::query()
            ->role(Role::Institute->value)
            ->whereIn('institution_id', $institutionIds)
            ->get();

        $this->notifier->send($officers, new CareerOfficeApplicationReceived($application));
    }
}
