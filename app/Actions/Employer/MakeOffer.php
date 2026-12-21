<?php

namespace App\Actions\Employer;

use App\Actions\Applications\NotifyApplicationParties;
use App\Actions\Student\EvaluateListingCompliance;
use App\Enums\ApplicationStatus;
use App\Enums\ComplianceDecisionContext;
use App\Models\JobApplication;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MakeOffer
{
    public function __construct(
        protected EvaluateListingCompliance $evaluateCompliance,
    ) {}

    public function handle(
        User $employerUser,
        JobApplication $application,
        int $offeredHours,
        string $startsOn,
    ): JobApplication {
        $this->assertOwnsApplication($employerUser, $application);

        if (in_array($application->status, [
            ApplicationStatus::Rejected,
            ApplicationStatus::Withdrawn,
            ApplicationStatus::Left,
            ApplicationStatus::Declined,
            ApplicationStatus::Accepted,
            ApplicationStatus::Offered,
        ], true)) {
            throw ValidationException::withMessages([
                'application' => __('This application cannot receive an offer in its current status.'),
            ]);
        }

        $listing = $application->jobListing;
        if ($listing === null) {
            throw ValidationException::withMessages([
                'application' => __('This listing is no longer available.'),
            ]);
        }

        if ($listing->isFilled()) {
            throw ValidationException::withMessages([
                'application' => __('This role has already hired the number of people it asked for. You cannot send another offer.'),
            ]);
        }

        $maxHours = (int) $listing->scheduled_hours_per_week;
        if ($offeredHours < 1 || $offeredHours > $maxHours) {
            throw ValidationException::withMessages([
                'offered_hours_per_week' => __('Offered hours must be between 1 and :max (the listing’s weekly hours).', ['max' => $maxHours]),
            ]);
        }

        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $startsOn) || $startsOn < now()->toDateString()) {
            throw ValidationException::withMessages([
                'offer_starts_on' => __('Choose a start date that is today or later.'),
            ]);
        }

        $student = $application->studentProfile;
        if ($student === null || $student->user === null) {
            throw ValidationException::withMessages([
                'application' => __('This student profile is incomplete.'),
            ]);
        }

        $saved = DB::transaction(function () use ($employerUser, $application, $listing, $student, $offeredHours, $startsOn): JobApplication {
            StudentProfile::query()->whereKey($student->id)->lockForUpdate()->first();

            $compliance = $this->evaluateCompliance->handle(
                $student->user,
                $listing,
                ComplianceDecisionContext::Offer,
                persist: true,
                proposedHours: $offeredHours,
                excludeApplicationId: $application->id,
            );

            if (! $compliance->allowsApply()) {
                throw ValidationException::withMessages([
                    'offered_hours_per_week' => $compliance->primaryReason(),
                ]);
            }

            $application->fill([
                'status' => ApplicationStatus::Offered,
                'offered_hours_per_week' => $offeredHours,
                'offer_starts_on' => $startsOn,
                'offered_at' => now(),
                'viewed_at' => $application->viewed_at ?? now(),
                'internship_awaiting_confirmation' => false,
                'rejection_reason' => null,
            ]);
            $application->save();

            activity()
                ->performedOn($application)
                ->causedBy($employerUser)
                ->withProperties([
                    'status' => ApplicationStatus::Offered->value,
                    'offered_hours_per_week' => $offeredHours,
                    'offer_starts_on' => $startsOn,
                ])
                ->log('application.offered');

            return $application->refresh();
        });

        app(NotifyApplicationParties::class)->offered($saved);

        return $saved;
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
