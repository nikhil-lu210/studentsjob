<?php

namespace App\Support\Academic;

use App\Enums\IntakeSeason;
use Carbon\CarbonInterface;

class AcademicSeasonCalendar
{
    /**
     * Ordered teaching windows for a cohort start (summer omitted).
     * Index 0 = semester 1, last index = final no-classes / thesis semester.
     *
     * @return list<array{starts_on: string, ends_on: string}>
     */
    public function teachingWindows(IntakeSeason $season, int $startYear, int $count): array
    {
        if ($count < 1) {
            return [];
        }

        $blocks = [];

        if ($season === IntakeSeason::Winter) {
            // Oct Y–Jan Y+1, Feb Y+1–May Y+1, Oct Y+1–Jan Y+2, Feb Y+2–May Y+2, ...
            for ($i = 0; $i < $count; $i++) {
                $half = intdiv($i, 2);
                if ($i % 2 === 0) {
                    $blocks[] = $this->octJan($startYear + $half);
                } else {
                    $blocks[] = $this->febMay($startYear + $half + 1);
                }
            }
        } else {
            // Feb Y–May Y, Oct Y–Jan Y+1, Feb Y+1–May Y+1, Oct Y+1–Jan Y+2, ...
            for ($i = 0; $i < $count; $i++) {
                $half = intdiv($i, 2);
                if ($i % 2 === 0) {
                    $blocks[] = $this->febMay($startYear + $half);
                } else {
                    $blocks[] = $this->octJan($startYear + $half);
                }
            }
        }

        return $blocks;
    }

    /**
     * @return array{starts_on: string, ends_on: string}
     */
    public function windowContaining(CarbonInterface $date): array
    {
        $month = (int) $date->month;
        $year = (int) $date->year;

        if ($month >= 10) {
            return $this->octJan($year);
        }
        if ($month === 1) {
            return $this->octJan($year - 1);
        }
        if ($month >= 2 && $month <= 5) {
            return $this->febMay($year);
        }

        return [
            'starts_on' => sprintf('%04d-06-01', $year),
            'ends_on' => sprintf('%04d-09-30', $year),
        ];
    }

    public function isSummerDate(CarbonInterface $date): bool
    {
        $month = (int) $date->month;

        return $month >= 6 && $month <= 9;
    }

    /**
     * @return array{starts_on: string, ends_on: string}
     */
    public function octJan(int $octoberYear): array
    {
        return [
            'starts_on' => sprintf('%04d-10-01', $octoberYear),
            'ends_on' => sprintf('%04d-01-31', $octoberYear + 1),
        ];
    }

    /**
     * @return array{starts_on: string, ends_on: string}
     */
    public function febMay(int $year): array
    {
        return [
            'starts_on' => sprintf('%04d-02-01', $year),
            'ends_on' => sprintf('%04d-05-31', $year),
        ];
    }
}
