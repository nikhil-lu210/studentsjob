<?php

namespace App\Enums;

enum IntakeSemesterKind: string
{
    case Teaching = 'teaching';
    case Break = 'break';
    case NoClasses = 'no_classes';

    public function label(): string
    {
        return match ($this) {
            self::Teaching => 'Teaching',
            self::Break => 'Break',
            self::NoClasses => 'No classes',
        };
    }

    public function isClassFreeWithoutRoutine(): bool
    {
        return $this === self::Break || $this === self::NoClasses;
    }
}
