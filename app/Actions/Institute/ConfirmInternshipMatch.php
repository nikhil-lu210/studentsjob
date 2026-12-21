<?php

namespace App\Actions\Institute;

use App\Actions\Applications\NotifyApplicationParties;
use App\Enums\ApplicationStatus;
use App\Enums\Role;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ConfirmInternshipMatch
{
    public function handle(User $officer, JobApplication $application): JobApplication
    {
        if (! $officer->hasAnyRole([Role::Institute->value, Role::Superadmin->value])) {
            throw new AuthorizationException(__('Only the Career Office can confirm internship matches.'));
        }

        if ($application->status !== ApplicationStatus::Accepted || ! $application->internship_awaiting_confirmation) {
            throw ValidationException::withMessages([
                'application' => __('This application is not waiting for Career Office internship confirmation.'),
            ]);
        }

        $saved = DB::transaction(function () use ($application, $officer): JobApplication {
            $application->fill([
                'internship_awaiting_confirmation' => false,
            ]);
            $application->save();

            activity()
                ->performedOn($application)
                ->causedBy($officer)
                ->withProperties([
                    'status' => ApplicationStatus::Accepted->value,
                    'internship_awaiting_confirmation' => false,
                ])
                ->log('application.internship_confirmed');

            return $application->refresh();
        });

        app(NotifyApplicationParties::class)->internshipConfirmed($saved);

        return $saved;
    }
}
