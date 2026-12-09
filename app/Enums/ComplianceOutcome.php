<?php

namespace App\Enums;

enum ComplianceOutcome: string
{
    case Pass = 'pass';
    case Warn = 'warn';
    case Block = 'block';

    public function label(): string
    {
        return match ($this) {
            self::Pass => 'Allowed',
            self::Warn => 'Caution',
            self::Block => 'Not allowed',
        };
    }
}
