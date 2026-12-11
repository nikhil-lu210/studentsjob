<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstitutionRoutineSlot extends Model
{
    protected $fillable = [
        'institution_class_routine_id',
        'day',
        'start_time',
        'end_time',
        'course_code',
        'course_title',
        'location',
    ];

    public function routine(): BelongsTo
    {
        return $this->belongsTo(InstitutionClassRoutine::class, 'institution_class_routine_id');
    }
}
