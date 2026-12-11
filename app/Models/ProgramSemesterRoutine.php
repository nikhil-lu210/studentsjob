<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgramSemesterRoutine extends Model
{
    protected $fillable = [
        'program_id',
        'semester_number',
        'window_starts_on',
        'window_ends_on',
        'uploaded_by',
        'original_filename',
        'checksum',
        'uploaded_at',
    ];

    protected function casts(): array
    {
        return [
            'semester_number' => 'integer',
            'window_starts_on' => 'date',
            'window_ends_on' => 'date',
            'uploaded_at' => 'datetime',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function slots(): HasMany
    {
        return $this->hasMany(ProgramRoutineSlot::class);
    }

    public function isValidOn(CarbonInterface $date): bool
    {
        $day = $date->toDateString();

        return $day >= $this->window_starts_on->toDateString()
            && $day <= $this->window_ends_on->toDateString();
    }

    public function label(): string
    {
        return __(':start – :end', [
            'start' => $this->window_starts_on->format('M j, Y'),
            'end' => $this->window_ends_on->format('M j, Y'),
        ]);
    }
}
