<?php

namespace App\Models;

use Database\Factories\InstitutionFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Institution extends Model
{
    /** @use HasFactory<InstitutionFactory> */
    use HasFactory;

    use LogsActivity;

    protected $fillable = [
        'name',
        'slug',
        'domain',
        'is_active',
        'support_email',
        'support_label',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function employerCollaborations(): HasMany
    {
        return $this->hasMany(EmployerInstitution::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(StudentProfile::class);
    }

    public function degreeTypes(): HasMany
    {
        return $this->hasMany(DegreeType::class);
    }

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('name');
    }

    /**
     * Active institutions with a non-empty email domain (signup dropdown).
     *
     * @param  Builder<Institution>  $query
     * @return Builder<Institution>
     */
    public function scopeRegistrableForSignup(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->whereNotNull('domain')
            ->where('domain', '!=', '')
            ->orderBy('name');
    }

    public function singleActiveDomain(): ?string
    {
        $domain = $this->domain;

        return filled($domain) ? (string) $domain : null;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
