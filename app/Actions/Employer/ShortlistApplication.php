<?php

namespace App\Actions\Employer;

use App\Actions\Applications\NotifyApplicationParties;
use App\Enums\ApplicationStatus;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ShortlistApplication
{
    public function handle(User $employerUser, JobApplication $application): JobApplication
    {
        $this->assertOwnsApplication($employerUser, $application);

        if (! in_array($application->status, [ApplicationStatus::Submitted, ApplicationStatus::Viewed], true)) {
            throw ValidationException::withMessages([
                'application' => __('Only submitted or viewed applications can be shortlisted.'),
            ]);
        }

        $saved = DB::transaction(function () use ($application, $employerUser): JobApplication {
            $application->fill([
                'status' => ApplicationStatus::Shortlisted,
                'viewed_at' => $application->viewed_at ?? now(),
            ]);
            $application->save();

            activity()
                ->performedOn($application)
                ->causedBy($employerUser)
                ->withProperties(['status' => ApplicationStatus::Shortlisted->value])
                ->log('application.shortlisted');

            return $application->refresh();
        });

        app(NotifyApplicationParties::class)->shortlisted($saved);

        return $saved;
    }

    protected function assertOwnsApplication(User $employerUser, JobApplication $application): void
    {
        $employer = $employerUser->employer;
        $listing = $application->jobListing;

        if ($employer === null || $listing === null || $listing->employer_id !== $employer->id) {
            throw new AuthorizationException(__('You can only review applicants for your own listings.'));
        }
    }
}
