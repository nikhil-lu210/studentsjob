<?php

namespace App\Support\Compliance;

use App\Enums\ComplianceOutcome;
use App\Models\ComplianceRuleSet;

final class ComplianceResult
{
    /**
     * @param  list<string>  $reasons
     * @param  list<string>  $notes
     * @param  list<string>  $unverifiedRuleLabels
     * @param  array<string, mixed>  $details
     */
    public function __construct(
        public readonly ComplianceOutcome $outcome,
        public readonly array $reasons,
        public readonly array $notes,
        public readonly ?ComplianceRuleSet $ruleSet,
        public readonly array $unverifiedRuleLabels = [],
        public readonly array $details = [],
    ) {}

    public function primaryReason(): string
    {
        if ($this->reasons !== []) {
            return $this->reasons[0];
        }

        if ($this->outcome === ComplianceOutcome::Pass) {
            return __('This listing fits the current compliance checks for your profile.');
        }

        return __('This listing did not pass the compliance checks.');
    }

    public function allowsApply(): bool
    {
        return $this->outcome !== ComplianceOutcome::Block;
    }

    public static function blocked(string $reason, ?ComplianceRuleSet $ruleSet = null): self
    {
        return new self(
            outcome: ComplianceOutcome::Block,
            reasons: [$reason],
            notes: [],
            ruleSet: $ruleSet,
            unverifiedRuleLabels: [],
            details: ['unavailable' => true],
        );
    }
}
