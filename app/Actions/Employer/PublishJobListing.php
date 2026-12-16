<?php

namespace App\Actions\Employer;

use App\Actions\Jobs\NotifyAboutJobListing;
use App\Enums\JobListingLifecycleStatus;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class PublishJobListing
{
    public function handle(JobListing $listing, User $actor): JobListing
    {
        Gate::forUser($actor)->authorize('publish', $listing);

        if ($listing->lifecycle_status === JobListingLifecycleStatus::Closed) {
            throw ValidationException::withMessages([
                'listing' => __('A closed listing cannot be published again.'),
            ]);
        }

        $listing->fill([
            'lifecycle_status' => JobListingLifecycleStatus::Published,
            'is_published' => true,
            'published_at' => $listing->published_at ?? now(),
        ]);
        $listing->save();

        activity()
            ->performedOn($listing)
            ->causedBy($actor)
            ->withProperties([
                'lifecycle_status' => JobListingLifecycleStatus::Published->value,
            ])
            ->log('job_listing.published');

        $saved = $listing->refresh();
        app(NotifyAboutJobListing::class)->published($saved);

        return $saved;
    }
}
