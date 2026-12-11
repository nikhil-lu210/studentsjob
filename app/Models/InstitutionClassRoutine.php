<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InstitutionClassRoutine extends Model
{
    protected $fillable = [
        'institution_id',
        'academic_session_id',
        'session_year',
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
            'session_year' => 'integer',
            'window_starts_on' => 'date',
            'window_ends_on' => 'date',
            'uploaded_at' => 'datetime',
        ];
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class);
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function slots(): HasMany
    {
        return $this->hasMany(InstitutionRoutineSlot::class);
    }

    public function isValidOn(CarbonInterface $date): bool
    {
        $day = $date->toDateString();

        return $day >= $this->window_starts_on->toDateString()
            && $day <= $this->window_ends_on->toDateString();
    }

    public function label(): string
    {
        $session = $this->academicSession?->name ?? __('Session');

        return __(':session :year · :start – :end', [
            'session' => $session,
            'year' => $this->session_year,
            'start' => $this->window_starts_on->format('M j, Y'),
            'end' => $this->window_ends_on->format('M j, Y'),
        ]);
    }
}
