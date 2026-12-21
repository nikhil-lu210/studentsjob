<?php

namespace App\Actions\Institute;

use App\Actions\Employer\SaveJobListing;
use App\Enums\JobListingLifecycleStatus;
use App\Enums\Role;
use App\Models\Employer;
use App\Models\JobListing;
use App\Models\User;
use App\Support\Jobs\JobSkills;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class SaveInstituteJobListing extends SaveJobListing
{
    /**
     * @param  array<string, mixed>  $input
     */
    public function handleForEmployer(User $actor, Employer $employer, array $input, ?JobListing $listing = null): JobListing
    {
        return $this->handleForCompany($actor, $employer, $employer->company_name, $input, $listing);
    }

    /**
     * Post for a registered employer, or for a company name with no portal account.
     *
     * @param  array<string, mixed>  $input
     */
    public function handleForCompany(User $actor, ?Employer $employer, string $companyName, array $input, ?JobListing $listing = null): JobListing
    {
        if (! $actor->hasRole(Role::Institute->value) || $actor->institution_id === null) {
            throw ValidationException::withMessages([
                'company_name' => __('Only Career Office staff can post on behalf of a company.'),
            ]);
        }

        $institutionId = (int) $actor->institution_id;
        $companyName = trim($companyName);

        if ($employer !== null) {
            if (! $employer->isApproved()) {
                throw ValidationException::withMessages([
                    'employer_id' => __('That employer account is not approved for listings.'),
                ]);
            }
            $companyName = $employer->company_name;
        } elseif ($companyName === '') {
            throw ValidationException::withMessages([
                'company_name' => __('Enter the company name, or choose a registered employer.'),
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
        }

        $validated = $this->validate($input);
        $incomingSkills = JobSkills::fromInput($input);
        $payload = $this->toListingAttributes($validated, $employer ?? new Employer(['company_name' => $companyName]));
        $payload['company_name'] = $companyName;

        if ($listing === null) {
            $listing = new JobListing([
                'employer_id' => $employer?->id,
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

        $this->assertPlacesCoverHires($listing, (int) $payload['positions_to_fill']);
        JobSkills::assertUnchangedIfApplied($listing->exists ? $listing : null, $incomingSkills);

        $listing->fill($payload);
        $listing->save();
        JobSkills::syncIfPresent($listing, $incomingSkills);

        return $listing->refresh()->load('skills');
    }
}
