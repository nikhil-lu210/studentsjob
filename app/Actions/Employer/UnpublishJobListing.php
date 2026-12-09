<?php

namespace App\Actions\Employer;

use App\Enums\JobListingLifecycleStatus;
use App\Enums\Role;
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

        if ($actor->hasAnyRole([Role::Institute->value, Role::Superadmin->value])) {
            // Staff oversight path — no employer ownership required.
        } else {
            Gate::forUser($actor)->authorize('update', $listing);
        }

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
                'staff_action' => $actor->hasAnyRole([Role::Institute->value, Role::Superadmin->value]),
            ])
            ->log('job_listing.unpublished');

        return $listing->refresh();
    }
}
