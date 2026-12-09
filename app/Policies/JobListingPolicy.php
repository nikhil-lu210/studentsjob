<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\JobListing;
use App\Models\User;

class JobListingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(Role::Employer->value) && $user->employer?->isApproved();
    }

    public function view(User $user, JobListing $jobListing): bool
    {
        return $this->owns($user, $jobListing)
            || $user->hasAnyRole([Role::Institute->value, Role::Superadmin->value]);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(Role::Employer->value) && $user->employer?->isApproved();
    }

    public function update(User $user, JobListing $jobListing): bool
    {
        return $this->owns($user, $jobListing);
    }

    public function publish(User $user, JobListing $jobListing): bool
    {
        return $this->owns($user, $jobListing);
    }

    public function delete(User $user, JobListing $jobListing): bool
    {
        return $this->owns($user, $jobListing);
    }

    public function unpublish(User $user, JobListing $jobListing): bool
    {
        return $this->owns($user, $jobListing)
            || $user->hasAnyRole([Role::Institute->value, Role::Superadmin->value]);
    }

    protected function owns(User $user, JobListing $jobListing): bool
    {
        $employer = $user->employer;

        return $employer !== null
            && $employer->isApproved()
            && $jobListing->employer_id !== null
            && (int) $jobListing->employer_id === (int) $employer->id;
    }
}
