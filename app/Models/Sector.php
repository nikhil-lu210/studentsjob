<?php

namespace App\Models;

use Database\Factories\SectorFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class Sector extends Model
{
    /** @use HasFactory<SectorFactory> */
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (Sector $sector): void {
            if ($sector->jobListings()->exists()) {
                throw ValidationException::withMessages([
                    'sector' => __('This sector still has job listings. Move or remove those listings first.'),
                ]);
            }
        });
    }

    public function jobListings(): HasMany
    {
        return $this->hasMany(JobListing::class);
    }
}
