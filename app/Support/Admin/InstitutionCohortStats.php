<?php

namespace App\Support\Admin;

use App\Enums\ApplicationStatus;
use App\Enums\Role;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\StudentProfile;
use App\Support\Academic\ResolveStudentSemester;
use App\Support\BusinessClock;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class InstitutionCohortStats
{
    public function __construct(protected ResolveStudentSemester $semesters) {}

    /**
     * @return array<string, mixed>
     */
    /**
     * @return array<string, mixed>
     */
    public function forPlatform(): array
    {
        return $this->forApplications(JobApplication::query()->get(['status', 'created_at']));
    }

    /**
     * @param  Collection<int, JobApplication>  $applications
     * @return array<string, mixed>
     */
    public function forApplications(Collection $applications): array
    {
        $now = BusinessClock::now();

        return [
            'applied' => $applications->count(),
            'outcomes' => $this->outcomes($applications),
            'lines' => $this->lines(),
            'monthly' => $this->periods($applications, $this->months($now), 'month'),
            'yearly' => $this->periods($applications, $this->years($applications, $now), 'year'),
        ];
    }

    public function forInstitution(Institution $institution): array
    {
        $applications = JobApplication::query()
            ->whereHas('studentProfile', fn ($profile) => $profile->forInstitution($institution->id))
            ->get(['status', 'created_at']);

        $outcomes = $this->outcomes($applications);
        $people = $this->people($institution);
        $now = BusinessClock::now();

        return [
            'name' => $institution->name,
            'applied' => $applications->count(),
            'outcomes' => $outcomes,
            'running' => $people['running'],
            'final_semester' => $people['final_semester'],
            'alumni' => $people['alumni'],
            'other' => $people['other'],
            'students' => array_sum($people),
            'lines' => $this->lines(),
            'monthly' => $this->periods($applications, $this->months($now), 'month'),
            'yearly' => $this->periods($applications, $this->years($applications, $now), 'year'),
        ];
    }

    /**
     * @param  Collection<int, JobApplication>  $applications
     * @return list<array{key: string, label: string, value: int, color: string}>
     */
    protected function outcomes(Collection $applications): array
    {
        return collect($this->statusMeta())
            ->map(fn (array $meta, string $key): array => [
                'key' => $key,
                'label' => $meta['label'],
                'value' => $applications->filter(fn (JobApplication $application): bool => $application->status?->value === $key)->count(),
                'color' => $meta['color'],
            ])
            ->values()
            ->all();
    }

    /**
     * @param  Collection<int, JobApplication>  $applications
     * @param  list<CarbonInterface>  $periods
     * @return list<array{label: string, values: array<string, int>}>
     */
    protected function periods(Collection $applications, array $periods, string $grain): array
    {
        $timezone = config('app.business_timezone');

        return collect($periods)->map(function (CarbonInterface $period) use ($applications, $grain, $timezone): array {
            $group = $applications->filter(function (JobApplication $application) use ($period, $grain, $timezone): bool {
                $sent = $application->created_at?->timezone($timezone);
                if ($sent === null) {
                    return false;
                }

                return $grain === 'year'
                    ? (int) $sent->year === (int) $period->year
                    : $sent->format('Y-m') === $period->format('Y-m');
            });

            $values = ['applied' => $group->count()];
            foreach (array_keys($this->statusMeta()) as $status) {
                $values[$status] = $group->filter(fn (JobApplication $application): bool => $application->status?->value === $status)->count();
            }

            return [
                'label' => $period->timezone($timezone)->format($grain === 'year' ? 'Y' : 'M'),
                'full' => $period->timezone($timezone)->format($grain === 'year' ? 'Y' : 'F Y'),
                'values' => $values,
            ];
        })->all();
    }

    /**
     * @return list<CarbonInterface>
     */
    protected function months(CarbonInterface $now): array
    {
        $end = $now->copy()->timezone(config('app.business_timezone'))->startOfMonth();
        $months = [];
        for ($index = 11; $index >= 0; $index--) {
            $months[] = $end->copy()->subMonths($index);
        }

        return $months;
    }

    /**
     * @param  Collection<int, JobApplication>  $applications
     * @return list<CarbonInterface>
     */
    protected function years(Collection $applications, CarbonInterface $now): array
    {
        $timezone = config('app.business_timezone');
        $current = (int) $now->copy()->timezone($timezone)->year;
        $years = collect($applications
            ->map(fn (JobApplication $application): int => (int) ($application->created_at?->timezone($timezone)->year ?? $current))
            ->all())
            ->push($current)
            ->unique()
            ->sort()
            ->values();

        $first = (int) $years->first();
        $last = (int) $years->last();
        if ($first === $last) {
            $first--;
        }

        $periods = [];
        for ($year = $first; $year <= $last; $year++) {
            $periods[] = $now->copy()->timezone($timezone)->setDate($year, 1, 1)->startOfDay();
        }

        return $periods;
    }

    /**
     * @return list<array{key: string, label: string, color: string, always: bool}>
     */
    protected function lines(): array
    {
        $lines = [[
            'key' => 'applied',
            'label' => 'Applied',
            'color' => '#2563eb',
            'always' => true,
        ]];

        foreach ($this->statusMeta() as $key => $meta) {
            $lines[] = [
                'key' => $key,
                'label' => $meta['label'],
                'color' => $meta['color'],
                'always' => in_array($key, ['submitted', 'accepted', 'rejected'], true),
            ];
        }

        return $lines;
    }

    /**
     * @return array<string, array{label: string, color: string}>
     */
    protected function statusMeta(): array
    {
        return [
            ApplicationStatus::Submitted->value => ['label' => 'No result', 'color' => '#d97706'],
            ApplicationStatus::Viewed->value => ['label' => 'Viewed', 'color' => '#0891b2'],
            ApplicationStatus::Shortlisted->value => ['label' => 'Shortlisted', 'color' => '#7c3aed'],
            ApplicationStatus::Offered->value => ['label' => 'Offered', 'color' => '#db2777'],
            ApplicationStatus::Accepted->value => ['label' => 'Hired', 'color' => '#16a34a'],
            ApplicationStatus::Rejected->value => ['label' => 'Rejected', 'color' => '#dc2626'],
            ApplicationStatus::Declined->value => ['label' => 'Declined', 'color' => '#64748b'],
            ApplicationStatus::Withdrawn->value => ['label' => 'Withdrawn', 'color' => '#78716c'],
            ApplicationStatus::Left->value => ['label' => 'Left', 'color' => '#57534e'],
        ];
    }

    /**
     * @return array{running: int, final_semester: int, alumni: int, other: int}
     */
    protected function people(Institution $institution): array
    {
        $counts = ['running' => 0, 'final_semester' => 0, 'alumni' => 0, 'other' => 0];
        $today = BusinessClock::now()->startOfDay();
        $profiles = StudentProfile::query()
            ->forInstitution($institution->id)
            ->with(['user.roles', 'program', 'academicSession', 'institution'])
            ->get();

        foreach ($profiles as $profile) {
            $alumni = $profile->user?->hasRole(Role::Alumni->value) ?? false;
            $resolution = $this->semesters->forProfile($profile, $today);

            if ($alumni || ($resolution['reason'] ?? null) === 'after_program_end') {
                $counts['alumni']++;

                continue;
            }

            if ($resolution['is_last_no_classes'] ?? false) {
                $counts['final_semester']++;

                continue;
            }

            if (($resolution['semester_number'] ?? null) !== null || ($resolution['reason'] ?? null) === 'summer_break') {
                $counts['running']++;

                continue;
            }

            $counts['other']++;
        }

        return $counts;
    }
}
