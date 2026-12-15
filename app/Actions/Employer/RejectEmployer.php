<?php

namespace App\Actions\Employer;

use App\Enums\EmployerApprovalStatus;
use App\Enums\Role;
use App\Models\Employer;
use App\Models\User;
use App\Notifications\PortalNotice;
use App\Support\Notifications\PortalNotifier;
use App\Support\Text\PlainTextSanitizer;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RejectEmployer
{
    public function __construct(
        protected PlainTextSanitizer $sanitizer,
        protected UnpublishEmployerListings $unpublishListings,
    ) {}

    public function handle(Employer $employer, User $actor, string $reason): Employer
    {
        $this->assertActorMayReview($actor);
        $this->assertNotSelf($employer, $actor);

        $cleanReason = $this->sanitizer->clean($reason);

        if ($cleanReason === '') {
            throw ValidationException::withMessages([
                'reason' => __('A rejection reason is required.'),
            ]);
        }

        $saved = DB::transaction(function () use ($employer, $actor, $cleanReason): Employer {
            $wasApproved = $employer->isApproved();

            $employer->fill([
                'approval_status' => EmployerApprovalStatus::Rejected,
                'rejection_reason' => $cleanReason,
                'reviewed_at' => now(),
                'reviewed_by' => $actor->id,
            ]);
            $employer->save();

            activity()
                ->performedOn($employer)
                ->causedBy($actor)
                ->withProperties([
                    'approval_status' => EmployerApprovalStatus::Rejected->value,
                ])
                ->log('employer.rejected');

            if ($wasApproved) {
                $count = $this->unpublishListings->handle($employer, $actor, 'employer_rejected');
                activity()
                    ->performedOn($employer)
                    ->causedBy($actor)
                    ->withProperties([
                        'unpublished_listings' => $count,
                    ])
                    ->log('employer.listings_unpublished_on_reject');
            }

            return $employer->refresh();
        });

        $saved->loadMissing('user');
        app(PortalNotifier::class)->send($saved->user, new PortalNotice(
            __('Company not approved'),
            __('Your company was not approved. :reason', ['reason' => $cleanReason]),
            route('employer.overview', absolute: false),
            __('Open your account'),
        ));

        return $saved;
    }

    protected function assertActorMayReview(User $actor): void
    {
        if (! $actor->hasAnyRole([Role::Institute->value, Role::Superadmin->value])) {
            throw ValidationException::withMessages([
                'employer' => __('Only Career Office or Super Admin can reject employers.'),
            ]);
        }
    }

    protected function assertNotSelf(Employer $employer, User $actor): void
    {
        if ($employer->user_id === $actor->id) {
            throw ValidationException::withMessages([
                'employer' => __('You cannot reject your own employer account.'),
            ]);
        }
    }
}
