<?php

namespace Tests\Feature\Student;

use App\Actions\Employer\SaveJobListing;
use App\Actions\Student\ApplyToJob;
use App\Actions\Student\EvaluateListingCompliance;
use App\Actions\Student\SaveStudentAvailability;
use App\Enums\ComplianceDecisionContext;
use App\Enums\ComplianceOutcome;
use App\Enums\EmploymentType;
use App\Enums\PayPeriod;
use App\Enums\Role;
use App\Models\Employer;
use App\Models\JobListing;
use App\Models\Sector;
use App\Models\User;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\Concerns\CreatesComplianceReadyStudent;
use Tests\TestCase;

class AvailabilityEligibilityTest extends TestCase
{
    use CreatesComplianceReadyStudent;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RoleModel::findOrCreate(Role::Student->value);
        RoleModel::findOrCreate(Role::Employer->value);
    }

    public function test_shift_entirely_within_availability_is_eligible(): void
    {
        [$user, $listing] = $this->readyStudentAndEveningListing();
        $this->saveAvailability($user, [
            ['day' => 'mon', 'starts_at' => '17:00', 'ends_at' => '23:00'],
            ['day' => 'wed', 'starts_at' => '17:00', 'ends_at' => '23:00'],
        ]);

        $result = $this->evaluate($user, $listing);

        $this->assertSame(ComplianceOutcome::Pass, $result->outcome);
        $this->assertTrue($result->allowsApply());
    }

    public function test_shift_that_extends_beyond_availability_is_excluded(): void
    {
        [$user, $listing] = $this->readyStudentAndEveningListing();
        $this->saveAvailability($user, [
            ['day' => 'mon', 'starts_at' => '18:00', 'ends_at' => '21:00'],
            ['day' => 'wed', 'starts_at' => '18:00', 'ends_at' => '21:00'],
        ]);

        $result = $this->evaluate($user, $listing);

        $this->assertSame(ComplianceOutcome::Block, $result->outcome);
        $this->assertStringContainsString('Monday', $result->primaryReason());
        $this->assertStringContainsString('18:00', $result->primaryReason());
        $this->assertStringContainsString('22:00', $result->primaryReason());
    }

    public function test_job_on_a_day_without_availability_is_excluded(): void
    {
        [$user, $listing] = $this->readyStudentAndEveningListing();
        $this->saveAvailability($user, [
            ['day' => 'mon', 'starts_at' => '17:00', 'ends_at' => '23:00'],
        ]);

        $result = $this->evaluate($user, $listing);

        $this->assertSame(ComplianceOutcome::Block, $result->outcome);
        $this->assertStringContainsString('Wednesday', $result->primaryReason());
    }

    public function test_student_with_no_availability_cannot_apply_and_is_told_why(): void
    {
        [$user, $listing] = $this->readyStudentAndEveningListing();
        $user->studentProfile->availabilityPeriods()->delete();

        $result = $this->evaluate($user, $listing);

        $this->assertSame(ComplianceOutcome::Block, $result->outcome);
        $this->assertStringContainsString('work availability', strtolower($result->primaryReason()));

        $this->expectException(AuthorizationException::class);
        $this->expectExceptionMessage('work availability');

        app(ApplyToJob::class)->apply($user, $listing, 'I can cover these evening shifts.');
    }

    public function test_availability_periods_that_touch_count_as_continuous(): void
    {
        [$user, $listing] = $this->readyStudentAndEveningListing();
        $this->saveAvailability($user, [
            ['day' => 'mon', 'starts_at' => '18:00', 'ends_at' => '20:00'],
            ['day' => 'mon', 'starts_at' => '20:00', 'ends_at' => '22:00'],
            ['day' => 'wed', 'starts_at' => '18:00', 'ends_at' => '20:00'],
            ['day' => 'wed', 'starts_at' => '20:00', 'ends_at' => '22:00'],
        ]);

        $result = $this->evaluate($user, $listing);

        $this->assertSame(ComplianceOutcome::Pass, $result->outcome);
    }

    public function test_a_gap_between_availability_periods_does_not_cover_the_shift(): void
    {
        [$user, $listing] = $this->readyStudentAndEveningListing();
        $this->saveAvailability($user, [
            ['day' => 'mon', 'starts_at' => '18:00', 'ends_at' => '19:00'],
            ['day' => 'mon', 'starts_at' => '20:00', 'ends_at' => '22:00'],
            ['day' => 'wed', 'starts_at' => '18:00', 'ends_at' => '22:00'],
        ]);

        $result = $this->evaluate($user, $listing);

        $this->assertSame(ComplianceOutcome::Block, $result->outcome);
        $this->assertStringContainsString('Monday', $result->primaryReason());
    }

    public function test_job_page_shows_the_availability_reason(): void
    {
        [$user, $listing] = $this->readyStudentAndEveningListing();
        $user->studentProfile->availabilityPeriods()->delete();
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        $this->actingAs($user)
            ->get(route('student.jobs.show', ['hash' => $hash]))
            ->assertOk()
            ->assertSee('work availability', false);
    }

    public function test_overnight_shift_cannot_be_posted_and_the_reason_is_explicit(): void
    {
        $employer = Employer::factory()->approved()->create();
        $sector = Sector::factory()->create();

        try {
            app(SaveJobListing::class)->handle($employer->user, [
                'title' => 'Harbour night waiter',
                'sector_id' => $sector->id,
                'employment_type' => EmploymentType::PartTime->value,
                'is_unpaid' => false,
                'pay_min' => '8.50',
                'pay_period' => PayPeriod::Hourly->value,
                'scheduled_hours_per_week' => 12,
                'work_days' => ['fri'],
                'work_starts_at' => '22:00',
                'work_ends_at' => '02:00',
                'location' => 'Paphos harbour',
                'ends_on' => now()->addMonth()->toDateString(),
                'description' => 'Serve guests during a late harbour shift that runs past midnight.',
            ]);
            $this->fail('Expected overnight shifts to be rejected.');
        } catch (ValidationException $exception) {
            $message = $exception->errors()['work_ends_at'][0] ?? '';
            $this->assertStringContainsString('same day', strtolower($message));
            $this->assertStringContainsString('overnight', strtolower($message));
        }
    }

    /**
     * @return array{0: User, 1: JobListing}
     */
    protected function readyStudentAndEveningListing(): array
    {
        $user = $this->complianceReadyStudent();
        $listing = $this->complianceReadyListing();

        return [$user, $listing];
    }

    /**
     * @param  list<array{day: string, starts_at: string, ends_at: string}>  $periods
     */
    protected function saveAvailability(User $user, array $periods): void
    {
        app(SaveStudentAvailability::class)->handle($user->studentProfile, $periods);
    }

    protected function evaluate(User $user, mixed $listing): mixed
    {
        return app(EvaluateListingCompliance::class)->handle(
            $user->fresh(['studentProfile']),
            $listing,
            ComplianceDecisionContext::View,
            persist: false,
        );
    }
}
