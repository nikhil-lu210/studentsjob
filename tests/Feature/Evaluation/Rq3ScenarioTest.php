<?php

namespace Tests\Feature\Evaluation;

use App\Actions\Employer\SaveJobListing;
use App\Actions\Student\SaveStudentAvailability;
use App\Enums\Role;
use App\Models\Employer;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\User;
use App\Support\BusinessClock;
use App\Support\Evaluation\Rq3EvaluationReport;
use App\Support\Jobs\JobRecommendationScorer;
use App\Support\Jobs\VacancyApplicantRanker;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\Rq3EvaluationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class Rq3ScenarioTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Expected eligibility and ranking, written before the seeded scenarios are run.
     *
     * recommended: eligible scenario keys in the only acceptable order.
     * excluded: scenario keys that must not be recommended.
     * reasons: expected exclusion text for those keys.
     *
     * @var array<string, array{student: string, recommended: list<string>, excluded: list<string>, reasons: array<string, string>}>
     */
    private const STUDENT_SCENARIOS = [
        'shift-within-availability' => [
            'student' => 'rq3.student01@rq3.studentsjob.test',
            'recommended' => ['rq3-within-high', 'rq3-within-low'],
            'excluded' => ['rq3-extends-beyond', 'rq3-unavailable-day'],
            'reasons' => [
                'rq3-extends-beyond' => 'This job needs you on Tuesday 18:00 to 22:00, and you have not marked yourself available that day.',
                'rq3-unavailable-day' => 'This job needs you on Wednesday 18:00 to 22:00, and you have not marked yourself available that day.',
            ],
        ],
        'shift-extends-beyond-availability' => [
            'student' => 'rq3.student02@rq3.studentsjob.test',
            'recommended' => [],
            'excluded' => ['rq3-extends-beyond'],
            'reasons' => [
                'rq3-extends-beyond' => 'This job runs Tuesday 18:00 to 22:00, which is not fully inside your availability that day.',
            ],
        ],
        'job-on-unavailable-day' => [
            'student' => 'rq3.student03@rq3.studentsjob.test',
            'recommended' => [],
            'excluded' => ['rq3-unavailable-day'],
            'reasons' => [
                'rq3-unavailable-day' => 'This job needs you on Wednesday 18:00 to 22:00, and you have not marked yourself available that day.',
            ],
        ],
        'job-exceeds-weekly-limit' => [
            'student' => 'rq3.student04@rq3.studentsjob.test',
            'recommended' => [],
            'excluded' => ['rq3-hour-limit'],
            'reasons' => [
                'rq3-hour-limit' => 'This job would take you to 12 hours a week: 0 hours of work outside the platform + 0 hours already accepted + 12 hours for this job. Your weekly limit is 10 hours.',
            ],
        ],
        'higher-score-ranks-first' => [
            'student' => 'rq3.student05@rq3.studentsjob.test',
            'recommended' => ['rq3-score-skills', 'rq3-score-preferences'],
            'excluded' => [],
            'reasons' => [],
        ],
        'no-eligible-jobs' => [
            'student' => 'rq3.student06@rq3.studentsjob.test',
            'recommended' => [],
            'excluded' => ['rq3-within-high', 'rq3-hour-limit'],
            'reasons' => [
                'rq3-within-high' => 'Save your work availability before applying. Open Work availability, add the times you can work, then return here.',
                'rq3-hour-limit' => 'Save your work availability before applying. Open Work availability, add the times you can work, then return here.',
            ],
        ],
        'empty-skills' => [
            'student' => 'rq3.student07@rq3.studentsjob.test',
            'recommended' => ['rq3-empty-skills'],
            'excluded' => [],
            'reasons' => [],
        ],
        'tied-scores' => [
            'student' => 'rq3.student08@rq3.studentsjob.test',
            'recommended' => ['rq3-tie-newer', 'rq3-tie-older'],
            'excluded' => [],
            'reasons' => [],
        ],
        'touching-availability' => [
            'student' => 'rq3.student09@rq3.studentsjob.test',
            'recommended' => ['rq3-touching-shift'],
            'excluded' => [],
            'reasons' => [],
        ],
        'missing-required-skill' => [
            'student' => 'rq3.student10@rq3.studentsjob.test',
            'recommended' => [],
            'excluded' => ['rq3-required-skill'],
            'reasons' => [
                'rq3-required-skill' => 'This job requires Food hygiene, which you have not listed. A required skill is a hard constraint.',
            ],
        ],
    ];

    /**
     * @var array{job: string, ranked: list<string>, ineligible: list<string>}
     */
    private const EMPLOYER_SCENARIO = [
        'job' => 'rq3-employer-rank',
        'ranked' => [
            'rq3.student18@rq3.studentsjob.test',
            'rq3.student19@rq3.studentsjob.test',
        ],
        'ineligible' => [
            'rq3.student20@rq3.studentsjob.test',
        ],
    ];

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2026-12-09 12:00:00', BusinessClock::timezone()));
        RoleModel::findOrCreate(Role::Student->value);
        RoleModel::findOrCreate(Role::Employer->value);
        RoleModel::findOrCreate(Role::Institute->value);
    }

    public function test_ordinary_database_seeder_includes_the_rq3_edge_case_set(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertGreaterThanOrEqual(20, User::role(Role::Student->value)->where('email', 'like', 'rq3.student%@rq3.studentsjob.test')->count());
        $this->assertTrue(JobListing::query()->where('scenario_key', 'rq3-extends-beyond')->exists());
        $this->assertTrue(JobListing::query()->where('scenario_key', 'rq3-hour-limit')->exists());
        $this->assertTrue(JobListing::query()->where('scenario_key', 'rq3-required-skill')->exists());
        $this->assertFalse(User::query()->where('email', 'n.kurmi@nup.ac.cy')->exists());
        $this->assertTrue(User::query()->where('email', 'student001@nup.ac.cy')->exists());
    }

    public function test_rq3_seeder_creates_reproducible_synthetic_counts_without_real_personal_data(): void
    {
        $this->seed(Rq3EvaluationSeeder::class);

        $this->assertGreaterThanOrEqual(20, User::role(Role::Student->value)->where('email', 'like', 'rq3.student%@rq3.studentsjob.test')->count());
        $this->assertGreaterThanOrEqual(10, Employer::query()->where('company_name', 'like', 'RQ3 Employer %')->count());
        $this->assertGreaterThanOrEqual(30, JobListing::query()->where('scenario_key', 'like', 'rq3-%')->count());
        $this->assertSame(0, User::query()->where('email', 'like', '%@nup.ac.cy')->where('email', 'like', 'rq3.%')->count());
        $this->assertFalse(User::query()->where('email', 'n.kurmi@nup.ac.cy')->exists());
    }

    public function test_each_student_scenario_matches_the_expected_eligibility_and_order(): void
    {
        $this->seed(Rq3EvaluationSeeder::class);

        $report = new Rq3EvaluationReport;

        foreach (self::STUDENT_SCENARIOS as $name => $expected) {
            $user = User::query()->where('email', $expected['student'])->firstOrFail();
            $result = app(JobRecommendationScorer::class)->forUser($user);
            $recommended = $result['recommended']->map(fn (array $row): string => (string) $row['listing']->scenario_key)->all();
            $excluded = $result['excluded']->map(fn (array $row): string => (string) $row['listing']->scenario_key)->all();
            $excludedReasons = $result['excluded']->mapWithKeys(fn (array $row): array => [
                (string) $row['listing']->scenario_key => (string) $row['reason'],
            ]);

            foreach ($expected['reasons'] as $key => $reason) {
                $this->assertSame($reason, $excludedReasons[$key] ?? null, $name.' excluded '.$key);
            }

            $report->recordStudentScenario($name, $expected['recommended'], $expected['excluded'], $recommended, $excluded);
        }

        $path = $report->publish();

        $this->assertSame(0, $report->constraintViolations(), $report->summary());
        $this->assertSame(0, $report->rankingErrors(), $report->summary());
        $this->assertFileExists($path);
        $this->assertStringContainsString('Constraint violations: 0', (string) file_get_contents($path));
        $this->assertStringContainsString('Ranking errors: 0', (string) file_get_contents($path));
    }

    public function test_overnight_shifts_are_rejected_and_overlapping_availability_is_rejected(): void
    {
        $this->seed(Rq3EvaluationSeeder::class);

        $employer = Employer::query()->where('company_name', 'RQ3 Employer 01')->firstOrFail();
        $student = User::query()->where('email', 'rq3.student01@rq3.studentsjob.test')->firstOrFail();

        try {
            app(SaveJobListing::class)->handle($employer->user, [
                'title' => 'RQ3 overnight role',
                'sector_id' => JobListing::query()->where('scenario_key', 'rq3-within-high')->value('sector_id'),
                'employment_type' => 'part_time',
                'scheduled_hours_per_week' => 8,
                'work_days' => ['mon'],
                'work_starts_at' => '22:00',
                'work_ends_at' => '02:00',
                'location' => 'Paphos',
                'description' => 'Synthetic overnight shift that must be rejected.',
                'pay_min' => 8,
                'pay_max' => 9,
                'pay_period' => 'hourly',
                'positions_to_fill' => 1,
                'ends_on' => now()->addMonth()->toDateString(),
                'is_unpaid' => false,
            ]);
            $this->fail('Expected an overnight shift to be rejected.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString('same day', strtolower(implode(' ', $exception->errors()['work_ends_at'] ?? [])));
        }

        $this->expectException(ValidationException::class);
        app(SaveStudentAvailability::class)->validated([
            ['day' => 'mon', 'starts_at' => '10:00', 'ends_at' => '13:00'],
            ['day' => 'mon', 'starts_at' => '12:00', 'ends_at' => '14:00'],
        ]);

        $this->assertNotNull($student);
    }

    public function test_employer_view_ranks_eligible_applicants_and_separates_ineligible_ones(): void
    {
        $this->seed(Rq3EvaluationSeeder::class);

        $listing = JobListing::query()->where('scenario_key', self::EMPLOYER_SCENARIO['job'])->firstOrFail();
        $applications = JobApplication::query()
            ->with(['studentProfile.user', 'studentProfile.skills', 'studentProfile.preferredSectors', 'studentProfile.preferredEmploymentTypes'])
            ->where('job_listing_id', $listing->id)
            ->orderBy('id')
            ->get();

        $ranked = app(VacancyApplicantRanker::class)->rank($listing, $applications);
        $eligibleEmails = $ranked['eligible']->map(fn (JobApplication $application): string => (string) $application->studentProfile?->user?->email)->all();
        $ineligibleEmails = $ranked['ineligible']->map(fn (JobApplication $application): string => (string) $application->studentProfile?->user?->email)->all();

        $report = new Rq3EvaluationReport;
        $report->recordEmployerScenario(
            self::EMPLOYER_SCENARIO['ranked'],
            self::EMPLOYER_SCENARIO['ineligible'],
            $eligibleEmails,
            $ineligibleEmails,
        );

        $path = $report->publish();

        $this->assertSame(0, $report->constraintViolations(), $report->summary());
        $this->assertSame(0, $report->rankingErrors(), $report->summary());
        $this->assertSame(self::EMPLOYER_SCENARIO['ranked'], $eligibleEmails);
        $this->assertEqualsCanonicalizing(self::EMPLOYER_SCENARIO['ineligible'], $ineligibleEmails);
        $this->assertStringContainsString('Constraint violations: 0', (string) file_get_contents($path));
        $this->assertStringContainsString('Ranking errors: 0', (string) file_get_contents($path));
    }

    public function test_rq3_report_counts_constraint_violations_and_ranking_errors_separately(): void
    {
        $report = new Rq3EvaluationReport;
        $report->recordStudentScenario(
            'example',
            ['eligible-a', 'eligible-b'],
            ['blocked-job'],
            ['blocked-job', 'eligible-b', 'eligible-a'],
            [],
        );

        $path = $report->publish(storage_path('app/rq3-evaluation-report-example.txt'));

        $this->assertSame(1, $report->constraintViolations());
        $this->assertSame(1, $report->rankingErrors());
        $this->assertStringContainsString('Constraint violations: 1', $report->summary());
        $this->assertStringContainsString('Ranking errors: 1', $report->summary());
        $this->assertStringContainsString('Constraint violations: 1', (string) file_get_contents($path));
        $this->assertStringContainsString('Ranking errors: 1', (string) file_get_contents($path));
    }
}
