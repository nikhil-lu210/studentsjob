<?php

namespace App\Support\Academic;

use App\Models\AcademicSession;
use App\Models\Institution;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class InstitutionSessionCalendar
{
    /**
     * @return array{starts_on: string, ends_on: string}
     */
    public function windowFor(AcademicSession $session, int $sessionYear): array
    {
        $starts = Carbon::create($sessionYear, $session->start_month, 1)->startOfDay();

        if ($session->end_month >= $session->start_month) {
            $ends = Carbon::create($sessionYear, $session->end_month, 1)->endOfMonth()->startOfDay();
        } else {
            $ends = Carbon::create($sessionYear + 1, $session->end_month, 1)->endOfMonth()->startOfDay();
        }

        return [
            'starts_on' => $starts->toDateString(),
            'ends_on' => $ends->toDateString(),
        ];
    }

    /**
     * Ordered teaching windows from a student's starting session + year.
     *
     * @param  Collection<int, AcademicSession>  $teachingSessions
     * @return list<array{starts_on: string, ends_on: string, academic_session_id: int, session_year: int}>
     */
    public function teachingWindows(
        Collection $teachingSessions,
        AcademicSession $startSession,
        int $startYear,
        int $count,
    ): array {
        if ($count < 1 || $teachingSessions->isEmpty()) {
            return [];
        }

        $ordered = $teachingSessions->values();
        $startIndex = $ordered->search(fn (AcademicSession $s) => $s->id === $startSession->id);
        if ($startIndex === false) {
            $startIndex = 0;
        }

        $windows = [];
        $index = (int) $startIndex;
        $year = $startYear;
        $previousEnd = null;

        for ($i = 0; $i < $count; $i++) {
            $session = $ordered[$index % $ordered->count()];

            if ($i > 0 && $index % $ordered->count() === 0) {
                // Wrapped to first teaching session — typically next academic year's cycle.
                $year = max($year, Carbon::parse($previousEnd)->year);
                if ((int) $session->start_month <= Carbon::parse($previousEnd)->month
                    && ! $this->crossesYearBoundary($session)) {
                    $year++;
                } elseif ($this->crossesYearBoundary($session) === false
                    && Carbon::parse($previousEnd)->month >= $session->start_month) {
                    $year = Carbon::parse($previousEnd)->year + ($session->start_month <= Carbon::parse($previousEnd)->month ? 1 : 0);
                }
            }

            $window = $this->windowFor($session, $year);

            // Ensure this window starts after the previous one.
            while ($previousEnd !== null && $window['starts_on'] <= $previousEnd) {
                $year++;
                $window = $this->windowFor($session, $year);
            }

            $windows[] = [
                ...$window,
                'academic_session_id' => $session->id,
                'session_year' => $year,
            ];

            $previousEnd = $window['ends_on'];
            $index++;

            // After a year-crossing session (e.g. Winter Oct–Jan), next Spring uses Jan's year.
            if ($this->crossesYearBoundary($session)) {
                $year = Carbon::parse($window['ends_on'])->year;
            }
        }

        return $windows;
    }

    public function isBreakDate(Institution $institution, CarbonInterface $date): bool
    {
        $sessions = AcademicSession::query()
            ->where('institution_id', $institution->id)
            ->orderBy('sort_order')
            ->get();

        $month = (int) $date->month;

        foreach ($sessions as $session) {
            if (! $session->is_teaching && $this->monthInRange($month, $session->start_month, $session->end_month)) {
                return true;
            }

            if ($session->break_start_month && $session->break_end_month
                && $this->monthInRange($month, $session->break_start_month, $session->break_end_month)) {
                return true;
            }
        }

        return false;
    }

    public function monthInRange(int $month, int $start, int $end): bool
    {
        if ($start <= $end) {
            return $month >= $start && $month <= $end;
        }

        return $month >= $start || $month <= $end;
    }

    public function crossesYearBoundary(AcademicSession $session): bool
    {
        return $session->end_month < $session->start_month;
    }

    /**
     * Infer session year for a date inside a session's month range.
     */
    public function sessionYearForDate(AcademicSession $session, CarbonInterface $date): int
    {
        $year = (int) $date->year;
        $month = (int) $date->month;

        if ($this->crossesYearBoundary($session) && $month <= $session->end_month) {
            return $year - 1;
        }

        return $year;
    }
}
