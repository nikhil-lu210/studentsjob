<?php

namespace App\Actions\Student;

use App\Actions\Applications\NotifyApplicationParties;
use App\Enums\ApplicationStatus;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WithdrawApplication
{
    public function handle(User $user, JobApplication $application): JobApplication
    {
        $profile = $user->studentProfile;
        if ($profile === null || $application->student_profile_id !== $profile->id) {
            throw new AuthorizationException(__('You can only withdraw your own applications.'));
        }

        if (! $application->status->allowsWithdraw()) {
            throw ValidationException::withMessages([
                'application' => __('You can only withdraw before an offer is made. Use Accept or Decline on the Offers screen instead.'),
            ]);
        }

        $saved = DB::transaction(function () use ($application, $user): JobApplication {
            $application->fill([
                'status' => ApplicationStatus::Withdrawn,
                'decided_at' => now(),
            ]);
            $application->save();

            activity()
                ->performedOn($application)
                ->causedBy($user)
                ->withProperties(['status' => ApplicationStatus::Withdrawn->value])
                ->log('application.withdrawn');

            return $application->refresh();
        });

        app(NotifyApplicationParties::class)->withdrawn($saved);

        return $saved;
    }
}
