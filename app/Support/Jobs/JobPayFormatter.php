<?php

namespace App\Support\Jobs;

use App\Enums\EmploymentType;
use App\Enums\PayPeriod;
use App\Models\JobListing;

class JobPayFormatter
{
    public function format(JobListing $listing): string
    {
        if ($listing->is_unpaid) {
            return $listing->employment_type === EmploymentType::Internship
                ? __('Unpaid internship')
                : __('Unpaid');
        }

        $currency = $listing->currency ?: 'EUR';
        $symbol = $currency === 'EUR' ? '€' : $currency.' ';
        $min = $this->number($listing->pay_min);
        $max = $listing->pay_max !== null ? $this->number($listing->pay_max) : null;
        $period = ($listing->pay_period ?? PayPeriod::Hourly)->label();

        $amount = $max !== null && $max !== $min
            ? $symbol.$min.'–'.$max
            : $symbol.$min;

        return $amount.'/'.$period;
    }

    private function number(mixed $value): string
    {
        $float = (float) $value;

        if (fmod($float, 1.0) === 0.0) {
            return (string) (int) $float;
        }

        return number_format($float, 2, '.', '');
    }
}
