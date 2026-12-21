<?php

namespace App\Actions\Student;

use App\Actions\Applications\NotifyApplicationParties;
use App\Enums\ApplicationStatus;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DeclineOffer
{
    public function handle(User $user, JobApplication $application): JobApplication
    {
        $profile = $user->studentProfile;
        if ($profile === null || $application->student_profile_id !== $profile->id) {
            throw new AuthorizationException(__('You can only decline your own offers.'));
        }

        if ($application->status !== ApplicationStatus::Offered) {
            throw ValidationException::withMessages([
                'application' => __('This application does not have an open offer.'),
            ]);
        }

        $saved = DB::transaction(function () use ($application, $user): JobApplication {
            $application->fill([
                'status' => ApplicationStatus::Declined,
                'decided_at' => now(),
            ]);
            $application->save();

            activity()
                ->performedOn($application)
                ->causedBy($user)
                ->withProperties(['status' => ApplicationStatus::Declined->value])
                ->log('application.declined');

            return $application->refresh();
        });

        app(NotifyApplicationParties::class)->declined($saved);

        return $saved;
    }
}
