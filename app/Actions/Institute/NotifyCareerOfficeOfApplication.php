<?php

namespace App\Actions\Institute;

use App\Enums\Role;
use App\Models\JobApplication;
use App\Models\User;
use App\Notifications\CareerOfficeApplicationReceived;
use Illuminate\Support\Facades\Notification;

class NotifyCareerOfficeOfApplication
{
    public function handle(JobApplication $application): void
    {
        $application->loadMissing('jobListing');
        $institutionId = $application->jobListing?->posted_by_institution_id;

        if ($institutionId === null) {
            return;
        }

        $officers = User::query()
            ->role(Role::Institute->value)
            ->where('institution_id', $institutionId)
            ->get();

        if ($officers->isEmpty()) {
            return;
        }

        $notice = new CareerOfficeApplicationReceived($application);
        Notification::send($officers, $notice);

        try {
            config(['mail.mailers.smtp.timeout' => 3]);
            Notification::sendNow($officers, $notice, ['mail']);
        } catch (\Throwable $exception) {
            report($exception);
        }
    }
}
