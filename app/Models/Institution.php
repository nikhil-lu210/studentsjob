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

    public function emailDomains(): HasMany
    {
        return $this->hasMany(InstitutionEmailDomain::class);
    }

    /**
     * Active institutions with exactly one active email domain (signup dropdown).
     *
     * @param  Builder<Institution>  $query
     * @return Builder<Institution>
     */
    public function scopeRegistrableForSignup(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->withCount([
                'emailDomains as active_email_domains_count' => fn ($domains) => $domains->where('is_active', true),
            ])
            ->having('active_email_domains_count', '=', 1)
            ->with(['emailDomains' => fn ($domains) => $domains->where('is_active', true)])
            ->orderBy('name');
    }

    public function singleActiveDomain(): ?string
    {
        $domain = $this->relationLoaded('emailDomains')
            ? $this->emailDomains->firstWhere('is_active', true)
            : $this->emailDomains()->where('is_active', true)->first();

        return $domain?->domain;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
