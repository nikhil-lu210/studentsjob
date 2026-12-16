<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SemesterRoutine extends Model
{
    protected $fillable = [
        'intake_semester_id',
        'uploaded_by',
        'original_filename',
        'checksum',
        'uploaded_at',
    ];

    protected function casts(): array
    {
        return [
            'uploaded_at' => 'datetime',
        ];
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(IntakeSemester::class, 'intake_semester_id');
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function slots(): HasMany
    {
        return $this->hasMany(RoutineSlot::class);
    }
}
