<?php

namespace App\Actions\Employer;

use App\Enums\EmployerApprovalStatus;
use App\Enums\Role;
use App\Models\Employer;
use App\Models\User;
use App\Support\Text\PlainTextSanitizer;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SuspendEmployer
{
    public function __construct(
        protected PlainTextSanitizer $sanitizer,
        protected UnpublishEmployerListings $unpublishListings,
    ) {}

    public function handle(Employer $employer, User $actor, string $reason): Employer
    {
        if (! $actor->hasAnyRole([Role::Institute->value, Role::Superadmin->value])) {
            throw ValidationException::withMessages([
                'employer' => __('Only Career Office or Super Admin can suspend employers.'),
            ]);
        }

        if ($employer->user_id === $actor->id) {
            throw ValidationException::withMessages([
                'employer' => __('You cannot suspend your own employer account.'),
            ]);
        }

        $cleanReason = $this->sanitizer->clean($reason);

        if ($cleanReason === '') {
            throw ValidationException::withMessages([
                'reason' => __('A suspension reason is required.'),
            ]);
        }

        return DB::transaction(function () use ($employer, $actor, $cleanReason): Employer {
            $employer->fill([
                'approval_status' => EmployerApprovalStatus::Suspended,
                'rejection_reason' => $cleanReason,
                'reviewed_at' => now(),
                'reviewed_by' => $actor->id,
            ]);
            $employer->save();

            $count = $this->unpublishListings->handle($employer, $actor, 'employer_suspended');

            activity()
                ->performedOn($employer)
                ->causedBy($actor)
                ->withProperties([
                    'approval_status' => EmployerApprovalStatus::Suspended->value,
                    'unpublished_listings' => $count,
                ])
                ->log('employer.suspended');

            return $employer->refresh();
        });
    }
}
