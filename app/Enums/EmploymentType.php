<?php

namespace App\Enums;

enum EmploymentType: string
{
    case PartTime = 'part_time';
    case FullTime = 'full_time';
    case Internship = 'internship';

    public function label(): string
    {
        return match ($this) {
            self::PartTime => 'Part-time',
            self::FullTime => 'Full-time',
            self::Internship => 'Internship',
        };
    }
}
