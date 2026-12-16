<?php

namespace App\Actions\Employer;

use App\Enums\JobListingLifecycleStatus;
use App\Models\Employer;
use App\Models\JobListing;
use App\Models\User;

class UnpublishEmployerListings
{
    public function handle(Employer $employer, User $actor, string $reasonLog): int
    {
        $listings = JobListing::query()
            ->where('employer_id', $employer->id)
            ->where('is_published', true)
            ->get();

        foreach ($listings as $listing) {
            $listing->fill([
                'lifecycle_status' => JobListingLifecycleStatus::Paused,
                'is_published' => false,
            ]);
            $listing->save();

            activity()
                ->performedOn($listing)
                ->causedBy($actor)
                ->withProperties([
                    'lifecycle_status' => JobListingLifecycleStatus::Paused->value,
                    'employer_id' => $employer->id,
                    'reason' => $reasonLog,
                ])
                ->log('job_listing.unpublished');
        }

        return $listings->count();
    }
}
