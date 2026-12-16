<?php

namespace App\Enums;

enum IntakeSeason: string
{
    case Winter = 'winter';
    case Spring = 'spring';

    public function label(): string
    {
        return match ($this) {
            self::Winter => 'Winter (starts October)',
            self::Spring => 'Spring (starts February)',
        };
    }
}
