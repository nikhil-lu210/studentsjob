<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramRoutineSlot extends Model
{
    protected $fillable = [
        'program_semester_routine_id',
        'day',
        'start_time',
        'end_time',
        'course_code',
        'course_title',
        'location',
    ];

    public function routine(): BelongsTo
    {
        return $this->belongsTo(ProgramSemesterRoutine::class, 'program_semester_routine_id');
    }
}
