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
     *
     * @var array<string, array{student: string, recommended: list<string>, excluded: list<string>}>
     */
    private const STUDENT_SCENARIOS = [
        'shift-within-availability' => [
            'student' => 'rq3.student01@rq3.studentsjob.test',
            'recommended' => ['rq3-within-high', 'rq3-within-low'],
            'excluded' => ['rq3-extends-beyond', 'rq3-unavailable-day'],
        ],
        'shift-extends-beyond-availability' => [
            'student' => 'rq3.student02@rq3.studentsjob.test',
            'recommended' => [],
            'excluded' => ['rq3-extends-beyond'],
        ],
        'job-on-unavailable-day' => [
            'student' => 'rq3.student03@rq3.studentsjob.test',
            'recommended' => [],
            'excluded' => ['rq3-unavailable-day'],
        ],
        'job-exceeds-weekly-limit' => [
            'student' => 'rq3.student04@rq3.studentsjob.test',
            'recommended' => [],
            'excluded' => ['rq3-hour-limit'],
        ],
        'higher-score-ranks-first' => [
            'student' => 'rq3.student05@rq3.studentsjob.test',
            'recommended' => ['rq3-score-skills', 'rq3-score-preferences'],
            'excluded' => [],
        ],
        'no-eligible-jobs' => [
            'student' => 'rq3.student06@rq3.studentsjob.test',
            'recommended' => [],
            'excluded' => ['rq3-within-high', 'rq3-hour-limit'],
        ],
        'empty-skills' => [
            'student' => 'rq3.student07@rq3.studentsjob.test',
            'recommended' => ['rq3-empty-skills'],
            'excluded' => [],
        ],
        'tied-scores' => [
            'student' => 'rq3.student08@rq3.studentsjob.test',
            'recommended' => ['rq3-tie-newer', 'rq3-tie-older'],
            'excluded' => [],
        ],
        'touching-availability' => [
            'student' => 'rq3.student09@rq3.studentsjob.test',
            'recommended' => ['rq3-touching-shift'],
            'excluded' => [],
        ],
        'missing-required-skill' => [
            'student' => 'rq3.student10@rq3.studentsjob.test',
            'recommended' => [],
            'excluded' => ['rq3-required-skill'],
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

            $report->recordStudentScenario($name, $expected['recommended'], $expected['excluded'], $recommended, $excluded);
        }

        $this->assertSame(0, $report->constraintViolations(), $report->summary());
        $this->assertSame(0, $report->rankingErrors(), $report->summary());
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

        $this->assertSame(0, $report->constraintViolations(), $report->summary());
        $this->assertSame(0, $report->rankingErrors(), $report->summary());
        $this->assertSame(self::EMPLOYER_SCENARIO['ranked'], $eligibleEmails);
        $this->assertEqualsCanonicalizing(self::EMPLOYER_SCENARIO['ineligible'], $ineligibleEmails);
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

        $this->assertSame(1, $report->constraintViolations());
        $this->assertSame(1, $report->rankingErrors());
        $this->assertStringContainsString('Constraint violations: 1', $report->summary());
        $this->assertStringContainsString('Ranking errors: 1', $report->summary());
    }
}
