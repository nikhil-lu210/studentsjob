<?php

namespace App\Actions\Employer;

use App\Enums\EmployerApprovalStatus;
use App\Enums\Role;
use App\Models\Employer;
use App\Models\User;
use App\Notifications\PortalNotice;
use App\Support\Notifications\PortalNotifier;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ApproveEmployer
{
    public function handle(Employer $employer, User $actor): Employer
    {
        $this->assertActorMayReview($actor);
        $this->assertNotSelf($employer, $actor);

        $saved = DB::transaction(function () use ($employer, $actor): Employer {
            $employer->fill([
                'approval_status' => EmployerApprovalStatus::Approved,
                'rejection_reason' => null,
                'reviewed_at' => now(),
                'reviewed_by' => $actor->id,
            ]);
            $employer->save();

            activity()
                ->performedOn($employer)
                ->causedBy($actor)
                ->withProperties([
                    'approval_status' => EmployerApprovalStatus::Approved->value,
                ])
                ->log('employer.approved');

            return $employer->refresh();
        });

        $saved->loadMissing('user');
        app(PortalNotifier::class)->send($saved->user, new PortalNotice(
            __('Company approved'),
            __('Your company was approved. You can post jobs and request partnerships with institutions.'),
            route('employer.overview', absolute: false),
            __('Open your account'),
        ));

        return $saved;
    }

    protected function assertActorMayReview(User $actor): void
    {
        if (! $actor->hasAnyRole([Role::Institute->value, Role::Superadmin->value])) {
            throw ValidationException::withMessages([
                'employer' => __('Only Career Office or Super Admin can approve employers.'),
            ]);
        }
    }

    protected function assertNotSelf(Employer $employer, User $actor): void
    {
        if ($employer->user_id === $actor->id) {
            throw ValidationException::withMessages([
                'employer' => __('You cannot approve your own employer account.'),
            ]);
        }
    }
}
