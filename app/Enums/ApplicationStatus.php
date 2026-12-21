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
    case Left = 'left';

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
            self::Left => 'Left',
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
            self::Left,
        ], true);
    }
}
