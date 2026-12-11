<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoutineSlot extends Model
{
    protected $fillable = [
        'semester_routine_id',
        'day',
        'start_time',
        'end_time',
        'course_code',
        'course_title',
        'location',
    ];

    public function routine(): BelongsTo
    {
        return $this->belongsTo(SemesterRoutine::class, 'semester_routine_id');
    }
}
