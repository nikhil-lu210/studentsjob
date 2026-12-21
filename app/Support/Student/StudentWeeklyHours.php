<?php

namespace App\Support\Student;

use App\Models\StudentProfile;

class StudentWeeklyHours
{
    public const MIN = 1;

    public const MAX = 40;

    public const DEFAULT = 20;

    /**
     * @return list<string>
     */
    public static function rules(): array
    {
        return ['required', 'integer', 'min:'.self::MIN, 'max:'.self::MAX];
    }

    public static function forProfile(?StudentProfile $profile): int
    {
        $hours = (int) ($profile?->max_weekly_hours ?? self::DEFAULT);

        if ($hours < self::MIN) {
            return self::DEFAULT;
        }

        return min($hours, self::MAX);
    }
}
