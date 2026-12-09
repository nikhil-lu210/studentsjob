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
use App\Models\AcademicTerm;
use App\Models\ComplianceDecision;
use App\Models\Institution;
use App\Models\JobListing;
use App\Models\Sector;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\BusinessClock;
use Carbon\Carbon;
use Database\Seeders\ComplianceRuleSeeder;
use Database\Seeders\SectorSeeder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class ComplianceCheckerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RoleModel::findOrCreate(Role::Student->value);
        $this->seed(SectorSeeder::class);
        $this->seed(ComplianceRuleSeeder::class);
    }

    public function test_class_overlap_blocks_with_plain_language_reason_and_stores_rule_version(): void
    {
        [$user, $listing, $term] = $this->studentWithTuesdayClassAndOverlappingJob();

        app(SaveStudentTimetable::class)->handle($user->studentProfile, [
            'academic_term_id' => $term->id,
            'outside_hours_per_week' => 0,
            'is_first_semester' => false,
        ], [
            ['day' => 'tue', 'starts_at' => '10:00', 'ends_at' => '12:00', 'label' => 'Seminar'],
        ]);

        $result = app(EvaluateListingCompliance::class)->handle(
            $user,
            $listing,
            ComplianceDecisionContext::View,
        );

        $this->assertSame(ComplianceOutcome::Block, $result->outcome);
        $this->assertStringContainsString('Tuesday class 10:00 to 12:00', $result->primaryReason());
        $this->assertNotNull($result->ruleSet);

        $decision = ComplianceDecision::query()->first();
        $this->assertNotNull($decision);
        $this->assertSame($result->ruleSet->version, $decision->rule_set_version);
        $this->assertSame(ComplianceDecisionContext::View, $decision->context);
    }

    public function test_missing_work_times_do_not_block_but_note_plainly(): void
    {
        [$user, $listing] = $this->approvedStudentAndListing([
            'work_days' => null,
            'work_starts_at' => null,
            'work_ends_at' => null,
            'scheduled_hours_per_week' => 8,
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

    public function test_outside_hours_count_toward_weekly_cap(): void
    {
        [$user, $listing, $term] = $this->studentWithTuesdayClassAndOverlappingJob([
            'work_days' => ['wed'],
            'work_starts_at' => '18:00',
            'work_ends_at' => '22:00',
            'scheduled_hours_per_week' => 12,
        ]);

        app(SaveStudentTimetable::class)->handle($user->studentProfile, [
            'academic_term_id' => $term->id,
            'outside_hours_per_week' => 15,
            'is_first_semester' => false,
        ], []);

        $result = app(EvaluateListingCompliance::class)->handle(
            $user,
            $listing,
            ComplianceDecisionContext::Apply,
        );

        $this->assertSame(ComplianceOutcome::Block, $result->outcome);
        $this->assertStringContainsString('15 hours you declared outside', $result->primaryReason());
    }

    public function test_apply_enforces_compliance_on_server(): void
    {
        config(['student_applications.live' => true]);

        [$user, $listing, $term] = $this->studentWithTuesdayClassAndOverlappingJob();

        app(SaveStudentTimetable::class)->handle($user->studentProfile, [
            'academic_term_id' => $term->id,
            'outside_hours_per_week' => 0,
            'is_first_semester' => false,
        ], [
            ['day' => 'tue', 'starts_at' => '10:00', 'ends_at' => '12:00', 'label' => 'Seminar'],
        ]);

        $this->expectException(AuthorizationException::class);
        $this->expectExceptionMessage('Tuesday class 10:00 to 12:00');

        app(ApplyToJob::class)->apply($user, $listing);
    }

    public function test_offer_acceptance_hook_enforces_same_check(): void
    {
        [$user, $listing, $term] = $this->studentWithTuesdayClassAndOverlappingJob();

        app(SaveStudentTimetable::class)->handle($user->studentProfile, [
            'academic_term_id' => $term->id,
            'outside_hours_per_week' => 0,
            'is_first_semester' => false,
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
    protected function studentWithTuesdayClassAndOverlappingJob(array $listingOverrides = []): array
    {
        [$user, $listing] = $this->approvedStudentAndListing(array_merge([
            'work_days' => ['tue'],
            'work_starts_at' => '09:00',
            'work_ends_at' => '13:00',
            'scheduled_hours_per_week' => 10,
        ], $listingOverrides));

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
    protected function approvedStudentAndListing(array $listingOverrides = []): array
    {
        $institution = Institution::factory()->create();
        $user = User::factory()->create();
        $user->assignRole(Role::Student->value);

        StudentProfile::factory()->documentsApproved()->for($user)->create([
            'student_status' => StudentStatus::Eu,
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

        Carbon::setTestNow(Carbon::parse('2026-12-09 12:00:00', BusinessClock::timezone()));

        return [$user->fresh(['studentProfile']), $listing];
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }
}
