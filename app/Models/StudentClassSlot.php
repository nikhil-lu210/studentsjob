<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentClassSlot extends Model
{
    protected $fillable = [
        'student_timetable_id',
        'day',
        'starts_at',
        'ends_at',
        'label',
    ];

    public function timetable(): BelongsTo
    {
        return $this->belongsTo(StudentTimetable::class, 'student_timetable_id');
    }
}
