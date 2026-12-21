<?php

namespace App\Actions\Student;

use App\Actions\Applications\NotifyApplicationParties;
use App\Enums\ApplicationStatus;
use App\Enums\ComplianceDecisionContext;
use App\Enums\EmploymentType;
use App\Models\JobApplication;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AcceptOffer
{
    public function __construct(
        protected EvaluateListingCompliance $evaluateCompliance,
    ) {}

    public function handle(User $user, JobApplication $application): JobApplication
    {
        $profile = $user->studentProfile;
        if ($profile === null || $application->student_profile_id !== $profile->id) {
            throw new AuthorizationException(__('You can only accept your own offers.'));
        }

        if ($application->status !== ApplicationStatus::Offered) {
            throw ValidationException::withMessages([
                'application' => __('This application does not have an open offer.'),
            ]);
        }

        $listing = $application->jobListing;
        if ($listing === null) {
            throw ValidationException::withMessages([
                'application' => __('This listing is no longer available.'),
            ]);
        }

        $hours = (int) ($application->offered_hours_per_week ?? $listing->scheduled_hours_per_week);

        $saved = DB::transaction(function () use ($user, $profile, $application, $listing, $hours): JobApplication {
            StudentProfile::query()->whereKey($profile->id)->lockForUpdate()->first();
            $lockedListing = $listing->newQuery()->whereKey($listing->id)->lockForUpdate()->first();
            $hired = JobApplication::query()
                ->where('job_listing_id', $listing->id)
                ->where('status', ApplicationStatus::Accepted)
                ->lockForUpdate()
                ->count();

            if ($lockedListing !== null && $hired >= (int) $lockedListing->positions_to_fill) {
                throw ValidationException::withMessages([
                    'application' => __('This role has already hired the number of people it asked for.'),
                ]);
            }

            $compliance = $this->evaluateCompliance->handle(
                $user,
                $listing,
                ComplianceDecisionContext::OfferAccept,
                persist: true,
                proposedHours: $hours,
                excludeApplicationId: $application->id,
            );

            if (! $compliance->allowsApply()) {
                throw new AuthorizationException($compliance->primaryReason());
            }

            $awaiting = $listing->employment_type === EmploymentType::Internship;

            $application->fill([
                'status' => ApplicationStatus::Accepted,
                'internship_awaiting_confirmation' => $awaiting,
                'decided_at' => now(),
            ]);
            $application->save();

            activity()
                ->performedOn($application)
                ->causedBy($user)
                ->withProperties([
                    'status' => ApplicationStatus::Accepted->value,
                    'internship_awaiting_confirmation' => $awaiting,
                    'offered_hours_per_week' => $hours,
                ])
                ->log('application.accepted');

            return $application->refresh();
        });

        app(NotifyApplicationParties::class)->accepted($saved);

        return $saved;
    }
}
