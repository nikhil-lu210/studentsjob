<?php

namespace App\Enums;

enum ComplianceCheckKey: string
{
    case StudentGroup = 'student_group';
    case FirstSemester = 'first_semester';
    case WeeklyHourCap = 'weekly_hour_cap';
    case SectorPermission = 'sector_permission';
    case ClassOverlap = 'class_overlap';

    public function label(): string
    {
        return match ($this) {
            self::StudentGroup => 'Student group',
            self::FirstSemester => 'First-semester condition',
            self::WeeklyHourCap => 'Weekly hour cap',
            self::SectorPermission => 'Sector permission',
            self::ClassOverlap => 'Class time overlap',
        };
    }
}
