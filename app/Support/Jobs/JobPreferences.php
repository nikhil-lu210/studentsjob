<?php

namespace App\Support\Jobs;

use App\Enums\EmploymentType;
use App\Models\JobListing;
use App\Models\StudentProfile;
use Illuminate\Database\Eloquent\Builder;

class JobPreferences
{
    /**
     * @param  Builder<JobListing>  $query
     * @return Builder<JobListing>
     */
    public static function rank(Builder $query, ?StudentProfile $profile): Builder
    {
        if ($profile === null) {
            return $query;
        }

        $profile->loadMissing(['preferredSectors', 'preferredEmploymentTypes']);

        $sectorIds = $profile->preferredSectors
            ->pluck('id')
            ->map(fn ($id): int => (int) $id)
            ->values()
            ->all();

        $types = $profile->preferredEmploymentTypes
            ->map(fn ($row): string => $row->employment_type instanceof EmploymentType
                ? $row->employment_type->value
                : (string) $row->employment_type)
            ->filter()
            ->values()
            ->all();

        $parts = [];
        $bindings = [];

        if ($sectorIds !== []) {
            $placeholders = implode(',', array_fill(0, count($sectorIds), '?'));
            $parts[] = '(case when job_listings.sector_id in ('.$placeholders.') then 1 else 0 end)';
            array_push($bindings, ...$sectorIds);
        }

        if ($types !== []) {
            $placeholders = implode(',', array_fill(0, count($types), '?'));
            $parts[] = '(case when job_listings.employment_type in ('.$placeholders.') then 1 else 0 end)';
            array_push($bindings, ...$types);
        }

        if ($parts === []) {
            return $query;
        }

        return $query->orderByRaw('('.implode(' + ', $parts).') desc', $bindings);
    }
}
