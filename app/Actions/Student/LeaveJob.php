<?php

namespace App\Actions\Student;

use App\Actions\Applications\NotifyApplicationParties;
use App\Enums\ApplicationStatus;
use App\Models\JobApplication;
use App\Models\User;
use App\Support\Text\PlainTextSanitizer;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LeaveJob
{
    public function __construct(
        protected PlainTextSanitizer $sanitizer,
    ) {}

    public function handle(User $user, JobApplication $application, string $reason): JobApplication
    {
        $profile = $user->studentProfile;
        if ($profile === null || $application->student_profile_id !== $profile->id) {
            throw new AuthorizationException(__('You can only leave your own job.'));
        }

        if ($application->status !== ApplicationStatus::Accepted) {
            throw ValidationException::withMessages([
                'leaveReason' => __('You can only leave a job you have accepted.'),
            ]);
        }

        $clean = $this->sanitizer->clean($reason);
        if (mb_strlen($clean) < 5) {
            throw ValidationException::withMessages([
                'leaveReason' => __('Write a short reason, at least 5 characters.'),
            ]);
        }

        if (mb_strlen($clean) > 500) {
            throw ValidationException::withMessages([
                'leaveReason' => __('Keep the reason under 500 characters.'),
            ]);
        }

        $saved = DB::transaction(function () use ($application, $user, $clean): JobApplication {
            $application->fill([
                'status' => ApplicationStatus::Left,
                'rejection_reason' => $clean,
                'internship_awaiting_confirmation' => false,
                'decided_at' => now(),
            ]);
            $application->save();

            activity()
                ->performedOn($application)
                ->causedBy($user)
                ->withProperties([
                    'status' => ApplicationStatus::Left->value,
                    'reason' => $clean,
                ])
                ->log('application.left');

            return $application->refresh();
        });

        app(NotifyApplicationParties::class)->left($saved);

        return $saved;
    }
}
