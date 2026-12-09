<?php

namespace App\Models;

use Database\Factories\InstitutionEmailDomainFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstitutionEmailDomain extends Model
{
    /** @use HasFactory<InstitutionEmailDomainFactory> */
    use HasFactory;

    protected $fillable = [
        'institution_id',
        'domain',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }
}
