<?php

namespace App\Models;

use Database\Factories\IntakeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Intake extends Model
{
    /** @use HasFactory<IntakeFactory> */
    use HasFactory;

    protected $fillable = [
        'program_id',
        'label',
        'starts_on',
        'is_open',
    ];

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'is_open' => 'boolean',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function semesters(): HasMany
    {
        return $this->hasMany(IntakeSemester::class)->orderBy('sort_order')->orderBy('starts_on');
    }
}
