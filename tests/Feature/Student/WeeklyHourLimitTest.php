<?php

namespace Tests\Feature\Student;

use App\Actions\Student\ApplyToJob;
use App\Actions\Student\EvaluateListingCompliance;
use App\Enums\ComplianceDecisionContext;
use App\Enums\ComplianceOutcome;
use App\Enums\EmploymentType;
use App\Enums\Role;
use App\Enums\StudentStatus;
use App\Livewire\Admin\StudentShow as AdminStudentShow;
use App\Livewire\Institute\StudentShow as InstituteStudentShow;
use App\Livewire\Settings\EditStudentProfile;
use App\Livewire\Student\Jobs;
use App\Models\AcademicSession;
use App\Models\AcademicTerm;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\Program;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Student\StudentWeeklyHours;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\Concerns\CreatesComplianceReadyStudent;
use Tests\TestCase;

class WeeklyHourLimitTest extends TestCase
{
    use CreatesComplianceReadyStudent;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RoleModel::findOrCreate(Role::Student->value);
        RoleModel::findOrCreate(Role::Institute->value);
        RoleModel::findOrCreate(Role::Superadmin->value);
    }

    public function test_new_student_profile_defaults_to_twenty_weekly_hours(): void
    {
        $user = $this->complianceReadyStudent();

        $this->assertSame(StudentWeeklyHours::DEFAULT, $user->studentProfile->max_weekly_hours);
    }

    public function test_student_can_set_and_change_their_weekly_limit(): void
    {
        $user = $this->complianceReadyStudent();

        Livewire::actingAs($user)
            ->test(EditStudentProfile::class)
            ->assertSet('max_weekly_hours', StudentWeeklyHours::DEFAULT)
            ->set('max_weekly_hours', 16)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(16, $user->studentProfile->fresh()->max_weekly_hours);

        Livewire::actingAs($user)
            ->test(EditStudentProfile::class)
            ->set('max_weekly_hours', 24)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(24, $user->studentProfile->fresh()->max_weekly_hours);
    }

    public function test_student_weekly_limit_outside_the_valid_range_is_rejected(): void
    {
        $user = $this->complianceReadyStudent();

        Livewire::actingAs($user)
            ->test(EditStudentProfile::class)
            ->set('max_weekly_hours', 0)
            ->call('save')
            ->assertHasErrors(['max_weekly_hours']);

        Livewire::actingAs($user)
            ->test(EditStudentProfile::class)
            ->set('max_weekly_hours', StudentWeeklyHours::MAX + 1)
            ->call('save')
            ->assertHasErrors(['max_weekly_hours']);

        $this->assertSame(StudentWeeklyHours::DEFAULT, $user->studentProfile->fresh()->max_weekly_hours);
    }

    public function test_job_is_excluded_when_commitments_plus_the_job_exceed_the_student_limit(): void
    {
        $user = $this->complianceReadyStudent(['max_weekly_hours' => 20]);
        $user->studentProfile->timetables()->update(['outside_hours_per_week' => 6]);

        $acceptedListing = $this->complianceReadyListing([
            'title' => 'Already accepted cafe shift',
            'scheduled_hours_per_week' => 8,
        ]);
        JobApplication::factory()->accepted(8)->create([
            'student_profile_id' => $user->studentProfile->id,
            'job_listing_id' => $acceptedListing->id,
        ]);

        $listing = $this->complianceReadyListing([
            'title' => 'Evening kitchen shift',
            'scheduled_hours_per_week' => 10,
        ]);

        $result = $this->evaluate($user, $listing);

        $this->assertSame(ComplianceOutcome::Block, $result->outcome);
        $reason = $result->primaryReason();
        $this->assertStringContainsString('24', $reason);
        $this->assertStringContainsString('6', $reason);
        $this->assertStringContainsString('8', $reason);
        $this->assertStringContainsString('10', $reason);
        $this->assertStringContainsString('20', $reason);

        $this->expectException(AuthorizationException::class);
        app(ApplyToJob::class)->apply($user->fresh(['studentProfile']), $listing, 'I can cover these hours.');
    }

    public function test_job_within_the_student_limit_stays_eligible(): void
    {
        $user = $this->complianceReadyStudent(['max_weekly_hours' => 20]);
        $listing = $this->complianceReadyListing(['scheduled_hours_per_week' => 10]);

        $result = $this->evaluate($user, $listing);

        $this->assertSame(ComplianceOutcome::Pass, $result->outcome);
        $this->assertTrue($result->allowsApply());
    }

    public function test_student_limit_decides_eligibility_when_the_rule_set_suggests_another_number(): void
    {
        $user = $this->complianceReadyStudent([
            'student_status' => StudentStatus::ThirdCountry,
            'max_weekly_hours' => 30,
        ]);
        $listing = $this->complianceReadyListing([
            'employment_type' => EmploymentType::PartTime,
            'scheduled_hours_per_week' => 24,
            'work_days' => ['sat'],
            'work_starts_at' => '10:00',
            'work_ends_at' => '18:00',
        ]);

        $result = $this->evaluate($user, $listing);

        $this->assertSame(ComplianceOutcome::Pass, $result->outcome);
        $this->assertTrue(
            collect($result->notes)->contains(fn (string $note): bool => str_contains($note, '20') && str_contains(strtolower($note), 'rule'))
        );

        Livewire::actingAs($user)
            ->test(Jobs::class)
            ->assertSee($listing->title);
    }

    public function test_job_page_shows_the_hour_arithmetic_when_the_student_limit_excludes_it(): void
    {
        $user = $this->complianceReadyStudent(['max_weekly_hours' => 12]);
        $user->studentProfile->timetables()->update(['outside_hours_per_week' => 6]);
        $listing = $this->complianceReadyListing(['scheduled_hours_per_week' => 10]);
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        $this->actingAs($user)
            ->get(route('student.jobs.show', ['hash' => $hash]))
            ->assertOk()
            ->assertSee('10 hours for this job', false)
            ->assertSee('Your weekly limit is 12 hours', false);
    }

    public function test_career_office_cannot_save_a_weekly_limit_outside_the_student_range(): void
    {
        [$officer, $profile] = $this->instituteOfficerAndStudent();

        Livewire::actingAs($officer)
            ->test(InstituteStudentShow::class, ['profile' => $profile->id])
            ->call('startEditing')
            ->set('max_weekly_hours', 0)
            ->call('saveStudent')
            ->assertHasErrors(['max_weekly_hours']);

        Livewire::actingAs($officer)
            ->test(InstituteStudentShow::class, ['profile' => $profile->id])
            ->call('startEditing')
            ->set('max_weekly_hours', StudentWeeklyHours::MAX + 1)
            ->call('saveStudent')
            ->assertHasErrors(['max_weekly_hours']);

        $this->assertSame(20, $profile->fresh()->max_weekly_hours);
    }

    public function test_super_admin_cannot_save_a_weekly_limit_outside_the_student_range(): void
    {
        $admin = User::factory()->create(['email_verified_at' => now()]);
        $admin->assignRole(Role::Superadmin->value);
        [, $profile] = $this->instituteOfficerAndStudent();

        Livewire::actingAs($admin)
            ->test(AdminStudentShow::class, ['profile' => $profile])
            ->call('openEdit')
            ->set('editIntake', 'winter')
            ->set('editSecondaryPhone', '+357 99 000002')
            ->set('editEmergencyName', 'Alex')
            ->set('editEmergencyPhone', '+357 99 000003')
            ->set('editPassport', 'P1234567')
            ->set('editResidence', 'R1234567')
            ->set('editHours', '0')
            ->call('saveStudent')
            ->assertHasErrors(['editHours']);

        Livewire::actingAs($admin)
            ->test(AdminStudentShow::class, ['profile' => $profile])
            ->call('openEdit')
            ->set('editIntake', 'winter')
            ->set('editSecondaryPhone', '+357 99 000002')
            ->set('editEmergencyName', 'Alex')
            ->set('editEmergencyPhone', '+357 99 000003')
            ->set('editPassport', 'P1234567')
            ->set('editResidence', 'R1234567')
            ->set('editHours', (string) (StudentWeeklyHours::MAX + 1))
            ->call('saveStudent')
            ->assertHasErrors(['editHours']);

        $this->assertSame(20, $profile->fresh()->max_weekly_hours);
    }

    protected function evaluate(User $user, JobListing $listing): mixed
    {
        return app(EvaluateListingCompliance::class)->handle(
            $user->fresh(['studentProfile']),
            $listing,
            ComplianceDecisionContext::View,
            persist: false,
        );
    }

    /**
     * @return array{0: User, 1: StudentProfile}
     */
    protected function instituteOfficerAndStudent(): array
    {
        $institution = Institution::factory()->create([
            'is_active' => true,
            'domain' => 'nup.ac.cy',
        ]);
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        $student = User::factory()->create([
            'institution_id' => $institution->id,
            'email' => 'hours.student@nup.ac.cy',
            'email_verified_at' => now(),
        ]);
        $student->assignRole(Role::Student->value);

        $program = Program::factory()->create(['institution_id' => $institution->id]);
        $session = AcademicSession::factory()->winter()->create(['institution_id' => $institution->id]);
        AcademicTerm::factory()->create([
            'institution_id' => $institution->id,
            'starts_on' => '2026-09-01',
            'ends_on' => '2027-08-31',
            'is_active' => true,
        ]);

        $profile = StudentProfile::factory()->completed()->create([
            'user_id' => $student->id,
            'institution_id' => $institution->id,
            'program_id' => $program->id,
            'degree_type_id' => $program->degree_type_id,
            'academic_session_id' => $session->id,
            'start_year' => 2025,
            'student_status' => StudentStatus::Eu,
            'student_id' => '1251000001',
            'house_address' => '1 Synthetic Street, Example Campus, Paphos',
            'phone' => '+357 99 000001',
            'preferred_contact_method' => 'email',
            'max_weekly_hours' => 20,
        ]);

        return [$officer, $profile];
    }
}
