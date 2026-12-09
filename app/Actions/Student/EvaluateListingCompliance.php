<?php

namespace App\Actions\Student;

use App\Enums\ComplianceDecisionContext;
use App\Models\ComplianceDecision;
use App\Models\JobListing;
use App\Models\User;
use App\Support\Compliance\ComplianceChecker;
use App\Support\Compliance\ComplianceResult;
use Illuminate\Validation\ValidationException;

class EvaluateListingCompliance
{
    public function __construct(
        protected ComplianceChecker $checker,
    ) {}

    public function handle(
        User $user,
        JobListing $listing,
        ComplianceDecisionContext $context,
        bool $persist = true,
        ?int $proposedHours = null,
        ?int $excludeApplicationId = null,
    ): ComplianceResult {
        $profile = $user->studentProfile;

        if ($profile === null) {
            throw ValidationException::withMessages([
                'compliance' => __('Complete your student profile before running a compliance check.'),
            ]);
        }

        $result = $this->checker->evaluate($profile, $listing, $proposedHours, $excludeApplicationId);

        if ($persist) {
            ComplianceDecision::query()->create([
                'student_profile_id' => $profile->id,
                'job_listing_id' => $listing->id,
                'context' => $context,
                'outcome' => $result->outcome,
                'reason' => $result->primaryReason(),
                'compliance_rule_set_id' => $result->ruleSet?->id,
                'rule_set_version' => $result->ruleSet?->version,
                'details' => [
                    'reasons' => $result->reasons,
                    'notes' => $result->notes,
                    'unverified' => $result->unverifiedRuleLabels,
                    'details' => $result->details,
                ],
            ]);
        }

        return $result;
    }
}
