<?php

namespace App\Actions\Employer;

use App\Actions\Applications\NotifyApplicationParties;
use App\Enums\ApplicationStatus;
use App\Models\JobApplication;
use App\Models\User;
use App\Support\Text\PlainTextSanitizer;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RejectApplication
{
    public function __construct(
        protected PlainTextSanitizer $sanitizer,
    ) {}

    public function handle(User $employerUser, JobApplication $application, string $templateKey, string $extraNote = ''): JobApplication
    {
        $this->assertOwnsApplication($employerUser, $application);

        $releasingHire = $application->status === ApplicationStatus::Accepted;

        if (($application->status->isTerminal() && ! $releasingHire) || $application->status === ApplicationStatus::Offered) {
            throw ValidationException::withMessages([
                'application' => __('This application can no longer be rejected from the hiring list.'),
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

        $saved = DB::transaction(function () use ($application, $employerUser, $reason): JobApplication {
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
                ->causedBy($employerUser)
                ->withProperties([
                    'status' => ApplicationStatus::Rejected->value,
                    'rejection_reason' => $reason,
                ])
                ->log('application.rejected');

            return $application->refresh();
        });

        app(NotifyApplicationParties::class)->rejected($saved, $releasingHire);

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
