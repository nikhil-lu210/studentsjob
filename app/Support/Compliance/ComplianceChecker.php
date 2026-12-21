<?php

namespace App\Support\Compliance;

use App\Enums\AcademicPeriodKind;
use App\Enums\ComplianceCheckKey;
use App\Enums\ComplianceOutcome;
use App\Enums\Role;
use App\Enums\StudentStatus;
use App\Models\AcademicPeriod;
use App\Models\AcademicTerm;
use App\Models\ComplianceRule;
use App\Models\ComplianceRuleSet;
use App\Models\JobListing;
use App\Models\StudentAvailabilityPeriod;
use App\Models\StudentClassSlot;
use App\Models\StudentProfile;
use App\Models\StudentTimetable;
use App\Support\Academic\ResolveStudentSemester;
use App\Support\Applications\ActivePlatformHours;
use App\Support\BusinessClock;
use App\Support\Jobs\JobSkills;
use App\Support\Student\StudentWeeklyHours;
use Illuminate\Support\Collection;

class ComplianceChecker
{
    /** @var list<string> */
    public const WEEKDAYS = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];

    /** @var array<string, string> */
    public const WEEKDAY_LABELS = [
        'mon' => 'Monday',
        'tue' => 'Tuesday',
        'wed' => 'Wednesday',
        'thu' => 'Thursday',
        'fri' => 'Friday',
        'sat' => 'Saturday',
        'sun' => 'Sunday',
    ];

    public function evaluate(
        StudentProfile $profile,
        JobListing $listing,
        ?int $proposedHours = null,
        ?int $excludeApplicationId = null,
    ): ComplianceResult {
        if ($profile->institution_id === null) {
            return ComplianceResult::blocked(
                __('Your account is not linked to an institution. Contact the Career Office before applying.')
            );
        }

        $today = BusinessClock::todayDateString();
        $ruleSet = $this->activeRuleSet($today);

        if ($ruleSet === null) {
            return ComplianceResult::blocked(
                __('No active compliance rule set covers today. Ask the Career Office to publish rules, then try again.')
            );
        }

        $term = $this->currentTerm($profile, $today);

        if ($term === null) {
            return ComplianceResult::blocked(
                __('No academic term covers today for your institution. Ask the Career Office to set the calendar, then try again.'),
                $ruleSet,
            );
        }

        $timetable = StudentTimetable::query()
            ->with('classSlots')
            ->where('student_profile_id', $profile->id)
            ->where('academic_term_id', $term->id)
            ->first();

        $resolution = app(ResolveStudentSemester::class)->forProfile($profile);
        $openWork = (bool) ($resolution['is_last_no_classes'] ?? false)
            || ($resolution['reason'] ?? null) === 'after_program_end';

        if ($timetable === null && ! $openWork) {
            return ComplianceResult::blocked(
                __('Save your class timetable for the current term before we can check this job. Open Class timetable, add your classes, then return here.'),
                $ruleSet,
            );
        }

        $rules = $ruleSet->rules()->with('sector')->get();
        $period = $this->currentPeriod($profile, $today);
        $periodKind = $period?->kind ?? AcademicPeriodKind::Teaching;
        $thisHours = $proposedHours ?? (int) $listing->scheduled_hours_per_week;
        $hoursService = app(ActivePlatformHours::class);
        // Offer / accept paths pass proposedHours and must reserve other open offers too.
        $platformHours = $proposedHours !== null
            ? $hoursService->reservedForProfile($profile, $excludeApplicationId)
            : $hoursService->forProfile($profile, $excludeApplicationId);

        $reasons = [];
        $notes = [];
        $unverified = [];
        $details = [
            'period_kind' => $periodKind->value,
            'period_label' => $period?->label,
            'outside_hours' => (int) ($timetable?->outside_hours_per_week ?? 0),
            'listing_hours' => $thisHours,
            'platform_hours' => $platformHours,
            'outside_hours_self_declared' => true,
        ];

        $outcome = ComplianceOutcome::Pass;

        $this->collectUnverified($rules, $unverified);

        $groupResult = $this->checkStudentGroup($rules, $profile, $listing, $openWork);
        $this->mergeCheck($groupResult, $outcome, $reasons, $notes);

        $semesterResult = $this->checkFirstSemester($rules, $profile, $listing, $thisHours);
        $this->mergeCheck($semesterResult, $outcome, $reasons, $notes);

        $sectorResult = $this->checkSectorPermission($rules, $profile, $listing);
        $this->mergeCheck($sectorResult, $outcome, $reasons, $notes);

        if ($openWork) {
            $notes[] = __('No class timetable applies, so internships and hiring positions stay open.');
            $details['open_work'] = true;
        }

        $profile->loadMissing('user');
        if (! $profile->user?->hasRole(Role::Alumni->value)) {
            $capResult = $this->checkWeeklyHourCap($rules, $profile, $periodKind, $timetable, $thisHours, $platformHours);
            $this->mergeCheck($capResult, $outcome, $reasons, $notes);
            $details['weekly_cap'] = $capResult['details']['weekly_cap'] ?? null;
            $details['proposed_hours'] = $capResult['details']['proposed_hours'] ?? null;
            $details['rule_set_weekly_cap'] = $capResult['details']['rule_set_weekly_cap'] ?? null;
        }

        if (! $openWork && $timetable !== null) {
            $overlapResult = $this->checkClassOverlap($rules, $listing, $timetable);
            $this->mergeCheck($overlapResult, $outcome, $reasons, $notes);
        }

        $availabilityResult = $this->checkAvailability($profile, $listing);
        $this->mergeCheck($availabilityResult, $outcome, $reasons, $notes);

        $skillsResult = $this->checkRequiredSkills($profile, $listing);
        $this->mergeCheck($skillsResult, $outcome, $reasons, $notes);

        return new ComplianceResult(
            outcome: $outcome,
            reasons: array_values(array_unique($reasons)),
            notes: array_values(array_unique($notes)),
            ruleSet: $ruleSet,
            unverifiedRuleLabels: array_values(array_unique($unverified)),
            details: $details,
        );
    }

    public function activeRuleSet(string $today): ?ComplianceRuleSet
    {
        return ComplianceRuleSet::query()
            ->where('is_active', true)
            ->whereDate('effective_from', '<=', $today)
            ->where(function ($query) use ($today): void {
                $query->whereNull('effective_to')
                    ->orWhereDate('effective_to', '>=', $today);
            })
            ->orderByDesc('effective_from')
            ->first();
    }

    public function currentTerm(StudentProfile $profile, string $today): ?AcademicTerm
    {
        if ($profile->institution_id === null) {
            return null;
        }

        return AcademicTerm::query()
            ->where('is_active', true)
            ->where('institution_id', $profile->institution_id)
            ->whereDate('starts_on', '<=', $today)
            ->whereDate('ends_on', '>=', $today)
            ->orderByDesc('starts_on')
            ->first();
    }

    public function currentPeriod(StudentProfile $profile, string $today): ?AcademicPeriod
    {
        if ($profile->institution_id === null) {
            return null;
        }

        return AcademicPeriod::query()
            ->whereDate('starts_on', '<=', $today)
            ->whereDate('ends_on', '>=', $today)
            ->whereHas('term', function ($term) use ($profile, $today): void {
                $term->where('is_active', true)
                    ->where('institution_id', $profile->institution_id)
                    ->whereDate('starts_on', '<=', $today)
                    ->whereDate('ends_on', '>=', $today);
            })
            ->orderByDesc('starts_on')
            ->first();
    }

    /**
     * @param  Collection<int, ComplianceRule>  $rules
     * @param  list<string>  $unverified
     */
    protected function collectUnverified(Collection $rules, array &$unverified): void
    {
        foreach ($rules as $rule) {
            if ($rule->is_verified) {
                continue;
            }

            $unverified[] = $rule->unverified_label
                ?: ($rule->check_key->label().' (unverified)');
        }
    }

    /**
     * @param  array{outcome: ComplianceOutcome, reasons: list<string>, notes: list<string>, details?: array<string, mixed>}  $check
     * @param  list<string>  $reasons
     * @param  list<string>  $notes
     */
    protected function mergeCheck(array $check, ComplianceOutcome &$outcome, array &$reasons, array &$notes): void
    {
        foreach ($check['reasons'] as $reason) {
            $reasons[] = $reason;
        }
        foreach ($check['notes'] as $note) {
            $notes[] = $note;
        }

        $outcome = $this->worseOutcome($outcome, $check['outcome']);
    }

    protected function worseOutcome(ComplianceOutcome $current, ComplianceOutcome $next): ComplianceOutcome
    {
        $rank = [
            ComplianceOutcome::Pass->value => 0,
            ComplianceOutcome::Warn->value => 1,
            ComplianceOutcome::Block->value => 2,
        ];

        return ($rank[$next->value] ?? 0) > ($rank[$current->value] ?? 0) ? $next : $current;
    }

    /**
     * @param  Collection<int, ComplianceRule>  $rules
     * @return array{outcome: ComplianceOutcome, reasons: list<string>, notes: list<string>, details?: array<string, mixed>}
     */
    protected function checkStudentGroup(Collection $rules, StudentProfile $profile, JobListing $listing, bool $openWork = false): array
    {
        $rule = $this->matchRule($rules, ComplianceCheckKey::StudentGroup, $profile->student_status);

        if ($rule === null) {
            return [
                'outcome' => ComplianceOutcome::Block,
                'reasons' => [__('No student-group rule is published for your status. Ask the Career Office to add one, then try again.')],
                'notes' => [],
            ];
        }

        $allowed = (bool) ($rule->config['may_work'] ?? false);
        $blockedTypes = $openWork
            ? []
            : array_map('strval', $rule->config['blocked_employment_types'] ?? []);

        if (! $allowed) {
            return [
                'outcome' => ComplianceOutcome::Block,
                'reasons' => [__('Your student group is not allowed to take paid work under the current rules.')],
                'notes' => [],
            ];
        }

        if (in_array($listing->employment_type->value, $blockedTypes, true)) {
            return [
                'outcome' => ComplianceOutcome::Block,
                'reasons' => [__('This employment type is not allowed for your student group under the current rules.')],
                'notes' => [],
            ];
        }

        return ['outcome' => ComplianceOutcome::Pass, 'reasons' => [], 'notes' => []];
    }

    /**
     * @param  Collection<int, ComplianceRule>  $rules
     * @return array{outcome: ComplianceOutcome, reasons: list<string>, notes: list<string>, details?: array<string, mixed>}
     */
    protected function checkFirstSemester(
        Collection $rules,
        StudentProfile $profile,
        JobListing $listing,
        int $thisHours,
    ): array {
        if (! $profile->is_first_semester) {
            return ['outcome' => ComplianceOutcome::Pass, 'reasons' => [], 'notes' => []];
        }

        $rule = $this->matchRule($rules, ComplianceCheckKey::FirstSemester, $profile->student_status);

        if ($rule === null) {
            return [
                'outcome' => ComplianceOutcome::Block,
                'reasons' => [__('You are marked as first semester, but no first-semester rule is published for your status. Ask the Career Office to add one.')],
                'notes' => [],
            ];
        }

        if ((bool) ($rule->config['block_all_work'] ?? false)) {
            return [
                'outcome' => ComplianceOutcome::Block,
                'reasons' => [__('First-semester students cannot take this work under the current rules.')],
                'notes' => [],
            ];
        }

        $maxHours = $rule->config['max_hours'] ?? null;
        if ($maxHours === null || (int) $maxHours <= 0) {
            return [
                'outcome' => ComplianceOutcome::Block,
                'reasons' => [__('The first-semester hour rule is incomplete. Ask the Career Office to fix it, then try again.')],
                'notes' => [],
            ];
        }

        if ($thisHours > (int) $maxHours) {
            return [
                'outcome' => ComplianceOutcome::Block,
                'reasons' => [__('This job asks for more hours than the first-semester limit (:max hours a week).', ['max' => (int) $maxHours])],
                'notes' => [],
            ];
        }

        return ['outcome' => ComplianceOutcome::Pass, 'reasons' => [], 'notes' => []];
    }

    /**
     * @param  Collection<int, ComplianceRule>  $rules
     * @return array{outcome: ComplianceOutcome, reasons: list<string>, notes: list<string>, details?: array<string, mixed>}
     */
    protected function checkSectorPermission(Collection $rules, StudentProfile $profile, JobListing $listing): array
    {
        $status = $profile->student_status;
        $sectorRules = $rules
            ->where('check_key', ComplianceCheckKey::SectorPermission)
            ->filter(fn (ComplianceRule $rule): bool => $rule->student_status === null || $rule->student_status === $status);

        if ($sectorRules->isEmpty()) {
            return [
                'outcome' => ComplianceOutcome::Block,
                'reasons' => [__('No sector permission rules are published for your status. Ask the Career Office to add them, then try again.')],
                'notes' => [],
            ];
        }

        $specific = $sectorRules->firstWhere('sector_id', $listing->sector_id);
        $catchAll = $sectorRules->firstWhere('sector_id', null);
        $rule = $specific ?? $catchAll;

        if ($rule === null) {
            return [
                'outcome' => ComplianceOutcome::Block,
                'reasons' => [__('This sector is not listed as allowed for your student group. Ask the Career Office if that is wrong.')],
                'notes' => [],
            ];
        }

        if (! (bool) ($rule->config['allowed'] ?? false)) {
            $sectorName = $listing->sector?->name ?? __('this sector');

            return [
                'outcome' => ComplianceOutcome::Block,
                'reasons' => [__('Your student group is not allowed to work in :sector under the current rules.', ['sector' => $sectorName])],
                'notes' => [],
            ];
        }

        return ['outcome' => ComplianceOutcome::Pass, 'reasons' => [], 'notes' => []];
    }

    /**
     * @param  Collection<int, ComplianceRule>  $rules
     * @return array{outcome: ComplianceOutcome, reasons: list<string>, notes: list<string>, details?: array<string, mixed>}
     */
    protected function checkWeeklyHourCap(
        Collection $rules,
        StudentProfile $profile,
        AcademicPeriodKind $periodKind,
        ?StudentTimetable $timetable,
        int $thisHours,
        int $platformHours,
    ): array {
        $limit = StudentWeeklyHours::forProfile($profile);
        $outside = (int) ($timetable?->outside_hours_per_week ?? 0);
        $proposed = $outside + $platformHours + $thisHours;
        $ruleCap = $this->publishedWeeklyCap($rules, $profile, $periodKind);
        $notes = [];

        if ($ruleCap !== null && $ruleCap !== $limit) {
            $notes[] = __(
                'The current rule set suggests :cap hours a week for this period. Your own weekly limit of :limit hours decides eligibility.',
                ['cap' => $ruleCap, 'limit' => $limit],
            );
        }

        $details = [
            'weekly_cap' => $limit,
            'proposed_hours' => $proposed,
            'rule_set_weekly_cap' => $ruleCap,
        ];

        if ($proposed > $limit) {
            return [
                'outcome' => ComplianceOutcome::Block,
                'reasons' => [__(
                    'This job would take you to :proposed hours a week: :outside hours of work outside the platform + :platform hours already accepted + :job hours for this job. Your weekly limit is :limit hours.',
                    [
                        'proposed' => $proposed,
                        'outside' => $outside,
                        'platform' => $platformHours,
                        'job' => $thisHours,
                        'limit' => $limit,
                    ]
                )],
                'notes' => $notes,
                'details' => $details,
            ];
        }

        return [
            'outcome' => ComplianceOutcome::Pass,
            'reasons' => [],
            'notes' => $notes,
            'details' => $details,
        ];
    }

    /**
     * @param  Collection<int, ComplianceRule>  $rules
     */
    protected function publishedWeeklyCap(Collection $rules, StudentProfile $profile, AcademicPeriodKind $periodKind): ?int
    {
        $rule = $this->matchRule($rules, ComplianceCheckKey::WeeklyHourCap, $profile->student_status, $periodKind);

        if ($rule === null) {
            $rule = $this->matchRule($rules, ComplianceCheckKey::WeeklyHourCap, $profile->student_status, null);
        }

        if ($rule === null) {
            return null;
        }

        $cap = (int) ($rule->config['max_hours'] ?? 0);

        return $cap > 0 ? $cap : null;
    }

    /**
     * @param  Collection<int, ComplianceRule>  $rules
     * @return array{outcome: ComplianceOutcome, reasons: list<string>, notes: list<string>, details?: array<string, mixed>}
     */
    protected function checkClassOverlap(Collection $rules, JobListing $listing, StudentTimetable $timetable): array
    {
        $rule = $rules->firstWhere('check_key', ComplianceCheckKey::ClassOverlap);
        $enabled = $rule === null ? true : (bool) ($rule->config['enabled'] ?? true);

        $workDays = array_values(array_filter(
            is_array($listing->work_days) ? $listing->work_days : [],
            fn ($day): bool => is_string($day) && in_array($day, self::WEEKDAYS, true),
        ));
        $hasTimes = $workDays !== []
            && filled($listing->work_starts_at)
            && filled($listing->work_ends_at);

        if (! $hasTimes) {
            return [
                'outcome' => ComplianceOutcome::Pass,
                'reasons' => [],
                'notes' => [__('Work times not stated — the class clash check was skipped for this listing.')],
            ];
        }

        if (! $enabled) {
            return [
                'outcome' => ComplianceOutcome::Pass,
                'reasons' => [],
                'notes' => [__('Class overlap checking is turned off in the current rule set.')],
            ];
        }

        $jobStart = $this->normalizeTime((string) $listing->work_starts_at);
        $jobEnd = $this->normalizeTime((string) $listing->work_ends_at);
        $reasons = [];

        foreach ($workDays as $day) {
            /** @var StudentClassSlot $slot */
            foreach ($timetable->classSlots->where('day', $day) as $slot) {
                $slotStart = $this->normalizeTime($slot->starts_at);
                $slotEnd = $this->normalizeTime($slot->ends_at);

                if ($this->timesOverlap($jobStart, $jobEnd, $slotStart, $slotEnd)) {
                    $dayLabel = self::WEEKDAY_LABELS[$day] ?? $day;
                    $reasons[] = __(
                        'This job overlaps your :day class :start to :end.',
                        [
                            'day' => $dayLabel,
                            'start' => $slotStart,
                            'end' => $slotEnd,
                        ]
                    );
                }
            }
        }

        if ($reasons !== []) {
            return [
                'outcome' => ComplianceOutcome::Block,
                'reasons' => $reasons,
                'notes' => [],
            ];
        }

        return ['outcome' => ComplianceOutcome::Pass, 'reasons' => [], 'notes' => []];
    }

    /**
     * @return array{outcome: ComplianceOutcome, reasons: list<string>, notes: list<string>}
     */
    protected function checkAvailability(StudentProfile $profile, JobListing $listing): array
    {
        $periods = $profile->availabilityPeriods()->get();

        if ($periods->isEmpty()) {
            return [
                'outcome' => ComplianceOutcome::Block,
                'reasons' => [__('Save your work availability before applying. Open Work availability, add the times you can work, then return here.')],
                'notes' => [],
            ];
        }

        $workDays = array_values(array_filter(
            is_array($listing->work_days) ? $listing->work_days : [],
            fn ($day): bool => is_string($day) && in_array($day, self::WEEKDAYS, true),
        ));
        $hasTimes = $workDays !== []
            && filled($listing->work_starts_at)
            && filled($listing->work_ends_at);

        if (! $hasTimes) {
            return ['outcome' => ComplianceOutcome::Pass, 'reasons' => [], 'notes' => []];
        }

        $jobStart = $this->normalizeTime((string) $listing->work_starts_at);
        $jobEnd = $this->normalizeTime((string) $listing->work_ends_at);
        $windowsByDay = $this->mergedAvailabilityByDay($periods);
        $reasons = [];

        foreach ($workDays as $day) {
            $dayLabel = self::WEEKDAY_LABELS[$day] ?? $day;
            $windows = $windowsByDay[$day] ?? [];

            if ($windows === []) {
                $reasons[] = __(
                    'This job needs you on :day :start to :end, and you have not marked yourself available that day.',
                    ['day' => $dayLabel, 'start' => $jobStart, 'end' => $jobEnd],
                );

                continue;
            }

            if (! $this->shiftIsCovered($windows, $jobStart, $jobEnd)) {
                $reasons[] = __(
                    'This job runs :day :start to :end, which is not fully inside your availability that day.',
                    ['day' => $dayLabel, 'start' => $jobStart, 'end' => $jobEnd],
                );
            }
        }

        if ($reasons !== []) {
            return [
                'outcome' => ComplianceOutcome::Block,
                'reasons' => $reasons,
                'notes' => [],
            ];
        }

        return ['outcome' => ComplianceOutcome::Pass, 'reasons' => [], 'notes' => []];
    }

    /**
     * @return array{outcome: ComplianceOutcome, reasons: list<string>, notes: list<string>}
     */
    protected function checkRequiredSkills(StudentProfile $profile, JobListing $listing): array
    {
        $missing = JobSkills::missingRequiredNames($profile, $listing);

        if ($missing === []) {
            return ['outcome' => ComplianceOutcome::Pass, 'reasons' => [], 'notes' => []];
        }

        $listed = implode(', ', $missing);

        return [
            'outcome' => ComplianceOutcome::Block,
            'reasons' => [__(
                'This job requires :skills, which you have not listed. A required skill is a hard constraint.',
                ['skills' => $listed],
            )],
            'notes' => [],
        ];
    }

    /**
     * @param  Collection<int, StudentAvailabilityPeriod>  $periods
     * @return array<string, list<array{start: string, end: string}>>
     */
    protected function mergedAvailabilityByDay(Collection $periods): array
    {
        $grouped = [];

        foreach ($periods as $period) {
            $day = (string) $period->day;
            $grouped[$day][] = [
                'start' => $this->normalizeTime((string) $period->starts_at),
                'end' => $this->normalizeTime((string) $period->ends_at),
            ];
        }

        foreach ($grouped as $day => $windows) {
            usort($windows, fn (array $left, array $right): int => $left['start'] <=> $right['start']);
            $merged = [];

            foreach ($windows as $window) {
                $last = count($merged) - 1;
                if ($last >= 0 && $window['start'] <= $merged[$last]['end']) {
                    $merged[$last]['end'] = max($merged[$last]['end'], $window['end']);

                    continue;
                }

                $merged[] = $window;
            }

            $grouped[$day] = $merged;
        }

        return $grouped;
    }

    /**
     * @param  list<array{start: string, end: string}>  $windows
     */
    protected function shiftIsCovered(array $windows, string $jobStart, string $jobEnd): bool
    {
        foreach ($windows as $window) {
            if ($window['start'] <= $jobStart && $window['end'] >= $jobEnd) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  Collection<int, ComplianceRule>  $rules
     */
    protected function matchRule(
        Collection $rules,
        ComplianceCheckKey $key,
        ?StudentStatus $status,
        ?AcademicPeriodKind $periodKind = null,
    ): ?ComplianceRule {
        return $rules
            ->where('check_key', $key)
            ->filter(function (ComplianceRule $rule) use ($status, $periodKind): bool {
                if ($rule->student_status !== null && $rule->student_status !== $status) {
                    return false;
                }

                if ($periodKind !== null && $rule->period_kind !== null && $rule->period_kind !== $periodKind) {
                    return false;
                }

                if ($periodKind === null && $rule->period_kind !== null) {
                    return false;
                }

                return true;
            })
            ->sortByDesc(fn (ComplianceRule $rule): int => $rule->student_status !== null ? 1 : 0)
            ->first();
    }

    /**
     * Half-open intervals: a class ending at 12:00 does not clash with a job starting at 12:00.
     */
    public function timesOverlap(string $aStart, string $aEnd, string $bStart, string $bEnd): bool
    {
        $aStart = $this->normalizeTime($aStart);
        $aEnd = $this->normalizeTime($aEnd);
        $bStart = $this->normalizeTime($bStart);
        $bEnd = $this->normalizeTime($bEnd);

        return $aStart < $bEnd && $bStart < $aEnd;
    }

    public function normalizeTime(string $time): string
    {
        $time = trim($time);

        if (preg_match('/^\d{1,2}:\d{2}/', $time, $matches) === 1) {
            [$hours, $minutes] = array_map('intval', explode(':', substr($time, 0, 5)));

            return sprintf('%02d:%02d', $hours, $minutes);
        }

        return $time;
    }
}
