<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\JobListing;
use App\Models\User;

class JobListingPolicy
{
    public function viewAny(User $user): bool
    {
        return ($user->hasRole(Role::Employer->value) && $user->employer?->isApproved())
            || ($user->hasRole(Role::Institute->value) && $user->institution_id !== null)
            || $user->hasRole(Role::Superadmin->value);
    }

    public function view(User $user, JobListing $jobListing): bool
    {
        return $this->owns($user, $jobListing)
            || $this->institutePosted($user, $jobListing)
            || $user->hasAnyRole([Role::Institute->value, Role::Superadmin->value]);
    }

    public function create(User $user): bool
    {
        return ($user->hasRole(Role::Employer->value) && $user->employer?->isApproved())
            || ($user->hasRole(Role::Institute->value) && $user->institution_id !== null);
    }

    public function update(User $user, JobListing $jobListing): bool
    {
        return $this->owns($user, $jobListing)
            || $this->institutePosted($user, $jobListing);
    }

    public function publish(User $user, JobListing $jobListing): bool
    {
        return $this->owns($user, $jobListing)
            || $this->institutePosted($user, $jobListing);
    }

    public function delete(User $user, JobListing $jobListing): bool
    {
        return $this->owns($user, $jobListing)
            || $this->institutePosted($user, $jobListing);
    }

    public function unpublish(User $user, JobListing $jobListing): bool
    {
        return $this->owns($user, $jobListing)
            || $this->institutePosted($user, $jobListing)
            || $user->hasRole(Role::Superadmin->value);
    }

    protected function owns(User $user, JobListing $jobListing): bool
    {
        $employer = $user->employer;

        return $employer !== null
            && $employer->isApproved()
            && $jobListing->employer_id !== null
            && (int) $jobListing->employer_id === (int) $employer->id;
    }

    protected function institutePosted(User $user, JobListing $jobListing): bool
    {
        return $user->hasRole(Role::Institute->value)
            && $user->institution_id !== null
            && $jobListing->wasPostedByInstitution((int) $user->institution_id);
    }
}
