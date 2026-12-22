<?php

namespace Tests\Feature\Access;

use App\Enums\Role;
use App\Models\Employer;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class RoleAccessBoundaryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([Role::Student, Role::Alumni, Role::Employer, Role::Institute, Role::Superadmin] as $role) {
            RoleModel::findOrCreate($role->value);
        }
    }

    public function test_guests_must_log_in_before_portal_pages(): void
    {
        foreach (['/student', '/employer', '/institute', '/admin', '/settings/student-profile'] as $path) {
            $this->get($path)->assertRedirect(route('login'));
        }
    }

    public function test_students_cannot_use_employer_or_staff_areas(): void
    {
        $student = $this->completedStudent();

        foreach (['/employer', '/employer/jobs', '/employer/candidates', '/institute', '/institute/students', '/admin', '/admin/students'] as $path) {
            $this->actingAs($student)->get($path)->assertForbidden();
        }
    }

    public function test_employers_cannot_use_student_or_staff_areas(): void
    {
        $employer = Employer::factory()->approved()->create();

        foreach (['/student', '/student/jobs', '/institute', '/institute/students', '/admin', '/settings/student-profile'] as $path) {
            $this->actingAs($employer->user)->get($path)->assertForbidden();
        }
    }

    public function test_career_office_cannot_view_another_campus_student_on_the_staff_panel(): void
    {
        $campusA = Institution::factory()->create();
        $campusB = Institution::factory()->create();
        $officer = $this->officer($campusA);
        $ownStudent = $this->completedStudent(name: 'Own Campus Student', institution: $campusA);
        $otherStudent = $this->completedStudent(name: 'Other Campus Student', institution: $campusB);

        $this->actingAs($officer)
            ->get('/staff/student-profiles')
            ->assertOk()
            ->assertSee('Own Campus Student')
            ->assertDontSee('Other Campus Student');

        $this->actingAs($officer)
            ->get('/staff/student-profiles/'.$ownStudent->studentProfile->id)
            ->assertOk()
            ->assertSee('Own Campus Student');

        $this->actingAs($officer)
            ->get('/staff/student-profiles/'.$otherStudent->studentProfile->id)
            ->assertNotFound();
    }

    public function test_career_office_cannot_use_student_employer_or_admin_areas(): void
    {
        $officer = $this->officer(Institution::factory()->create());

        foreach (['/student', '/employer', '/employer/jobs', '/admin', '/admin/students'] as $path) {
            $this->actingAs($officer)->get($path)->assertForbidden();
        }
    }

    public function test_employer_cannot_view_or_edit_another_employers_vacancy(): void
    {
        $owner = Employer::factory()->approved()->create();
        $intruder = Employer::factory()->approved()->create();
        $listing = JobListing::factory()->published()->create([
            'employer_id' => $owner->id,
            'company_name' => $owner->company_name,
            'title' => 'Private harbour role',
        ]);
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        $this->actingAs($intruder->user)
            ->get(route('employer.jobs.show', $hash))
            ->assertForbidden()
            ->assertDontSee('Private harbour role');

        $this->actingAs($intruder->user)
            ->get(route('employer.jobs.applicants', $hash))
            ->assertForbidden();

        $this->actingAs($intruder->user)
            ->get(route('employer.jobs.edit', $hash))
            ->assertForbidden();
    }

    public function test_employer_cannot_open_a_student_who_did_not_apply_to_their_jobs(): void
    {
        $employer = Employer::factory()->approved()->create();
        $student = $this->completedStudent(['passport_no' => 'SECRET-PASSPORT-99']);

        $this->actingAs($employer->user)
            ->get(route('employer.candidates.show', $student->studentProfile))
            ->assertNotFound()
            ->assertDontSee('SECRET-PASSPORT-99');
    }

    public function test_employer_applicant_view_hides_passport_details(): void
    {
        $employer = Employer::factory()->approved()->create();
        $student = $this->completedStudent([
            'passport_no' => 'SECRET-PASSPORT-99',
            'house_address' => 'Hidden House 12',
        ]);
        $listing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'company_name' => $employer->company_name,
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $student->studentProfile->id,
            'job_listing_id' => $listing->id,
        ]);

        $this->actingAs($employer->user)
            ->get(route('employer.candidates.show', $student->studentProfile))
            ->assertOk()
            ->assertSee($student->name)
            ->assertDontSee('SECRET-PASSPORT-99')
            ->assertDontSee('Hidden House 12');
    }

    public function test_career_office_only_sees_its_own_campus(): void
    {
        $home = Institution::factory()->create(['name' => 'Home Campus']);
        $other = Institution::factory()->create(['name' => 'Other Campus']);
        $officer = $this->officer($home);

        $homeStudent = $this->completedStudent(['institution_id' => $home->id], $home, 'Home Student');
        $otherStudent = $this->completedStudent(['institution_id' => $other->id], $other, 'Other Campus Student');

        $this->actingAs($officer)
            ->get(route('institute.students'))
            ->assertOk()
            ->assertSee('Home Student')
            ->assertDontSee('Other Campus Student');

        $this->actingAs($officer)
            ->get(route('institute.students.show', $otherStudent->studentProfile))
            ->assertNotFound()
            ->assertDontSee('Other Campus Student');

        $this->actingAs($officer)
            ->get(route('institute.students.show', $homeStudent->studentProfile))
            ->assertOk()
            ->assertSee('Home Student');
    }

    public function test_career_office_cannot_open_another_campus_vacancy(): void
    {
        $home = Institution::factory()->create();
        $other = Institution::factory()->create();
        $officer = $this->officer($home);
        $listing = JobListing::factory()->published()->create([
            'employer_id' => null,
            'posted_by_institution_id' => $other->id,
            'title' => 'Other campus desk role',
            'company_name' => 'Other Campus Office',
        ]);
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        $this->actingAs($officer)
            ->get(route('institute.vacancies.show', $hash))
            ->assertNotFound()
            ->assertDontSee('Other campus desk role');
    }

    /**
     * @param  array<string, mixed>  $profileOverrides
     */
    protected function completedStudent(array $profileOverrides = [], ?Institution $institution = null, ?string $name = null): User
    {
        $institution ??= Institution::factory()->create();
        $user = User::factory()->create(array_filter([
            'institution_id' => $institution->id,
            'name' => $name,
        ]));
        $user->assignRole(Role::Student->value);
        StudentProfile::factory()->documentsApproved()->create(array_merge([
            'user_id' => $user->id,
            'institution_id' => $institution->id,
        ], $profileOverrides));

        return $user->fresh(['studentProfile']);
    }

    protected function officer(Institution $institution): User
    {
        $officer = User::factory()->create(['institution_id' => $institution->id]);
        $officer->assignRole(Role::Institute->value);

        return $officer;
    }
}
