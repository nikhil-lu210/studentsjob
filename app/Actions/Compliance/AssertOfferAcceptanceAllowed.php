<?php

namespace App\Actions\Compliance;

use App\Actions\Student\EvaluateListingCompliance;
use App\Enums\ComplianceDecisionContext;
use App\Models\JobListing;
use App\Models\User;
use App\Support\Compliance\ComplianceResult;
use Illuminate\Auth\Access\AuthorizationException;

/**
 * Server-side gate for offer acceptance. Same compliance engine as apply.
 * Call this when offer-accept persistence exists; until then tests cover the hook.
 */
class AssertOfferAcceptanceAllowed
{
    public function __construct(
        protected EvaluateListingCompliance $evaluate,
    ) {}

    public function handle(User $user, JobListing $listing): ComplianceResult
    {
        $result = $this->evaluate->handle(
            $user,
            $listing,
            ComplianceDecisionContext::OfferAccept,
            persist: true,
        );

        if (! $result->allowsApply()) {
            throw new AuthorizationException($result->primaryReason());
        }

        return $result;
    }
}
