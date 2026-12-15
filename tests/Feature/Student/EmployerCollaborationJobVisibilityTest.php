<?php

namespace Tests\Feature\Student;

use App\Actions\Student\ApplyToJob;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Livewire\Employer\Institutes;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class EmployerCollaborationJobVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_only_see_and_apply_to_partner_employers(): void
    {
        RoleModel::findOrCreate(Role::Student->value);
        RoleModel::findOrCreate(Role::Employer->value);

        $partnerCampus = Institution::factory()->create(['name' => 'Partner Campus']);
        $otherCampus = Institution::factory()->create(['name' => 'Other Campus']);
        $employer = Employer::factory()->approved()->create();

        EmployerInstitution::factory()->accepted()->create([
            'employer_id' => $employer->id,
            'institution_id' => $partnerCampus->id,
        ]);
        EmployerInstitution::factory()->create([
            'employer_id' => $employer->id,
            'institution_id' => $otherCampus->id,
            'status' => EmployerInstitutionStatus::Pending,
        ]);

        $listing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'posted_by_institution_id' => null,
            'title' => 'Partner only cafe shift',
        ]);
        $office = JobListing::factory()->published()->create([
            'employer_id' => null,
            'posted_by_institution_id' => $otherCampus->id,
            'title' => 'Other campus office role',
        ]);

        $partner = $this->student($partnerCampus);
        $outsider = $this->student($otherCampus);

        $partnerVisible = JobListing::query()->openToStudents()->visibleToStudentInstitution($partner->campusId())->pluck('id');
        $outsiderVisible = JobListing::query()->openToStudents()->visibleToStudentInstitution($outsider->campusId())->pluck('id');

        $this->assertTrue($partnerVisible->contains($listing->id));
        $this->assertFalse($partnerVisible->contains($office->id));
        $this->assertFalse($outsiderVisible->contains($listing->id));
        $this->assertTrue($outsiderVisible->contains($office->id));

        $this->actingAs($partner)->get(route('student.jobs'))->assertSee('Partner only cafe shift');
        $this->actingAs($outsider)->get(route('student.jobs'))->assertDontSee('Partner only cafe shift');

        try {
            app(ApplyToJob::class)->apply($outsider, $listing, 'I would like this shift.');
            $this->fail('A student from a campus without a partnership should not apply.');
        } catch (AuthorizationException $exception) {
            $this->assertSame('This employer is not a partner of your institution.', $exception->getMessage());
        }

        $this->assertSame(0, JobApplication::query()->count());
    }

    public function test_employer_opens_applicant_stats_for_one_institution(): void
    {
        RoleModel::findOrCreate(Role::Employer->value);
        RoleModel::findOrCreate(Role::Student->value);

        $employerUser = User::factory()->create();
        $employerUser->assignRole(Role::Employer->value);
        $employer = Employer::factory()->approved()->create(['user_id' => $employerUser->id]);

        $campus = Institution::factory()->create(['name' => 'Casa College']);
        $other = Institution::factory()->create(['name' => 'University of Cyprus']);
        $listing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'title' => 'Barista',
        ]);

        $casaStudent = $this->student($campus);
        $ucyStudent = $this->student($other);

        JobApplication::factory()->create([
            'student_profile_id' => $casaStudent->studentProfile->id,
            'job_listing_id' => $listing->id,
        ]);
        $second = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'title' => 'Cafe attendant',
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $casaStudent->studentProfile->id,
            'job_listing_id' => $second->id,
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $ucyStudent->studentProfile->id,
            'job_listing_id' => $listing->id,
        ]);

        Livewire::actingAs($employerUser)
            ->test(Institutes::class)
            ->assertViewHas('institutions', function ($page) use ($campus) {
                $row = collect($page->items())->firstWhere('id', $campus->id);

                return $row !== null && (int) $row->applicant_count === 2;
            })
            ->call('openApplicationStats', $campus->id)
            ->assertSee('Casa College')
            ->assertSee('Applications from this institution to your jobs.')
            ->call('openApplicationList', 'applied')
            ->assertSee($casaStudent->name)
            ->assertDontSee($ucyStudent->name);
    }

    protected function student(Institution $institution): User
    {
        $user = User::factory()->create([
            'name' => 'Student '.$institution->name,
            'institution_id' => $institution->id,
        ]);
        $user->assignRole(Role::Student->value);
        StudentProfile::factory()->documentsApproved()->for($user)->create([
            'institution_id' => $institution->id,
        ]);

        return $user->fresh(['studentProfile']);
    }
}
