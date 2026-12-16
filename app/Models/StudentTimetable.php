<?php

namespace App\Models;

use Database\Factories\StudentTimetableFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentTimetable extends Model
{
    /** @use HasFactory<StudentTimetableFactory> */
    use HasFactory;

    protected $fillable = [
        'student_profile_id',
        'academic_term_id',
        'outside_hours_per_week',
    ];

    protected function casts(): array
    {
        return [
            'outside_hours_per_week' => 'integer',
        ];
    }

    public function studentProfile(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class);
    }

    public function academicTerm(): BelongsTo
    {
        return $this->belongsTo(AcademicTerm::class);
    }

    public function classSlots(): HasMany
    {
        return $this->hasMany(StudentClassSlot::class);
    }
}
