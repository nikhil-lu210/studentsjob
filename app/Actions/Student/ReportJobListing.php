<?php

namespace App\Actions\Student;

use App\Actions\Jobs\NotifyAboutJobListing;
use App\Enums\Role;
use App\Models\JobListing;
use App\Models\JobListingReport;
use App\Models\User;
use App\Support\Text\PlainTextSanitizer;
use Illuminate\Validation\ValidationException;

class ReportJobListing
{
    public function __construct(
        protected PlainTextSanitizer $sanitizer,
    ) {}

    public function handle(JobListing $listing, User $actor, string $reason): JobListingReport
    {
        if (! $actor->hasAnyRole([Role::Student->value, Role::Alumni->value])) {
            throw ValidationException::withMessages([
                'reason' => __('Only students can report a listing.'),
            ]);
        }

        if (! $listing->isOpenToStudents()) {
            throw ValidationException::withMessages([
                'reason' => __('This listing cannot be reported right now.'),
            ]);
        }

        $cleanReason = $this->sanitizer->clean($reason);

        if ($cleanReason === '' || mb_strlen($cleanReason) < 10) {
            throw ValidationException::withMessages([
                'reason' => __('Please explain the issue in at least 10 characters.'),
            ]);
        }

        if (JobListingReport::query()
            ->where('job_listing_id', $listing->id)
            ->where('user_id', $actor->id)
            ->exists()
        ) {
            throw ValidationException::withMessages([
                'reason' => __('You have already reported this listing.'),
            ]);
        }

        $report = JobListingReport::query()->create([
            'job_listing_id' => $listing->id,
            'user_id' => $actor->id,
            'reason' => mb_substr($cleanReason, 0, 500),
        ]);

        activity()
            ->performedOn($listing)
            ->causedBy($actor)
            ->withProperties([
                'report_id' => $report->id,
            ])
            ->log('job_listing.reported');

        app(NotifyAboutJobListing::class)->reported($listing, $actor, $report->reason);

        return $report;
    }
}
