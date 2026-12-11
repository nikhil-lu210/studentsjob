<?php

namespace App\Actions\Institute;

use App\Actions\Employer\SaveJobListing;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\JobListingLifecycleStatus;
use App\Enums\Role;
use App\Models\Employer;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class SaveInstituteJobListing extends SaveJobListing
{
    /**
     * @param  array<string, mixed>  $input
     */
    public function handleForEmployer(User $actor, Employer $employer, array $input, ?JobListing $listing = null): JobListing
    {
        if (! $actor->hasRole(Role::Institute->value) || $actor->institution_id === null) {
            throw ValidationException::withMessages([
                'employer_id' => __('Only Career Office staff can post on behalf of an employer.'),
            ]);
        }

        $institutionId = (int) $actor->institution_id;

        $accepted = $employer->collaborations()
            ->where('institution_id', $institutionId)
            ->where('status', EmployerInstitutionStatus::Accepted)
            ->exists();

        if (! $accepted) {
            throw ValidationException::withMessages([
                'employer_id' => __('You can only post for employers with an accepted collaboration.'),
            ]);
        }

        if (! $employer->isApproved()) {
            throw ValidationException::withMessages([
                'employer_id' => __('That employer account is not approved for listings.'),
            ]);
        }

        if ($listing === null) {
            Gate::forUser($actor)->authorize('create', JobListing::class);
        } else {
            Gate::forUser($actor)->authorize('update', $listing);

            if (! $listing->wasPostedByInstitution($institutionId)) {
                throw ValidationException::withMessages([
                    'listing' => __('You can only edit listings your Career Office created.'),
                ]);
            }

            if ((int) $listing->employer_id !== (int) $employer->id) {
                throw ValidationException::withMessages([
                    'employer_id' => __('You cannot move a listing to a different employer after it is created.'),
                ]);
            }
        }

        $validated = $this->validate($input);
        $payload = $this->toListingAttributes($validated, $employer);

        if ($listing === null) {
            $listing = new JobListing([
                'employer_id' => $employer->id,
                'created_by' => $actor->id,
                'posted_by_institution_id' => $institutionId,
                'lifecycle_status' => JobListingLifecycleStatus::Draft,
                'is_published' => false,
                'published_at' => null,
                'is_student_eligible' => true,
                'is_recommended' => false,
                'sponsorship_offered' => false,
            ]);
        } elseif ($listing->hasApplications()) {
            $scheduleKeys = ['scheduled_hours_per_week', 'work_days', 'work_starts_at', 'work_ends_at'];
            foreach ($scheduleKeys as $key) {
                $incoming = $payload[$key] ?? null;
                $current = $listing->{$key};
                if ($key === 'work_days') {
                    $incoming = array_values($incoming ?? []);
                    $current = array_values($current ?? []);
                }
                if ($incoming != $current) {
                    throw ValidationException::withMessages([
                        'scheduled_hours_per_week' => __('This listing already has applications. Hours, days and times cannot change — close it and post a new listing instead.'),
                    ]);
                }
            }
        }

        $listing->fill($payload);
        $listing->save();

        return $listing->refresh();
    }
}
