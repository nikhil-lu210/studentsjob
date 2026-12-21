<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentAvailabilityPeriod extends Model
{
    protected $fillable = [
        'student_profile_id',
        'day',
        'starts_at',
        'ends_at',
    ];

    public function studentProfile(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class);
    }
}
