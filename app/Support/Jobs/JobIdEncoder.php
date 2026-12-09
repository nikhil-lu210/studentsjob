<?php

namespace App\Support\Jobs;

use App\Support\Demo\DemoCatalog;
use Vinkla\Hashids\Facades\Hashids;

class JobIdEncoder
{
    /**
     * Encode an internal demo catalog job id (e.g. JOB-1001) to an opaque Hashids string.
     */
    public function encode(string $catalogId): string
    {
        $numeric = $this->numericKey($catalogId);

        return Hashids::connection('jobs')->encode($numeric);
    }

    /**
     * Decode a Hashids string back to a catalog job id, or null if invalid/unknown.
     */
    public function decode(string $hash): ?string
    {
        $decoded = Hashids::connection('jobs')->decode($hash);

        if ($decoded === [] || ! isset($decoded[0])) {
            return null;
        }

        $catalogId = 'JOB-'.$decoded[0];

        $exists = collect(DemoCatalog::jobs())->contains(fn (array $job) => $job['id'] === $catalogId);

        return $exists ? $catalogId : null;
    }

    public function findJob(string $hash): ?array
    {
        $catalogId = $this->decode($hash);

        if ($catalogId === null) {
            return null;
        }

        return collect(DemoCatalog::jobs())->firstWhere('id', $catalogId);
    }

    protected function numericKey(string $catalogId): int
    {
        if (preg_match('/(\d+)$/', $catalogId, $matches) !== 1) {
            throw new \InvalidArgumentException('Job catalog id must end with digits.');
        }

        return (int) $matches[1];
    }
}
