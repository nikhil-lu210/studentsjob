<?php

namespace Tests\Feature\Student;

use App\Actions\Employer\MakeOffer;
use App\Actions\Employer\SaveJobListing;
use App\Actions\Institute\ConfirmInternshipMatch;
use App\Actions\Student\AcceptOffer;
use App\Actions\Student\ApplyToJob;
use App\Actions\Student\WithdrawApplication;
use App\Enums\ApplicationStatus;
use App\Enums\EmploymentType;
use App\Enums\Role;
use App\Models\AcademicPeriod;
use App\Models\AcademicTerm;
use App\Models\ComplianceDecision;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\Sector;
use App\Models\StudentProfile;
use App\Models\StudentTimetable;
use App\Models\User;
use App\Support\Applications\ActivePlatformHours;
use App\Support\BusinessClock;
use App\Support\Jobs\JobIdEncoder;
use Carbon\Carbon;
use Database\Seeders\ComplianceRuleSeeder;
use Database\Seeders\SectorSeeder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\Concerns\CreatesComplianceReadyStudent;
use Tests\TestCase;

class HiringPipelineTest extends TestCase
{
    use CreatesComplianceReadyStudent;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RoleModel::findOrCreate(Role::Student->value);
        RoleModel::findOrCreate(Role::Employer->value);
        RoleModel::findOrCreate(Role::Institute->value);
        $this->seed(SectorSeeder::class);
        $this->seed(ComplianceRuleSeeder::class);
        Carbon::setTestNow(Carbon::parse('2026-12-09 12:00:00', BusinessClock::timezone()));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_student_can_apply_once_and_duplicate_is_blocked(): void
    {
        [$user, $listing] = $this->readyStudentAndListing();

        $application = app(ApplyToJob::class)->apply($user, $listing, 'I can cover weekend harbour shifts.');
        $this->assertSame(ApplicationStatus::Submitted, $application->status);
        $this->assertSame(1, ComplianceDecision::query()->where('context', 'apply')->count());

        try {
            app(ApplyToJob::class)->apply($user, $listing, 'Second attempt should fail safely.');
            $this->fail('Duplicate apply should fail.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('application', $exception->errors());
        }

        $this->assertSame(1, JobApplication::query()->count());
    }

    public function test_withdraw_allowed_before_offer_only(): void
    {
        [$user, $listing] = $this->readyStudentAndListing();
        $application = app(ApplyToJob::class)->apply($user, $listing, 'Happy to start next week on evenings.');

        app(WithdrawApplication::class)->handle($user, $application);
        $this->assertSame(ApplicationStatus::Withdrawn, $application->refresh()->status);

        [$user2, $listing2] = $this->readyStudentAndListing();
        $offered = app(ApplyToJob::class)->apply($user2, $listing2, 'Happy to start next week on evenings.');
        app(MakeOffer::class)->handle($listing2->employer->user, $offered, 10, now()->addWeek()->toDateString());

        $this->expectException(ValidationException::class);
        app(WithdrawApplication::class)->handle($user2, $offered->refresh());
    }

    public function test_two_active_accepted_jobs_under_cap_and_third_offer_blocked(): void
    {
        $student = $this->complianceReadyStudent();
        $sector = Sector::query()->orderBy('id')->first();

        $employerA = Employer::factory()->approved()->create();
        $employerB = Employer::factory()->approved()->create();
        $employerC = Employer::factory()->approved()->create();
        $this->partner($student, $employerA);
        $this->partner($student, $employerB);
        $this->partner($student, $employerC);

        $listingA = JobListing::factory()->published()->create([
            'employer_id' => $employerA->id,
            'sector_id' => $sector->id,
            'scheduled_hours_per_week' => 8,
            'work_days' => ['mon'],
            'work_starts_at' => '18:00',
            'work_ends_at' => '22:00',
            'employment_type' => EmploymentType::PartTime,
        ]);
        $listingB = JobListing::factory()->published()->create([
            'employer_id' => $employerB->id,
            'sector_id' => $sector->id,
            'scheduled_hours_per_week' => 8,
            'work_days' => ['tue'],
            'work_starts_at' => '18:00',
            'work_ends_at' => '22:00',
            'employment_type' => EmploymentType::PartTime,
        ]);
        $listingC = JobListing::factory()->published()->create([
            'employer_id' => $employerC->id,
            'sector_id' => $sector->id,
            'scheduled_hours_per_week' => 8,
            'work_days' => ['wed'],
            'work_starts_at' => '18:00',
            'work_ends_at' => '22:00',
            'employment_type' => EmploymentType::PartTime,
        ]);

        $appA = $this->applyOfferAccept($student, $listingA, $employerA->user, 8);
        $appB = $this->applyOfferAccept($student, $listingB, $employerB->user, 8);

        $this->assertSame(16, app(ActivePlatformHours::class)->forProfile($student->studentProfile));
        $this->assertSame(ApplicationStatus::Accepted, $appA->refresh()->status);
        $this->assertSame(ApplicationStatus::Accepted, $appB->refresh()->status);

        // Apply itself uses active platform hours — a third 8h listing exceeds the 20h teaching cap.
        $this->expectException(AuthorizationException::class);
        app(ApplyToJob::class)->apply($student, $listingC, 'Third role evenings after classes end.');
    }

    public function test_two_simultaneous_over_cap_offers_only_one_may_succeed(): void
    {
        $student = $this->complianceReadyStudent();
        $sector = Sector::query()->orderBy('id')->first();
        $employerA = Employer::factory()->approved()->create();
        $employerB = Employer::factory()->approved()->create();
        $this->partner($student, $employerA);
        $this->partner($student, $employerB);

        $listingA = JobListing::factory()->published()->create([
            'employer_id' => $employerA->id,
            'sector_id' => $sector->id,
            'scheduled_hours_per_week' => 15,
            'work_days' => ['mon', 'tue', 'wed', 'thu'],
            'work_starts_at' => '18:00',
            'work_ends_at' => '22:00',
            'employment_type' => EmploymentType::PartTime,
        ]);
        $listingB = JobListing::factory()->published()->create([
            'employer_id' => $employerB->id,
            'sector_id' => $sector->id,
            'scheduled_hours_per_week' => 15,
            'work_days' => ['fri', 'sat', 'sun'],
            'work_starts_at' => '18:00',
            'work_ends_at' => '22:00',
            'employment_type' => EmploymentType::PartTime,
        ]);

        $appA = app(ApplyToJob::class)->apply($student, $listingA, 'Available for weekday evenings this term.');
        $appB = app(ApplyToJob::class)->apply($student, $listingB, 'Available for weekend evenings this term.');

        app(MakeOffer::class)->handle($employerA->user, $appA, 15, now()->addWeek()->toDateString());

        $this->expectException(ValidationException::class);
        app(MakeOffer::class)->handle($employerB->user, $appB, 15, now()->addWeek()->toDateString());
    }

    public function test_internship_hours_count_only_after_career_office_confirm(): void
    {
        $student = $this->complianceReadyStudent();
        $sector = Sector::query()->orderBy('id')->first();
        $employer = Employer::factory()->approved()->create();
        $this->partner($student, $employer);
        $listing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'sector_id' => $sector->id,
            'scheduled_hours_per_week' => 10,
            'work_days' => ['thu'],
            'work_starts_at' => '18:00',
            'work_ends_at' => '22:00',
            'employment_type' => EmploymentType::Internship,
            'is_unpaid' => true,
            'pay_min' => null,
            'pay_max' => null,
            'pay_period' => null,
        ]);

