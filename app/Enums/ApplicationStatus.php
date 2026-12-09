<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case Submitted = 'submitted';
    case Viewed = 'viewed';
    case Shortlisted = 'shortlisted';
    case Offered = 'offered';
    case Accepted = 'accepted';
    case Declined = 'declined';
    case Rejected = 'rejected';
    case Withdrawn = 'withdrawn';

    public function label(): string
    {
        return match ($this) {
            self::Submitted => 'Submitted',
            self::Viewed => 'Viewed',
            self::Shortlisted => 'Shortlisted',
            self::Offered => 'Offered',
            self::Accepted => 'Accepted',
            self::Declined => 'Declined',
            self::Rejected => 'Rejected',
            self::Withdrawn => 'Withdrawn',
        };
    }

    public function allowsWithdraw(): bool
    {
        return in_array($this, [self::Submitted, self::Viewed, self::Shortlisted], true);
    }

    public function isTerminal(): bool
    {
        return in_array($this, [
            self::Accepted,
            self::Declined,
            self::Rejected,
            self::Withdrawn,
        ], true);
    }
}
