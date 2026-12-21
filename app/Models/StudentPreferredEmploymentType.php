<?php

namespace App\Models;

use App\Enums\EmploymentType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentPreferredEmploymentType extends Model
{
    protected $fillable = [
        'student_profile_id',
        'employment_type',
    ];

    protected function casts(): array
    {
        return [
            'employment_type' => EmploymentType::class,
        ];
    }

    public function studentProfile(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class);
    }
}
