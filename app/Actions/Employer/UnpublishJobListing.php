<?php

namespace App\Actions\Employer;

use App\Actions\Jobs\NotifyAboutJobListing;
use App\Enums\JobListingLifecycleStatus;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class UnpublishJobListing
{
    public function handle(JobListing $listing, User $actor, string $asStatus = 'paused'): JobListing
    {
        $status = JobListingLifecycleStatus::tryFrom($asStatus) ?? JobListingLifecycleStatus::Paused;

        if (! in_array($status, [JobListingLifecycleStatus::Paused, JobListingLifecycleStatus::Closed], true)) {
            throw ValidationException::withMessages([
                'listing' => __('Listings can only be unpublished as paused or closed.'),
            ]);
        }

        Gate::forUser($actor)->authorize('unpublish', $listing);

        $listing->fill([
            'lifecycle_status' => $status,
            'is_published' => false,
        ]);
        $listing->save();

        activity()
            ->performedOn($listing)
            ->causedBy($actor)
            ->withProperties([
                'lifecycle_status' => $status->value,
            ])
            ->log('job_listing.unpublished');

        $saved = $listing->refresh();
        app(NotifyAboutJobListing::class)->stopped($saved, $status);

        return $saved;
    }
}
