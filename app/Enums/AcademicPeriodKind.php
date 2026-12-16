<?php

namespace App\Enums;

enum AcademicPeriodKind: string
{
    case Teaching = 'teaching';
    case NonTeaching = 'non_teaching';

    public function label(): string
    {
        return match ($this) {
            self::Teaching => 'Teaching period',
            self::NonTeaching => 'Non-teaching period',
        };
    }
}
