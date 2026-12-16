<?php

namespace App\Actions\Compliance;

use App\Actions\Student\EvaluateListingCompliance;
use App\Enums\ComplianceDecisionContext;
use App\Models\JobListing;
use App\Models\User;
use App\Support\Compliance\ComplianceResult;
use Illuminate\Auth\Access\AuthorizationException;

/**
 * Server-side gate for offer acceptance. Prefer AcceptOffer for persistence;
 * this remains for direct compliance checks with offered hours.
 */
class AssertOfferAcceptanceAllowed
{
    public function __construct(
        protected EvaluateListingCompliance $evaluate,
    ) {}

    public function handle(User $user, JobListing $listing, ?int $proposedHours = null): ComplianceResult
    {
        $result = $this->evaluate->handle(
            $user,
            $listing,
            ComplianceDecisionContext::OfferAccept,
            persist: true,
            proposedHours: $proposedHours,
        );

        if (! $result->allowsApply()) {
            throw new AuthorizationException($result->primaryReason());
        }

        return $result;
    }
}
