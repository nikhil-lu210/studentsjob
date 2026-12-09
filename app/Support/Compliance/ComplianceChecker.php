<?php

namespace App\Support\Compliance;

use App\Enums\AcademicPeriodKind;
use App\Enums\ComplianceCheckKey;
use App\Enums\ComplianceOutcome;
use App\Enums\StudentStatus;
use App\Models\AcademicPeriod;
use App\Models\AcademicTerm;
use App\Models\ComplianceRule;
use App\Models\ComplianceRuleSet;
use App\Models\JobListing;
use App\Models\StudentClassSlot;
use App\Models\StudentProfile;
use App\Models\StudentTimetable;
use App\Support\BusinessClock;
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

    public function evaluate(StudentProfile $profile, JobListing $listing): ComplianceResult
    {
        $today = BusinessClock::todayDateString();
        $ruleSet = $this->activeRuleSet($today);

        if ($ruleSet === null) {
            return ComplianceResult::unavailable(
                __('No active compliance rule set covers today. Career Office needs to publish rules before this check can finish.')
            );
        }

        $rules = $ruleSet->rules()->with('sector')->get();
        $period = $this->currentPeriod($profile, $today);
        $periodKind = $period?->kind ?? AcademicPeriodKind::Teaching;
        $timetable = $this->timetableForToday($profile, $today);

        $reasons = [];
        $notes = [];
        $unverified = [];
        $details = [
            'period_kind' => $periodKind->value,
            'period_label' => $period?->label,
            'outside_hours' => (int) ($timetable?->outside_hours_per_week ?? 0),
            'listing_hours' => (int) $listing->scheduled_hours_per_week,
        ];

        $outcome = ComplianceOutcome::Pass;

        $this->collectUnverified($rules, $unverified);

        $groupResult = $this->checkStudentGroup($rules, $profile, $listing);
        $this->mergeCheck($groupResult, $outcome, $reasons, $notes);

        $semesterResult = $this->checkFirstSemester($rules, $profile, $listing);
        $this->mergeCheck($semesterResult, $outcome, $reasons, $notes);

        $sectorResult = $this->checkSectorPermission($rules, $profile, $listing);
        $this->mergeCheck($sectorResult, $outcome, $reasons, $notes);

        $capResult = $this->checkWeeklyHourCap($rules, $profile, $listing, $periodKind, $timetable);
        $this->mergeCheck($capResult, $outcome, $reasons, $notes);
        $details['weekly_cap'] = $capResult['details']['weekly_cap'] ?? null;
        $details['proposed_hours'] = $capResult['details']['proposed_hours'] ?? null;

        $overlapResult = $this->checkClassOverlap($rules, $listing, $timetable);
        $this->mergeCheck($overlapResult, $outcome, $reasons, $notes);
        foreach ($overlapResult['notes'] as $note) {
            if (! in_array($note, $notes, true)) {
                $notes[] = $note;
            }
        }

        if ($unverified !== [] && $outcome === ComplianceOutcome::Pass) {
            $outcome = ComplianceOutcome::Warn;
            $notes[] = __('Some compliance rules used for this check are still marked unverified in admin.');
        }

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

    public function currentPeriod(StudentProfile $profile, string $today): ?AcademicPeriod
    {
        $institutionId = $profile->institution_id;

        $query = AcademicPeriod::query()
            ->whereDate('starts_on', '<=', $today)
            ->whereDate('ends_on', '>=', $today)
            ->whereHas('term', function ($term) use ($institutionId, $today): void {
                $term->where('is_active', true)
                    ->whereDate('starts_on', '<=', $today)
                    ->whereDate('ends_on', '>=', $today);

                if ($institutionId !== null) {
                    $term->where('institution_id', $institutionId);
                }
            })
            ->orderByDesc('starts_on');

        return $query->first();
    }

    public function timetableForToday(StudentProfile $profile, string $today): ?StudentTimetable
    {
        $institutionId = $profile->institution_id;

        $termQuery = AcademicTerm::query()
            ->where('is_active', true)
            ->whereDate('starts_on', '<=', $today)
            ->whereDate('ends_on', '>=', $today);

        if ($institutionId !== null) {
            $termQuery->where('institution_id', $institutionId);
        }

        $term = $termQuery->orderByDesc('starts_on')->first();

        if ($term === null) {
            return null;
        }

        return StudentTimetable::query()
            ->with('classSlots')
            ->where('student_profile_id', $profile->id)
            ->where('academic_term_id', $term->id)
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
    protected function checkStudentGroup(Collection $rules, StudentProfile $profile, JobListing $listing): array
    {
        $rule = $this->matchRule($rules, ComplianceCheckKey::StudentGroup, $profile->student_status);

        if ($rule === null) {
            return [
                'outcome' => ComplianceOutcome::Warn,
                'reasons' => [],
                'notes' => [__('No student-group rule is published for your status yet.')],
            ];
        }

        $allowed = (bool) ($rule->config['may_work'] ?? true);
        $blockedTypes = array_map('strval', $rule->config['blocked_employment_types'] ?? []);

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
    protected function checkFirstSemester(Collection $rules, StudentProfile $profile, JobListing $listing): array
    {
        if (! $profile->is_first_semester) {
            return ['outcome' => ComplianceOutcome::Pass, 'reasons' => [], 'notes' => []];
        }

        $rule = $this->matchRule($rules, ComplianceCheckKey::FirstSemester, $profile->student_status);

        if ($rule === null) {
            return [
                'outcome' => ComplianceOutcome::Warn,
                'reasons' => [],
                'notes' => [__('You marked first semester, but no first-semester rule is published yet.')],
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
        if ($maxHours !== null && (int) $listing->scheduled_hours_per_week > (int) $maxHours) {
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
                'outcome' => ComplianceOutcome::Warn,
                'reasons' => [],
                'notes' => [__('No sector permission rules are published for your status yet.')],
            ];
        }

        $specific = $sectorRules->firstWhere('sector_id', $listing->sector_id);
        $catchAll = $sectorRules->firstWhere('sector_id', null);
        $rule = $specific ?? $catchAll;

        if ($rule === null) {
            return [
                'outcome' => ComplianceOutcome::Block,
                'reasons' => [__('This sector is not listed as allowed for your student group.')],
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
        JobListing $listing,
        AcademicPeriodKind $periodKind,
        ?StudentTimetable $timetable,
    ): array {
        $rule = $this->matchRule($rules, ComplianceCheckKey::WeeklyHourCap, $profile->student_status, $periodKind);

        if ($rule === null) {
            $rule = $this->matchRule($rules, ComplianceCheckKey::WeeklyHourCap, $profile->student_status, null);
        }

        if ($rule === null) {
            return [
                'outcome' => ComplianceOutcome::Warn,
                'reasons' => [],
                'notes' => [__('No weekly hour cap is published for your status and period yet.')],
                'details' => [],
            ];
        }

        $cap = (int) ($rule->config['max_hours'] ?? 0);
        $outside = (int) ($timetable?->outside_hours_per_week ?? 0);
        $proposed = $outside + (int) $listing->scheduled_hours_per_week;

        if ($cap > 0 && $proposed > $cap) {
            return [
                'outcome' => ComplianceOutcome::Block,
                'reasons' => [__(
                    'This job would take you to :proposed hours a week (including :outside hours you declared outside the platform), above the :cap-hour cap for the current :period.',
                    [
                        'proposed' => $proposed,
                        'outside' => $outside,
                        'cap' => $cap,
                        'period' => strtolower($periodKind->label()),
                    ]
                )],
                'notes' => [],
                'details' => ['weekly_cap' => $cap, 'proposed_hours' => $proposed],
            ];
        }

        return [
            'outcome' => ComplianceOutcome::Pass,
            'reasons' => [],
            'notes' => [],
            'details' => ['weekly_cap' => $cap, 'proposed_hours' => $proposed],
        ];
    }

    /**
     * @param  Collection<int, ComplianceRule>  $rules
     * @return array{outcome: ComplianceOutcome, reasons: list<string>, notes: list<string>, details?: array<string, mixed>}
     */
    protected function checkClassOverlap(Collection $rules, JobListing $listing, ?StudentTimetable $timetable): array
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

        if ($timetable === null || $timetable->classSlots->isEmpty()) {
            return [
                'outcome' => ComplianceOutcome::Warn,
                'reasons' => [],
                'notes' => [__('Add your class timetable so we can check for clashes with this job’s work times.')],
            ];
        }

        $jobStart = (string) $listing->work_starts_at;
        $jobEnd = (string) $listing->work_ends_at;
        $reasons = [];

        foreach ($workDays as $day) {
            /** @var StudentClassSlot $slot */
            foreach ($timetable->classSlots->where('day', $day) as $slot) {
                if ($this->timesOverlap($jobStart, $jobEnd, $slot->starts_at, $slot->ends_at)) {
                    $dayLabel = self::WEEKDAY_LABELS[$day] ?? $day;
                    $reasons[] = __(
                        'This job overlaps your :day class :start to :end.',
                        [
                            'day' => $dayLabel,
                            'start' => $slot->starts_at,
                            'end' => $slot->ends_at,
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

    public function timesOverlap(string $aStart, string $aEnd, string $bStart, string $bEnd): bool
    {
        return $aStart < $bEnd && $bStart < $aEnd;
    }
}
