<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstitutionRoutineSlot extends Model
{
    protected $fillable = [
        'institution_class_routine_id',
        'degree_type_id',
        'program_id',
        'semester_number',
        'day',
        'start_time',
        'end_time',
        'subject_code',
        'subject',
        'location',
    ];

    protected function casts(): array
    {
        return [
            'semester_number' => 'integer',
        ];
    }

    public function routine(): BelongsTo
    {
        return $this->belongsTo(InstitutionClassRoutine::class, 'institution_class_routine_id');
    }

    public function degreeType(): BelongsTo
    {
        return $this->belongsTo(DegreeType::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function displayTitle(): string
    {
        return $this->subject ?: ($this->subject_code ?: __('Class'));
    }
}
