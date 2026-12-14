<?php

namespace Tests\Feature\Access;

use App\Enums\Role;
use App\Livewire\Employer\Candidates;
use App\Livewire\Institute\StudentShow;
use App\Models\Employer;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class StudentVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_institute_cannot_open_another_institutes_student(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);
        RoleModel::findOrCreate(Role::Student->value);

        $home = Institution::factory()->create(['domain' => 'nup.ac.cy']);
        $other = Institution::factory()->create(['domain' => 'harbour.test']);

        $officer = User::factory()->create(['institution_id' => $home->id]);
        $officer->assignRole(Role::Institute->value);

        $student = User::factory()->create(['institution_id' => $other->id]);
        $student->assignRole(Role::Student->value);
        $profile = StudentProfile::factory()->completed()->create([
            'user_id' => $student->id,
            'institution_id' => $other->id,
            'student_id' => 'HAR10001',
        ]);

        $this->actingAs($officer);
        $this->assertFalse($officer->can('viewStudentDocument', [$profile, 'passport']));

        Livewire::test(StudentShow::class, ['profile' => $profile->id])
            ->assertStatus(404);
    }

    public function test_an_employer_only_sees_students_who_applied_to_their_jobs(): void
    {
        RoleModel::findOrCreate(Role::Student->value);

        $employer = Employer::factory()->approved()->create();
        $otherEmployer = Employer::factory()->approved()->create();

        $applicantUser = User::factory()->create(['name' => 'Applied Student']);
        $applicantUser->assignRole(Role::Student->value);
        $applicant = StudentProfile::factory()->completed()->create([
            'user_id' => $applicantUser->id,
            'student_id' => 'APP10001',
        ]);

        $strangerUser = User::factory()->create(['name' => 'Unrelated Student']);
        $strangerUser->assignRole(Role::Student->value);
        $stranger = StudentProfile::factory()->completed()->create([
            'user_id' => $strangerUser->id,
            'student_id' => 'STR10001',
        ]);

        $job = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'company_name' => $employer->company_name,
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $applicant->id,
            'job_listing_id' => $job->id,
        ]);

        $otherJob = JobListing::factory()->published()->create([
            'employer_id' => $otherEmployer->id,
            'company_name' => $otherEmployer->company_name,
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $stranger->id,
            'job_listing_id' => $otherJob->id,
        ]);

        $this->assertTrue($employer->user->can('viewStudentDocument', [$applicant, 'passport']));
        $this->assertFalse($employer->user->can('viewStudentDocument', [$stranger, 'passport']));

        Livewire::actingAs($employer->user)
            ->test(Candidates::class)
            ->assertSee('Applied Student')
            ->assertDontSee('Unrelated Student');
    }
}
