<?php

namespace App\Models;

use App\Enums\ComplianceDecisionContext;
use App\Enums\ComplianceOutcome;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplianceDecision extends Model
{
    protected $fillable = [
        'student_profile_id',
        'job_listing_id',
        'context',
        'outcome',
        'reason',
        'compliance_rule_set_id',
        'rule_set_version',
        'details',
    ];

    protected function casts(): array
    {
        return [
            'context' => ComplianceDecisionContext::class,
            'outcome' => ComplianceOutcome::class,
            'details' => 'array',
        ];
    }

    public function studentProfile(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class);
    }

    public function jobListing(): BelongsTo
    {
        return $this->belongsTo(JobListing::class);
    }

    public function ruleSet(): BelongsTo
    {
        return $this->belongsTo(ComplianceRuleSet::class, 'compliance_rule_set_id');
    }
}
