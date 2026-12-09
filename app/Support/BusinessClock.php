<?php

namespace App\Support;

use Carbon\CarbonInterface;

/**
 * Calendar "today" for student product date rules (listing ends_on, etc.).
 * App runtime stays on UTC; business days use this zone (Cyprus by default).
 */
final class BusinessClock
{
    public static function timezone(): string
    {
        return (string) config('app.business_timezone', 'Asia/Nicosia');
    }

    public static function now(): CarbonInterface
    {
        return now()->timezone(self::timezone());
    }

    public static function todayDateString(): string
    {
        return self::now()->toDateString();
    }

    public static function today(): CarbonInterface
    {
        return self::now()->copy()->startOfDay();
    }
}
