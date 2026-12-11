<?php

namespace App\Support\Jobs;

use App\Models\Sector;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ResolveSectorSelection
{
    public function handle(int|string|null $selection): Sector
    {
        if ($selection === null || $selection === '') {
            throw ValidationException::withMessages([
                'sector_id' => __('Choose or create a sector.'),
            ]);
        }

        if (is_int($selection) || (is_string($selection) && ctype_digit($selection))) {
            $sector = Sector::query()
                ->whereKey((int) $selection)
                ->where('is_active', true)
                ->first();

            if ($sector === null) {
                throw ValidationException::withMessages([
                    'sector_id' => __('Choose a sector from the statutory list.'),
                ]);
            }

            return $sector;
        }

        $name = trim((string) $selection);

        if ($name === '' || mb_strlen($name) < 2 || mb_strlen($name) > 120) {
            throw ValidationException::withMessages([
                'sector_id' => __('Enter a valid sector name (2–120 characters).'),
            ]);
        }

        $existing = Sector::query()
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
            ->first();

        if ($existing !== null) {
            if (! $existing->is_active) {
                $existing->forceFill(['is_active' => true])->save();
            }

            return $existing;
        }

        $baseSlug = Str::slug($name) ?: 'sector';
        $slug = $baseSlug;
        $suffix = 2;

        while (Sector::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return Sector::query()->create([
            'name' => $name,
            'slug' => $slug,
            'is_active' => true,
            'sort_order' => 0,
        ]);
    }
}
