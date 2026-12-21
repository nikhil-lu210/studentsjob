<?php

namespace App\Actions\Institute;

use App\Actions\Applications\NotifyApplicationParties;
use App\Enums\ApplicationStatus;
use App\Enums\Role;
use App\Models\JobApplication;
use App\Models\User;
use App\Support\Text\PlainTextSanitizer;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RejectInternshipMatch
{
    public function __construct(
        protected PlainTextSanitizer $sanitizer,
    ) {}

    public function handle(User $officer, JobApplication $application, string $reason): JobApplication
    {
        if (! $officer->hasAnyRole([Role::Institute->value, Role::Superadmin->value])) {
            throw new AuthorizationException(__('Only the Career Office can reject internship matches.'));
        }

        if ($application->status !== ApplicationStatus::Accepted || ! $application->internship_awaiting_confirmation) {
            throw ValidationException::withMessages([
                'application' => __('This application is not waiting for Career Office internship confirmation.'),
            ]);
        }

        $clean = $this->sanitizer->clean($reason);
        if ($clean === '') {
            throw ValidationException::withMessages([
                'reason' => __('A short reason is required.'),
            ]);
        }

        $saved = DB::transaction(function () use ($application, $officer, $clean): JobApplication {
            $application->fill([
                'status' => ApplicationStatus::Rejected,
                'rejection_reason' => $clean,
                'internship_awaiting_confirmation' => false,
                'decided_at' => now(),
            ]);
            $application->save();

            activity()
                ->performedOn($application)
                ->causedBy($officer)
                ->withProperties([
                    'status' => ApplicationStatus::Rejected->value,
                    'rejection_reason' => $clean,
                ])
                ->log('application.internship_rejected');

            return $application->refresh();
        });

        app(NotifyApplicationParties::class)->internshipRejected($saved);

        return $saved;
    }
}
