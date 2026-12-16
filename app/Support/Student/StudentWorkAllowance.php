<?php

namespace App\Support\Student;

use App\Enums\AcademicPeriodKind;
use App\Enums\ComplianceCheckKey;
use App\Enums\Role;
use App\Models\ComplianceRule;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Academic\ResolveStudentSemester;
use App\Support\BusinessClock;
use App\Support\Compliance\ComplianceChecker;
use Illuminate\Support\Collection;

/**
 * What a student may see and apply for, based on hour permission and employment type.
 * Alumni, and students in a thesis or finished programme, are not hour-limited.
 */
class StudentWorkAllowance
{
    public function __construct(
        protected ComplianceChecker $compliance,
        protected ResolveStudentSemester $semesters,
    ) {}

    public function isUnlimited(?User $user): bool
    {
        return $this->resolve($user)['unlimited'];
    }

    public function allows(?User $user, JobListing $listing): bool
    {
        return $this->denialReason($user, $listing) === null;
    }

    public function denialReason(?User $user, JobListing $listing): ?string
    {
        $allowance = $this->resolve($user);

        if ($allowance['unlimited']) {
            return null;
        }

        $type = $listing->employment_type?->value;

        if ($type !== null && in_array($type, $allowance['blocked_employment_types'], true)) {
            return __('This employment type is not allowed for your current work permission.');
        }

        if ((int) $listing->scheduled_hours_per_week > $allowance['max_hours']) {
            return __('This job asks for more hours than you are allowed to work.');
        }

        return null;
    }

    /**
     * @return array{unlimited: bool, max_hours: int, blocked_employment_types: list<string>}
     */
    public function resolve(?User $user): array
    {
        $closed = [
            'unlimited' => false,
            'max_hours' => 0,
            'blocked_employment_types' => [],
        ];

        if ($user === null || ! $user->hasAnyRole([Role::Student->value, Role::Alumni->value])) {
            return $closed;
        }

        if ($user->hasRole(Role::Alumni->value)) {
            return $this->open();
        }

        $profile = $user->studentProfile;

        if ($profile === null) {
            return $closed;
        }

        if ($this->openWork($profile)) {
            return $this->open();
        }

        $today = BusinessClock::todayDateString();
        $rules = $this->compliance->activeRuleSet($today)?->rules ?? collect();
        $periodKind = $this->periodKind($profile, $today);
        $blocked = $this->blockedEmploymentTypes($rules, $profile);
        $legal = $this->legalWeeklyCap($rules, $profile, $periodKind);

        if ($profile->is_first_semester) {
            $firstSemester = $this->firstSemesterCap($rules, $profile);

            if ($firstSemester === 0) {
                return [
                    'unlimited' => false,
                    'max_hours' => 0,
                    'blocked_employment_types' => $blocked,
                ];
            }

            if ($firstSemester !== null) {
                $legal = $legal === null ? $firstSemester : min($legal, $firstSemester);
            }
        }

        return [
            'unlimited' => false,
            'max_hours' => $legal ?? (int) $profile->max_weekly_hours,
            'blocked_employment_types' => $blocked,
        ];
    }

    /**
     * @return array{unlimited: bool, max_hours: int, blocked_employment_types: list<string>}
     */
    protected function open(): array
    {
        return [
            'unlimited' => true,
            'max_hours' => 0,
            'blocked_employment_types' => [],
        ];
    }

    protected function openWork(StudentProfile $profile): bool
    {
        $resolution = $this->semesters->forProfile($profile);

        return (bool) ($resolution['is_last_no_classes'] ?? false)
            || ($resolution['reason'] ?? null) === 'after_program_end';
    }

    protected function periodKind(StudentProfile $profile, string $today): AcademicPeriodKind
    {
        $period = $this->compliance->currentPeriod($profile, $today);

        if ($period !== null) {
            return $period->kind;
        }

        $resolution = $this->semesters->forProfile($profile);

        return ($resolution['is_teaching'] ?? false)
            ? AcademicPeriodKind::Teaching
            : AcademicPeriodKind::NonTeaching;
    }

    /**
     * @param  Collection<int, ComplianceRule>  $rules
     * @return list<string>
     */
    protected function blockedEmploymentTypes(Collection $rules, StudentProfile $profile): array
    {
        $rule = $rules
            ->where('check_key', ComplianceCheckKey::StudentGroup)
            ->first(fn (ComplianceRule $rule): bool => $rule->student_status === null || $rule->student_status === $profile->student_status);

        return array_values(array_map(
            'strval',
            $rule->config['blocked_employment_types'] ?? [],
        ));
    }

    /**
     * @param  Collection<int, ComplianceRule>  $rules
     */
    protected function legalWeeklyCap(Collection $rules, StudentProfile $profile, AcademicPeriodKind $periodKind): ?int
    {
        $rule = $rules
            ->where('check_key', ComplianceCheckKey::WeeklyHourCap)
            ->first(function (ComplianceRule $rule) use ($profile, $periodKind): bool {
                $statusMatches = $rule->student_status === null || $rule->student_status === $profile->student_status;
                $periodMatches = $rule->period_kind === null || $rule->period_kind === $periodKind;

                return $statusMatches && $periodMatches && $rule->period_kind === $periodKind;
            });

        if ($rule === null) {
            return null;
        }

        $cap = (int) ($rule->config['max_hours'] ?? 0);

        return $cap > 0 ? $cap : 0;
    }

    /**
     * @param  Collection<int, ComplianceRule>  $rules
     */
    protected function firstSemesterCap(Collection $rules, StudentProfile $profile): ?int
    {
        $rule = $rules
            ->where('check_key', ComplianceCheckKey::FirstSemester)
            ->first(fn (ComplianceRule $rule): bool => $rule->student_status === null || $rule->student_status === $profile->student_status);

        if ($rule === null) {
            return null;
        }

        if ((bool) ($rule->config['block_all_work'] ?? false)) {
            return 0;
        }

        $max = (int) ($rule->config['max_hours'] ?? 0);

        return $max > 0 ? $max : 0;
    }
}
