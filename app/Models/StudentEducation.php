<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentEducation extends Model
{
    protected $fillable = [
        'student_profile_id',
        'institution',
        'programme',
        'level',
        'field_of_study',
        'start_year',
        'end_year',
        'is_current',
        'is_current_nup_enrolment',
        'nup_current_key',
    ];

    protected function casts(): array
    {
        return [
            'is_current' => 'boolean',
            'is_current_nup_enrolment' => 'boolean',
        ];
    }

    public function studentProfile(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class);
    }
}
