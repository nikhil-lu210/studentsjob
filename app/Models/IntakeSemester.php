<?php

namespace App\Models;

use App\Enums\IntakeSemesterKind;
use Database\Factories\IntakeSemesterFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class IntakeSemester extends Model
{
    /** @use HasFactory<IntakeSemesterFactory> */
    use HasFactory;

    protected $fillable = [
        'intake_id',
        'label',
        'kind',
        'starts_on',
        'ends_on',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'kind' => IntakeSemesterKind::class,
            'starts_on' => 'date',
            'ends_on' => 'date',
            'sort_order' => 'integer',
        ];
    }

    public function intake(): BelongsTo
    {
        return $this->belongsTo(Intake::class);
    }

    public function routine(): HasOne
    {
        return $this->hasOne(SemesterRoutine::class);
    }

    public function hasPublishedRoutine(): bool
    {
        return $this->routine()->exists();
    }
}
