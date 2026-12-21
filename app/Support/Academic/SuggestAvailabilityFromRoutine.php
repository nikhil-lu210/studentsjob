<?php

namespace App\Support\Academic;

use App\Models\StudentProfile;
use App\Support\BusinessClock;
use App\Support\Compliance\ComplianceChecker;

class SuggestAvailabilityFromRoutine
{
    /** @var array<string, string> */
    private const ROUTINE_DAYS = [
        'Mon' => 'mon',
        'Tue' => 'tue',
        'Wed' => 'wed',
        'Thu' => 'thu',
        'Fri' => 'fri',
        'Sat' => 'sat',
        'Sun' => 'sun',
    ];

    public function __construct(
        protected ResolveStudentSemester $semesters,
        protected FindValidProgramRoutine $routines,
        protected ComplianceChecker $checker,
    ) {}

    /**
     * @return array{available: bool, reason: string|null, periods: list<array{day: string, starts_at: string, ends_at: string}>}
     */
    public function forProfile(StudentProfile $profile): array
    {
        $today = BusinessClock::today();
        $resolution = $this->semesters->forProfile($profile, $today);

        if (($resolution['is_teaching'] ?? false) === true) {
            $routine = $this->routines->forProfile($profile, $today);

            if ($routine === null) {
                return [
                    'available' => false,
                    'reason' => __('Your class routine has not been published yet, so free periods cannot be suggested.'),
                    'periods' => [],
                ];
            }

            $busy = [];

            foreach ($routine->slots as $slot) {
                $day = self::ROUTINE_DAYS[$slot->day] ?? null;

                if ($day === null) {
                    continue;
                }

                $busy[$day][] = [
                    'starts_at' => $this->checker->normalizeTime((string) $slot->start_time),
                    'ends_at' => $this->checker->normalizeTime((string) $slot->end_time),
                ];
            }

            return [
                'available' => true,
                'reason' => null,
                'periods' => $this->freePeriods($busy),
            ];
        }

        if (($resolution['is_last_no_classes'] ?? false)
            || ($resolution['reason'] ?? null) === 'summer_break'
            || ($resolution['reason'] ?? null) === 'after_program_end') {
            return [
                'available' => true,
                'reason' => null,
                'periods' => $this->freePeriods([]),
            ];
        }

        return [
            'available' => false,
            'reason' => __('Free periods can be suggested once your programme and current teaching routine are in place.'),
            'periods' => [],
        ];
    }

    /**
     * @param  array<string, list<array{starts_at: string, ends_at: string}>>  $busyByDay
     * @return list<array{day: string, starts_at: string, ends_at: string}>
     */
    protected function freePeriods(array $busyByDay): array
    {
        $dayStart = $this->checker->normalizeTime((string) config('academic_routines.free_window_day_start', '08:00'));
        $dayEnd = $this->checker->normalizeTime((string) config('academic_routines.free_window_day_end', '20:00'));
        $periods = [];

        foreach (ComplianceChecker::WEEKDAYS as $day) {
            $cursor = $dayStart;
            $busy = $this->mergeBusy($busyByDay[$day] ?? []);

            foreach ($busy as $block) {
                $blockStart = max($block['starts_at'], $dayStart);
                $blockEnd = min($block['ends_at'], $dayEnd);

                if ($blockEnd <= $dayStart || $blockStart >= $dayEnd) {
                    continue;
                }

                if ($cursor < $blockStart) {
                    $periods[] = [
                        'day' => $day,
                        'starts_at' => $cursor,
                        'ends_at' => $blockStart,
                    ];
                }

                if ($blockEnd > $cursor) {
                    $cursor = $blockEnd;
                }
            }

            if ($cursor < $dayEnd) {
                $periods[] = [
                    'day' => $day,
                    'starts_at' => $cursor,
                    'ends_at' => $dayEnd,
                ];
            }
        }

        return $periods;
    }

    /**
     * @param  list<array{starts_at: string, ends_at: string}>  $busy
     * @return list<array{starts_at: string, ends_at: string}>
     */
    protected function mergeBusy(array $busy): array
    {
        usort($busy, fn (array $left, array $right): int => $left['starts_at'] <=> $right['starts_at']);

        $merged = [];

        foreach ($busy as $block) {
            if ($block['ends_at'] <= $block['starts_at']) {
                continue;
            }

            $last = count($merged) - 1;

            if ($last >= 0 && $block['starts_at'] <= $merged[$last]['ends_at']) {
                $merged[$last]['ends_at'] = max($merged[$last]['ends_at'], $block['ends_at']);

                continue;
            }

            $merged[] = $block;
        }

        return $merged;
    }
}
