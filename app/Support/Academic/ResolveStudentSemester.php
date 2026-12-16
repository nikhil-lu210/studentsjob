<?php

namespace App\Support\Academic;

use App\Enums\IntakeSeason;
use App\Models\AcademicSession;
use App\Models\StudentProfile;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class ResolveStudentSemester
{
    public function __construct(
        protected InstitutionSessionCalendar $calendar = new InstitutionSessionCalendar,
        protected AcademicSeasonCalendar $legacyCalendar = new AcademicSeasonCalendar,
    ) {}

    /**
     * @return array{
     *   semester_number: int|null,
     *   is_teaching: bool,
     *   is_last_no_classes: bool,
     *   window: array{starts_on: string, ends_on: string}|null,
     *   academic_session_id: int|null,
     *   session_year: int|null,
     *   reason: string|null
     * }
     */
    public function forProfile(StudentProfile $profile, ?CarbonInterface $on = null): array
    {
        $on = Carbon::parse($on ?? now())->startOfDay();
        $profile->loadMissing(['program', 'academicSession', 'institution']);

        $program = $profile->program;
        $count = $program?->teaching_semester_count !== null
            ? (int) $program->teaching_semester_count
            : null;

        $startSession = $profile->academicSession;
        $startYear = $profile->start_year !== null ? (int) $profile->start_year : null;
        $institution = $profile->institution;

        // Legacy Winter/Spring enum fallback when session FK not set.
        if (! $startSession && $profile->intake_season && $institution && $startYear && $count) {
            return $this->legacyResolution($profile, $on, $count, $startYear);
        }

        if (! $program || ! $startSession || ! $startYear || ! $count || $count < 2 || ! $institution) {
            return $this->empty('missing_academic_setup');
        }

        if ($this->calendar->isBreakDate($institution, $on)) {
            return [
                'semester_number' => null,
                'is_teaching' => false,
                'is_last_no_classes' => false,
                'window' => null,
                'academic_session_id' => null,
                'session_year' => null,
                'reason' => 'summer_break',
            ];
        }

        $teachingSessions = AcademicSession::query()
            ->where('institution_id', $institution->id)
            ->where('is_teaching', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $windows = $this->calendar->teachingWindows($teachingSessions, $startSession, $startYear, $count);
        $date = $on->toDateString();

        foreach ($windows as $index => $window) {
            if ($date >= $window['starts_on'] && $date <= $window['ends_on']) {
                $semesterNumber = $index + 1;
                $isLast = $semesterNumber === $count;

                return [
                    'semester_number' => $semesterNumber,
                    'is_teaching' => ! $isLast,
                    'is_last_no_classes' => $isLast,
                    'window' => [
                        'starts_on' => $window['starts_on'],
                        'ends_on' => $window['ends_on'],
                    ],
                    'academic_session_id' => $window['academic_session_id'],
                    'session_year' => $window['session_year'],
                    'reason' => $isLast ? 'last_semester_no_classes' : null,
                ];
            }
        }

        if ($windows === []) {
            return $this->empty('missing_academic_setup');
        }

        $first = $windows[0];
        if ($date < $first['starts_on']) {
            return $this->empty('before_program_start', [
                'starts_on' => $first['starts_on'],
                'ends_on' => $first['ends_on'],
            ]);
        }

        $last = $windows[array_key_last($windows)];
        if ($date > $last['ends_on']) {
            return $this->empty('after_program_end', [
                'starts_on' => $last['starts_on'],
                'ends_on' => $last['ends_on'],
            ]);
        }

        return $this->empty('outside_teaching_window');
    }

    /**
     * @return array{
     *   semester_number: int|null,
     *   is_teaching: bool,
     *   is_last_no_classes: bool,
     *   window: array{starts_on: string, ends_on: string}|null,
     *   academic_session_id: int|null,
     *   session_year: int|null,
     *   reason: string|null
     * }
     */
    protected function legacyResolution(StudentProfile $profile, CarbonInterface $on, int $count, int $startYear): array
    {
        $season = $profile->intake_season instanceof IntakeSeason
            ? $profile->intake_season
            : IntakeSeason::tryFrom((string) $profile->intake_season);

        if (! $season) {
            return $this->empty('missing_academic_setup');
        }

        if ($this->legacyCalendar->isSummerDate($on)) {
            return [
                'semester_number' => null,
                'is_teaching' => false,
                'is_last_no_classes' => false,
                'window' => $this->legacyCalendar->windowContaining($on),
                'academic_session_id' => null,
                'session_year' => null,
                'reason' => 'summer_break',
            ];
        }

        $windows = $this->legacyCalendar->teachingWindows($season, $startYear, $count);
        $date = $on->toDateString();

        foreach ($windows as $index => $window) {
            if ($date >= $window['starts_on'] && $date <= $window['ends_on']) {
                $semesterNumber = $index + 1;
                $isLast = $semesterNumber === $count;

                return [
                    'semester_number' => $semesterNumber,
                    'is_teaching' => ! $isLast,
                    'is_last_no_classes' => $isLast,
                    'window' => $window,
                    'academic_session_id' => null,
                    'session_year' => null,
                    'reason' => $isLast ? 'last_semester_no_classes' : null,
                ];
            }
        }

        return $this->empty('outside_teaching_window');
    }

    /**
     * @param  array{starts_on: string, ends_on: string}|null  $window
     * @return array{
     *   semester_number: int|null,
     *   is_teaching: bool,
     *   is_last_no_classes: bool,
     *   window: array{starts_on: string, ends_on: string}|null,
     *   academic_session_id: int|null,
     *   session_year: int|null,
     *   reason: string|null
     * }
     */
    protected function empty(string $reason, ?array $window = null): array
    {
        return [
            'semester_number' => null,
            'is_teaching' => false,
            'is_last_no_classes' => false,
            'window' => $window,
            'academic_session_id' => null,
            'session_year' => null,
            'reason' => $reason,
        ];
    }
}
