<?php

namespace App\Enums;

enum JobListingLifecycleStatus: string
{
    case Draft = 'draft';
    case Published = 'published';
    case Paused = 'paused';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Published => 'Published',
            self::Paused => 'Paused',
            self::Closed => 'Closed',
        };
    }

    public function isVisibleToStudents(): bool
    {
        return $this === self::Published;
    }
}
