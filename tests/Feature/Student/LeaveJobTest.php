<?php

namespace Tests\Feature\Student;

use App\Actions\Student\ApplyToJob;
use App\Actions\Student\LeaveJob;
use App\Enums\ApplicationStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Livewire\Admin\StudentShow;
use App\Livewire\Student\Applications;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Applications\ActivePlatformHours;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\Concerns\CreatesComplianceReadyStudent;
use Tests\TestCase;

class LeaveJobTest extends TestCase
{
    use CreatesComplianceReadyStudent;
    use RefreshDatabase;

    public function test_student_can_leave_an_accepted_job_and_the_hours_stop_counting(): void
    {
        RoleModel::findOrCreate(Role::Student->value);
        RoleModel::findOrCreate(Role::Employer->value);
        RoleModel::findOrCreate(Role::Institute->value);

        $institution = Institution::factory()->create();
        $student = User::factory()->create(['institution_id' => $institution->id]);
        $student->assignRole(Role::Student->value);
        $profile = StudentProfile::factory()->documentsApproved()->for($student)->create([
            'institution_id' => $institution->id,
        ]);
        $this->seedFullWeekAvailability($profile);
        User::factory()->create(['institution_id' => $institution->id])->assignRole(Role::Institute->value);

        $employer = Employer::factory()->approved()->create(['company_name' => 'Harbour Cafe']);
        EmployerInstitution::factory()->create([
            'employer_id' => $employer->id,
            'institution_id' => $institution->id,
            'status' => EmployerInstitutionStatus::Accepted,
        ]);
        $listing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'title' => 'Evening barista',
            'company_name' => 'Harbour Cafe',
            'positions_to_fill' => 1,
            'scheduled_hours_per_week' => 10,
        ]);
        $application = JobApplication::factory()->accepted(10)->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $listing->id,
        ]);

        $this->assertSame(10, app(ActivePlatformHours::class)->forProfile($profile));
        $this->assertFalse($listing->fresh()->isOpenToStudents());

        Livewire::actingAs($student)
            ->test(Applications::class)
            ->assertSee('Leave this job')
            ->call('startLeaving', $application->id)
            ->set('leaveReason', 'I found a role that fits my classes.')
            ->call('leave', $application->id)
            ->assertHasNoErrors();

        $this->assertSame(ApplicationStatus::Left, $application->fresh()->status);
        $this->assertSame(0, app(ActivePlatformHours::class)->forProfile($profile->fresh()));
        $this->assertTrue($listing->fresh()->isOpenToStudents());

        $this->expectException(ValidationException::class);
        app(ApplyToJob::class)->apply($student->fresh(), $listing->fresh(), 'I would like to come back.');
    }

    public function test_student_profile_shows_the_current_job_and_employer_as_links(): void
    {
        RoleModel::findOrCreate(Role::Superadmin->value);
        RoleModel::findOrCreate(Role::Student->value);

        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);

        $institution = Institution::factory()->create();
        $student = User::factory()->create(['institution_id' => $institution->id]);
        $student->assignRole(Role::Student->value);
        $profile = StudentProfile::factory()->documentsApproved()->for($student)->create([
            'institution_id' => $institution->id,
        ]);

        $employer = Employer::factory()->approved()->create(['company_name' => 'Harbour Cafe']);
        $listing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'title' => 'Evening barista',
            'company_name' => 'Harbour Cafe',
        ]);
        JobApplication::factory()->accepted(10)->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $listing->id,
        ]);

        Livewire::actingAs($admin)
            ->test(StudentShow::class, ['profile' => $profile])
            ->assertSee('Currently working')
            ->assertSee('Evening barista')
            ->assertSee('Harbour Cafe')
            ->assertSee(route('admin.employers.show', $employer), false);
    }

    public function test_leaving_requires_an_accepted_job_and_a_reason(): void
    {
        RoleModel::findOrCreate(Role::Student->value);

        $student = User::factory()->create();
        $student->assignRole(Role::Student->value);
        $profile = StudentProfile::factory()->documentsApproved()->for($student)->create();
        $application = JobApplication::factory()->accepted(8)->create([
            'student_profile_id' => $profile->id,
        ]);

        try {
            app(LeaveJob::class)->handle($student, $application, 'no');
            $this->fail('A short reason should be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('leaveReason', $exception->errors());
        }

        $this->assertSame(ApplicationStatus::Accepted, $application->fresh()->status);
    }
}
