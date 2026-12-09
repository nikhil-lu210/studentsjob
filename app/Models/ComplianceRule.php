<?php

namespace App\Models;

use App\Enums\AcademicPeriodKind;
use App\Enums\ComplianceCheckKey;
use App\Enums\StudentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class ComplianceRule extends Model
{
    use LogsActivity;

    protected $fillable = [
        'compliance_rule_set_id',
        'check_key',
        'student_status',
        'period_kind',
        'sector_id',
        'config',
        'is_verified',
        'unverified_label',
    ];

    protected function casts(): array
    {
        return [
            'check_key' => ComplianceCheckKey::class,
            'student_status' => StudentStatus::class,
            'period_kind' => AcademicPeriodKind::class,
            'config' => 'array',
            'is_verified' => 'boolean',
        ];
    }

    public function ruleSet(): BelongsTo
    {
        return $this->belongsTo(ComplianceRuleSet::class, 'compliance_rule_set_id');
    }

    public function sector(): BelongsTo
    {
        return $this->belongsTo(Sector::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
