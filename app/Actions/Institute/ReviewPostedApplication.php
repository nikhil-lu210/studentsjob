<?php

namespace App\Actions\Institute;

use App\Actions\Student\EvaluateListingCompliance;
use App\Enums\ApplicationStatus;
use App\Enums\ComplianceDecisionContext;
use App\Models\JobApplication;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Text\PlainTextSanitizer;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReviewPostedApplication
{
    public function __construct(
        protected PlainTextSanitizer $sanitizer,
        protected EvaluateListingCompliance $evaluateCompliance,
    ) {}

    public function markViewed(User $officer, JobApplication $application): JobApplication
    {
        $this->assertOfficePosted($officer, $application);

        if ($application->status !== ApplicationStatus::Submitted) {
            return $application;
        }

        $application->fill([
            'status' => ApplicationStatus::Viewed,
            'viewed_at' => now(),
        ]);
        $application->save();

        activity()
            ->performedOn($application)
            ->causedBy($officer)
            ->withProperties(['status' => ApplicationStatus::Viewed->value])
            ->log('application.viewed');

        return $application->refresh();
    }

    public function shortlist(User $officer, JobApplication $application): JobApplication
    {
        $this->assertOfficePosted($officer, $application);

        if (! in_array($application->status, [ApplicationStatus::Submitted, ApplicationStatus::Viewed], true)) {
            throw ValidationException::withMessages([
                'application' => __('Only submitted or viewed applications can be shortlisted.'),
            ]);
        }

        $application->fill([
            'status' => ApplicationStatus::Shortlisted,
            'viewed_at' => $application->viewed_at ?? now(),
        ]);
        $application->save();

        activity()
            ->performedOn($application)
            ->causedBy($officer)
            ->withProperties(['status' => ApplicationStatus::Shortlisted->value])
            ->log('application.shortlisted');

        $saved = $application->refresh();
        app(\App\Actions\Applications\NotifyApplicationParties::class)->shortlisted($saved);

        return $saved;
    }

    public function reject(User $officer, JobApplication $application, string $templateKey, string $extraNote = ''): JobApplication
    {
        $this->assertOfficePosted($officer, $application);

        if (($application->status->isTerminal() && $application->status !== ApplicationStatus::Accepted) || $application->status === ApplicationStatus::Offered) {
            throw ValidationException::withMessages([
                'application' => __('This application can no longer be rejected.'),
            ]);
        }

        $templates = (array) config('student_applications.reject_templates', []);
        $template = $templates[$templateKey] ?? null;
        if (! is_string($template) || $template === '') {
            throw ValidationException::withMessages([
                'reason' => __('Choose a rejection reason from the list.'),
            ]);
        }

        $extra = $this->sanitizer->clean($extraNote);
        $reason = $extra === '' ? $template : $template.' '.$extra;
        $endedHire = $application->status === ApplicationStatus::Accepted;

        $saved = DB::transaction(function () use ($application, $officer, $reason): JobApplication {
            $application->fill([
                'status' => ApplicationStatus::Rejected,
                'rejection_reason' => $reason,
                'internship_awaiting_confirmation' => false,
                'decided_at' => now(),
                'viewed_at' => $application->viewed_at ?? now(),
            ]);
            $application->save();

            activity()
                ->performedOn($application)
                ->causedBy($officer)
                ->withProperties(['status' => ApplicationStatus::Rejected->value])
                ->log('application.rejected');

            return $application->refresh();
        });

        app(\App\Actions\Applications\NotifyApplicationParties::class)->rejected($saved, $endedHire);

        return $saved;
    }

    public function offer(User $officer, JobApplication $application, int $offeredHours, string $startsOn): JobApplication
    {
        $this->assertOfficePosted($officer, $application);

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
        $maxHours = (int) ($listing?->scheduled_hours_per_week ?? 0);
        if ($offeredHours < 1 || $offeredHours > $maxHours) {
            throw ValidationException::withMessages([
                'offered_hours_per_week' => __('Offered hours must be between 1 and :max.', ['max' => $maxHours]),
            ]);
        }

        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $startsOn) || $startsOn < now()->toDateString()) {
            throw ValidationException::withMessages([
                'offer_starts_on' => __('Choose a start date that is today or later.'),
            ]);
        }

        $student = $application->studentProfile;
        if ($student === null || $student->user === null || $listing === null) {
            throw ValidationException::withMessages([
                'application' => __('This application is missing a student or a job.'),
            ]);
        }

        $saved = DB::transaction(function () use ($officer, $application, $listing, $student, $offeredHours, $startsOn): JobApplication {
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
                'rejection_reason' => null,
            ]);
            $application->save();

            activity()
                ->performedOn($application)
                ->causedBy($officer)
                ->withProperties(['status' => ApplicationStatus::Offered->value])
                ->log('application.offered');

            return $application->refresh();
        });

        app(\App\Actions\Applications\NotifyApplicationParties::class)->offered($saved);

        return $saved;
    }

    protected function assertOfficePosted(User $officer, JobApplication $application): void
    {
        $listing = $application->jobListing;
        $institutionId = $officer->institution_id;

        if ($listing === null || $institutionId === null || (int) $listing->posted_by_institution_id !== (int) $institutionId) {
            throw new AuthorizationException(__('Only applications to jobs posted by your career office can be updated here.'));
        }
    }
}
