<?php

namespace App\Support\Auth;

final readonly class UniversityEmailEvaluation
{
    public function __construct(
        public bool $approved,
        public ?string $normalizedEmail,
        public string $message,
        public ?int $institutionId = null,
    ) {}
}
