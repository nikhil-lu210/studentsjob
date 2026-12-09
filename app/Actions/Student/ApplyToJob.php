<?php

namespace App\Actions\Student;

use App\Enums\ComplianceDecisionContext;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Gate;

class ApplyToJob
{
    public const NOT_LIVE_MESSAGE = 'Applications are not open on the site yet. You can still read the job and keep your documents ready.';

    public const NOT_PERSISTED_MESSAGE = 'Applications cannot be saved yet. This feature is not ready.';

    public function __construct(
        protected EvaluateListingCompliance $evaluateCompliance,
    ) {}

    public function apply(User $user, JobListing $listing): void
    {
        if (! $listing->isOpenToStudents()) {
            throw (new ModelNotFoundException)->setModel(JobListing::class, [$listing->getKey()]);
        }

        if (! $listing->is_student_eligible) {
            throw new AuthorizationException(__('This role isn’t open for student applications right now.'));
        }

        Gate::forUser($user)->authorize('student-can-apply');

        $compliance = $this->evaluateCompliance->handle(
            $user,
            $listing,
            ComplianceDecisionContext::Apply,
            persist: true,
        );

        if (! $compliance->allowsApply()) {
            throw new AuthorizationException($compliance->primaryReason());
        }

        if (! config('student_applications.live')) {
            throw new AuthorizationException(__(self::NOT_LIVE_MESSAGE));
        }

        // Even with the live switch on, there is no applications table yet.
        // Never pretend success until real persistence exists.
        throw new AuthorizationException(__(self::NOT_PERSISTED_MESSAGE));
    }
}
