<?php

namespace Tests\Feature\Student;

use App\Actions\Compliance\AssertOfferAcceptanceAllowed;
use App\Actions\Student\ApplyToJob;
use App\Actions\Student\EvaluateListingCompliance;
use App\Actions\Student\SaveStudentTimetable;
use App\Enums\ComplianceDecisionContext;
use App\Enums\ComplianceOutcome;
use App\Enums\DocumentsStatus;
use App\Enums\EmploymentType;
use App\Enums\Role;
use App\Enums\StudentStatus;
use App\Models\AcademicPeriod;
use App\Models\AcademicSession;
use App\Models\AcademicTerm;
use App\Models\ComplianceDecision;
use App\Models\Institution;
use App\Models\JobListing;
use App\Models\Program;
use App\Models\Sector;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\BusinessClock;
use App\Support\Compliance\ComplianceChecker;
use Carbon\Carbon;
use Database\Seeders\ComplianceRuleSeeder;
use Database\Seeders\SectorSeeder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\Concerns\CreatesComplianceReadyStudent;
use Tests\TestCase;

class ComplianceCheckerTest extends TestCase
{
    use CreatesComplianceReadyStudent;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RoleModel::findOrCreate(Role::Student->value);
        $this->seed(SectorSeeder::class);
        $this->seed(ComplianceRuleSeeder::class);
    }

    public function test_class_overlap_blocks_with_plain_language_reason_and_stores_rule_version_on_apply(): void
    {
        [$user, $listing, $term] = $this->studentWithTuesdayClassAndOverlappingJob();

        app(SaveStudentTimetable::class)->handle($user->studentProfile, [
            'academic_term_id' => $term->id,
            'outside_hours_per_week' => 0,
        ], [
            ['day' => 'tue', 'starts_at' => '10:00', 'ends_at' => '12:00', 'label' => 'Seminar'],
        ]);

        $view = app(EvaluateListingCompliance::class)->handle(
            $user,
            $listing,
            ComplianceDecisionContext::View,
            persist: false,
        );

        $this->assertSame(ComplianceOutcome::Block, $view->outcome);
        $this->assertStringContainsString('Tuesday class 10:00 to 12:00', $view->primaryReason());
        $this->assertSame(0, ComplianceDecision::query()->count());

        $apply = app(EvaluateListingCompliance::class)->handle(
            $user,
            $listing,
            ComplianceDecisionContext::Apply,
            persist: true,
        );

        $decision = ComplianceDecision::query()->first();
        $this->assertNotNull($decision);
        $this->assertSame($apply->ruleSet?->version, $decision->rule_set_version);
        $this->assertSame(ComplianceDecisionContext::Apply, $decision->context);
    }

    public function test_missing_work_times_do_not_block_for_clash_but_note_plainly(): void
    {
        [$user, $listing, $term] = $this->studentWithTuesdayClassAndOverlappingJob([
            'work_days' => null,
            'work_starts_at' => null,
            'work_ends_at' => null,
            'scheduled_hours_per_week' => 8,
        ]);

        app(SaveStudentTimetable::class)->handle($user->studentProfile, [
            'academic_term_id' => $term->id,
            'outside_hours_per_week' => 0,
        ], [
            ['day' => 'mon', 'starts_at' => '09:00', 'ends_at' => '10:00', 'label' => 'Lab'],
        ]);

        $result = app(EvaluateListingCompliance::class)->handle(
            $user,
            $listing,
            ComplianceDecisionContext::View,
            persist: false,
        );

        $this->assertNotSame(ComplianceOutcome::Block, $result->outcome);
        $this->assertTrue(collect($result->notes)->contains(
            fn (string $note): bool => str_contains($note, 'Work times not stated')
        ));
    }

    public function test_missing_timetable_blocks_with_next_step(): void
    {
        [$user, $listing] = $this->approvedStudentAndListing();

        AcademicTerm::factory()->create([
            'institution_id' => $user->studentProfile->institution_id,
            'starts_on' => '2026-09-01',
            'ends_on' => '2027-08-31',
            'is_active' => true,
        ]);

        $result = app(EvaluateListingCompliance::class)->handle(
            $user,
            $listing,
            ComplianceDecisionContext::View,
            persist: false,
        );

        $this->assertSame(ComplianceOutcome::Block, $result->outcome);
        $this->assertStringContainsString('Save your class timetable', $result->primaryReason());
    }

    public function test_class_ending_when_job_starts_does_not_clash(): void
    {
        $checker = app(ComplianceChecker::class);

        $this->assertFalse($checker->timesOverlap('10:00', '12:00', '12:00', '14:00'));
        $this->assertTrue($checker->timesOverlap('10:00', '12:00', '11:00', '13:00'));
    }

    public function test_outside_hours_count_toward_weekly_cap(): void
    {
        [$user, $listing, $term] = $this->studentWithTuesdayClassAndOverlappingJob([
            'work_days' => ['wed'],
            'work_starts_at' => '18:00',
            'work_ends_at' => '22:00',
            'scheduled_hours_per_week' => 12,
        ], StudentStatus::ThirdCountry);

        app(SaveStudentTimetable::class)->handle($user->studentProfile, [
            'academic_term_id' => $term->id,
            'outside_hours_per_week' => 15,
        ], [
            ['day' => 'mon', 'starts_at' => '09:00', 'ends_at' => '10:00', 'label' => 'Lab'],
        ]);

        $result = app(EvaluateListingCompliance::class)->handle(
            $user,
            $listing,
            ComplianceDecisionContext::Apply,
        );

        $this->assertSame(ComplianceOutcome::Block, $result->outcome);
        $this->assertStringContainsString('15 hours of work outside the platform', $result->primaryReason());
        $this->assertStringContainsString('Your weekly limit is 20 hours', $result->primaryReason());
    }

    public function test_apply_enforces_compliance_on_server(): void
    {
        [$user, $listing, $term] = $this->studentWithTuesdayClassAndOverlappingJob();

        app(SaveStudentTimetable::class)->handle($user->studentProfile, [
            'academic_term_id' => $term->id,
            'outside_hours_per_week' => 0,
        ], [
            ['day' => 'tue', 'starts_at' => '10:00', 'ends_at' => '12:00', 'label' => 'Seminar'],
        ]);

        $this->expectException(AuthorizationException::class);
        $this->expectExceptionMessage('Tuesday class 10:00 to 12:00');

        app(ApplyToJob::class)->apply($user, $listing, 'I can cover weekend harbour shifts.');
    }

    public function test_thesis_semester_can_take_a_full_time_hiring_role_without_a_timetable(): void
    {
        [$user, $listing] = $this->approvedStudentAndListing([
            'employment_type' => EmploymentType::FullTime,
            'scheduled_hours_per_week' => 40,
            'work_days' => ['mon', 'tue', 'wed', 'thu', 'fri'],
            'work_starts_at' => '09:00',
            'work_ends_at' => '17:00',
        ], StudentStatus::ThirdCountry);

        $profile = $user->studentProfile;
        $winter = AcademicSession::factory()->winter()->create([
            'institution_id' => $profile->institution_id,
            'name' => 'Winter',
            'sort_order' => 0,
        ]);
        AcademicSession::factory()->spring()->create([
            'institution_id' => $profile->institution_id,
            'name' => 'Spring',
            'sort_order' => 1,
        ]);
        $program = Program::factory()->create([
            'institution_id' => $profile->institution_id,
            'teaching_semester_count' => 3,
        ]);
        $profile->forceFill([
            'program_id' => $program->id,
            'academic_session_id' => $winter->id,
            'start_year' => 2025,
            'max_weekly_hours' => 40,
        ])->save();

        AcademicTerm::factory()->create([
            'institution_id' => $profile->institution_id,
            'starts_on' => '2026-09-01',
            'ends_on' => '2027-08-31',
            'is_active' => true,
        ]);

        $result = app(EvaluateListingCompliance::class)->handle(
            $user->fresh(['studentProfile']),
            $listing,
            ComplianceDecisionContext::View,
            persist: false,
        );

        $this->assertSame(ComplianceOutcome::Pass, $result->outcome);
    }

    public function test_offer_acceptance_hook_enforces_same_check(): void
    {
        [$user, $listing, $term] = $this->studentWithTuesdayClassAndOverlappingJob();

        app(SaveStudentTimetable::class)->handle($user->studentProfile, [
            'academic_term_id' => $term->id,
            'outside_hours_per_week' => 0,
        ], [
            ['day' => 'tue', 'starts_at' => '10:00', 'ends_at' => '12:00', 'label' => 'Seminar'],
        ]);

        $this->expectException(AuthorizationException::class);

        app(AssertOfferAcceptanceAllowed::class)->handle($user, $listing);
    }

    /**
     * @param  array<string, mixed>  $listingOverrides
     * @return array{0: User, 1: JobListing, 2: AcademicTerm}
     */
    protected function studentWithTuesdayClassAndOverlappingJob(
        array $listingOverrides = [],
        StudentStatus $status = StudentStatus::Eu,
    ): array {
        [$user, $listing] = $this->approvedStudentAndListing(array_merge([
            'work_days' => ['tue'],
            'work_starts_at' => '09:00',
            'work_ends_at' => '13:00',
            'scheduled_hours_per_week' => 10,
        ], $listingOverrides), $status);

        $term = AcademicTerm::factory()->create([
            'institution_id' => $user->studentProfile->institution_id,
            'starts_on' => '2026-09-01',
            'ends_on' => '2027-08-31',
            'is_active' => true,
        ]);

        AcademicPeriod::query()->create([
            'academic_term_id' => $term->id,
            'label' => 'Teaching now',
            'kind' => 'teaching',
            'starts_on' => '2026-09-01',
            'ends_on' => '2027-05-31',
        ]);

        return [$user, $listing, $term];
    }

    /**
     * @param  array<string, mixed>  $listingOverrides
     * @return array{0: User, 1: JobListing}
     */
    protected function approvedStudentAndListing(
        array $listingOverrides = [],
        StudentStatus $status = StudentStatus::Eu,
    ): array {
        Carbon::setTestNow(Carbon::parse('2026-12-09 12:00:00', BusinessClock::timezone()));

        $institution = Institution::factory()->create();
        $user = User::factory()->create();
        $user->assignRole(Role::Student->value);

        StudentProfile::factory()->documentsApproved()->for($user)->create([
            'student_status' => $status,
            'institution_id' => $institution->id,
            'is_first_semester' => false,
            'documents_status' => DocumentsStatus::Approved,
        ]);

        $sector = Sector::query()->first() ?? Sector::factory()->create();

        $listing = JobListing::factory()->published()->create(array_merge([
            'sector_id' => $sector->id,
            'employment_type' => EmploymentType::PartTime,
            'is_student_eligible' => true,
            'scheduled_hours_per_week' => 10,
        ], $listingOverrides));

        $this->seedFullWeekAvailability($user->studentProfile);

        return [$user->fresh(['studentProfile']), $listing];
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }
}
