<?php

namespace App\Actions\Employer;

use App\Enums\ApplicationStatus;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

class MarkApplicationViewed
{
    public function handle(User $employerUser, JobApplication $application): JobApplication
    {
        $this->assertOwnsApplication($employerUser, $application);

        if ($application->status !== ApplicationStatus::Submitted) {
            return $application;
        }

        return DB::transaction(function () use ($application, $employerUser): JobApplication {
            $locked = JobApplication::query()->whereKey($application->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== ApplicationStatus::Submitted) {
                return $locked;
            }

            $locked->fill([
                'status' => ApplicationStatus::Viewed,
                'viewed_at' => now(),
            ]);
            $locked->save();

            activity()
                ->performedOn($locked)
                ->causedBy($employerUser)
                ->withProperties(['status' => ApplicationStatus::Viewed->value])
                ->log('application.viewed');

            return $locked->refresh();
        });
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