        $application = $this->applyOfferAccept($student, $listing, $employer->user, 10);
        $this->assertTrue($application->refresh()->internship_awaiting_confirmation);
        $this->assertSame(0, app(ActivePlatformHours::class)->forProfile($student->studentProfile));

        $officer = User::factory()->create();
        $officer->assignRole(Role::Institute->value);
        app(ConfirmInternshipMatch::class)->handle($officer, $application);

        $this->assertFalse($application->refresh()->internship_awaiting_confirmation);
        $this->assertSame(10, app(ActivePlatformHours::class)->forProfile($student->studentProfile));
    }

    public function test_listing_schedule_locked_after_application(): void
    {
        [$user, $listing] = $this->readyStudentAndListing();
        $employerUser = $listing->employer->user;
        app(ApplyToJob::class)->apply($user, $listing, 'Ready for evening cafe service shifts.');

        $this->expectException(ValidationException::class);
        app(SaveJobListing::class)->handle($employerUser, [
            'title' => $listing->title,
            'sector_id' => $listing->sector_id,
            'employment_type' => $listing->employment_type->value,
            'is_unpaid' => false,
            'pay_min' => $listing->pay_min,
            'pay_period' => $listing->pay_period?->value,
            'scheduled_hours_per_week' => 12,
            'work_days' => $listing->work_days,
            'work_starts_at' => $listing->work_starts_at,
            'work_ends_at' => $listing->work_ends_at,
            'location' => $listing->location,
            'ends_on' => now()->addMonth()->toDateString(),
            'description' => $listing->description,
        ], $listing);
    }

    public function test_page_view_does_not_store_compliance_decision(): void
    {
        [$user, $listing] = $this->readyStudentAndListing();
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        $this->actingAs($user)
            ->get(route('student.jobs.show', ['hash' => $hash]))
            ->assertOk();

        $this->assertSame(0, ComplianceDecision::query()->count());
    }

    /**
     * @return array{0: User, 1: JobListing}
     */
    protected function readyStudentAndListing(): array
    {
        $user = $this->complianceReadyStudent();
        $sector = Sector::query()->orderBy('id')->first();
        $employer = Employer::factory()->approved()->create();
        $this->partner($user, $employer);
        $listing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'company_name' => $employer->company_name,
            'sector_id' => $sector->id,
            'scheduled_hours_per_week' => 10,
            'work_days' => ['fri'],
            'work_starts_at' => '18:00',
            'work_ends_at' => '22:00',
            'employment_type' => EmploymentType::PartTime,
        ]);

        return [$user, $listing];
    }

    protected function complianceReadyStudent(): User
    {
        $institution = Institution::factory()->create();
        $user = User::factory()->create();
        $user->assignRole(Role::Student->value);

        StudentProfile::factory()->documentsApproved()->for($user)->create([
            'institution_id' => $institution->id,
            'is_first_semester' => false,
        ]);

        $term = AcademicTerm::factory()->create([
            'institution_id' => $institution->id,
            'starts_on' => '2026-09-01',
            'ends_on' => '2027-08-31',
            'is_active' => true,
        ]);

        AcademicPeriod::query()->create([
            'academic_term_id' => $term->id,
            'label' => 'Teaching',
            'kind' => 'teaching',
            'starts_on' => '2026-09-01',
            'ends_on' => '2027-05-31',
        ]);

        StudentTimetable::query()->create([
            'student_profile_id' => $user->studentProfile->id,
            'academic_term_id' => $term->id,
            'outside_hours_per_week' => 0,
        ]);

        $this->seedFullWeekAvailability($user->studentProfile);

        return $user->fresh(['studentProfile']);
    }

    protected function partner(User $student, Employer $employer): void
    {
        EmployerInstitution::factory()->accepted()->create([
            'employer_id' => $employer->id,
            'institution_id' => $student->studentProfile->institution_id,
        ]);
    }

    protected function applyOfferAccept(User $student, JobListing $listing, User $employerUser, int $hours): JobApplication
    {
        $application = app(ApplyToJob::class)->apply($student, $listing, 'I am available for the offered evening pattern.');
        app(MakeOffer::class)->handle($employerUser, $application, $hours, now()->addWeek()->toDateString());

        return app(AcceptOffer::class)->handle($student, $application->refresh());
    }
}
