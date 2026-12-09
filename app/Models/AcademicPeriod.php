<?php

namespace App\Models;

use App\Enums\AcademicPeriodKind;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class AcademicPeriod extends Model
{
    use LogsActivity;

    protected $fillable = [
        'academic_term_id',
        'label',
        'kind',
        'starts_on',
        'ends_on',
    ];

    protected function casts(): array
    {
        return [
            'kind' => AcademicPeriodKind::class,
            'starts_on' => 'date',
            'ends_on' => 'date',
        ];
    }

    public function term(): BelongsTo
    {
        return $this->belongsTo(AcademicTerm::class, 'academic_term_id');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
