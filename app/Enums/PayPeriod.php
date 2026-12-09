<?php

namespace App\Enums;

enum PayPeriod: string
{
    case Hourly = 'hourly';
    case Daily = 'daily';
    case Monthly = 'monthly';

    public function label(): string
    {
        return match ($this) {
            self::Hourly => 'hour',
            self::Daily => 'day',
            self::Monthly => 'month',
        };
    }
}
