<?php

namespace Tests\Feature\Employer;

use App\Enums\ApplicationStatus;
use App\Enums\Role;
use App\Livewire\Employer\Candidates;
use App\Livewire\Employer\CandidateShow;
use App\Livewire\Employer\InstituteShow;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\Program;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class CandidateRosterTest extends TestCase
{
    use RefreshDatabase;

    public function test_candidates_show_institute_programme_hours_hire_state_and_company_stats(): void
    {
        RoleModel::findOrCreate(Role::Student->value);

        $institution = Institution::factory()->create(['name' => 'Casa College']);
        $program = Program::factory()->create(['name' => 'Business Administration', 'institution_id' => $institution->id]);
        $employer = Employer::factory()->approved()->create();
        $other = Employer::factory()->approved()->create();

        $user = User::factory()->create(['name' => 'Gregory Tremblay']);
        $user->assignRole(Role::Student->value);
        $profile = StudentProfile::factory()->completed()->create([
            'user_id' => $user->id,
            'institution_id' => $institution->id,
            'program_id' => $program->id,
            'student_id' => 'CAS10004',
            'max_weekly_hours' => 20,
        ]);

        $ours = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'company_name' => $employer->company_name,
            'title' => 'Weekend analyst',
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $ours->id,
            'status' => ApplicationStatus::Submitted,
            'created_at' => now()->subDays(2)->setTime(9, 15),
        ]);

        $elsewhere = JobListing::factory()->published()->create([
            'employer_id' => $other->id,
            'company_name' => $other->company_name,
            'title' => 'Other company role',
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $elsewhere->id,
        ]);

        $hiredUser = User::factory()->create(['name' => 'Marianne Corwin']);
        $hiredUser->assignRole(Role::Student->value);
        $hired = StudentProfile::factory()->completed()->create([
            'user_id' => $hiredUser->id,
            'institution_id' => $institution->id,
            'max_weekly_hours' => 20,
        ]);
        $placement = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'company_name' => $employer->company_name,
            'title' => 'Front desk',
            'ends_on' => null,
        ]);
        JobApplication::factory()->accepted()->create([
            'student_profile_id' => $hired->id,
            'job_listing_id' => $placement->id,
            'offer_starts_on' => now()->subDay()->toDateString(),
        ]);

        Livewire::actingAs($employer->user)
            ->test(Candidates::class)
            ->assertSee('Gregory Tremblay')
            ->assertSee('Casa College')
            ->assertSee('Business Administration')
            ->assertSee('Semester not set')
            ->assertSee('20 hrs/wk')
            ->assertSee('Not hired')
            ->assertSee('Hired')
            ->assertDontSee('Other company role')
            ->call('openApplicationStats', $profile->id)
            ->assertSee('Applications this student sent to your company.')
            ->assertDontSee('Other company role')
            ->call('openApplicationList', 'pending')
            ->assertSee('Weekend analyst')
            ->assertSee($ours->applications()->first()->created_at->timezone(config('app.business_timezone'))->format('j M Y, H:i'))
            ->call('openApplicationList', 'offered')
            ->assertSee('No job posts in this group.');

        $neverApplied = User::factory()->create(['name' => 'Hidden Casa Student']);
        $neverApplied->assignRole(Role::Student->value);
        StudentProfile::factory()->completed()->create([
            'user_id' => $neverApplied->id,
            'institution_id' => $institution->id,
        ]);

        Livewire::actingAs($employer->user)
            ->test(InstituteShow::class, ['institution' => $institution])
            ->assertSee('Casa College')
            ->assertSee('Student list stays closed')
            ->assertDontSee('Gregory Tremblay')
            ->assertViewHas('applicants', 2);

        EmployerInstitution::factory()->accepted()->create([
            'employer_id' => $employer->id,
            'institution_id' => $institution->id,
        ]);

        Livewire::actingAs($employer->user)
            ->test(InstituteShow::class, ['institution' => $institution])
            ->assertSee('Gregory Tremblay')
            ->assertSee('Marianne Corwin')
            ->assertSee('Business Administration')
            ->assertDontSee('Hidden Casa Student')
            ->assertDontSee('Other company role')
            ->call('openStudentApplications', $profile->id)
            ->assertSee('Applications this student sent to your company.')
            ->call('openApplicationList', 'applied')
            ->assertSee('Weekend analyst')
            ->assertDontSee('Front desk')
            ->call('openCampusApplications')
            ->assertSee('Applications from this institution to your jobs.')
            ->call('openApplicationList', 'accepted')
            ->assertSee('Front desk')
            ->assertSee('Marianne Corwin')
            ->assertDontSee('Weekend analyst');

        $unrelated = Institution::factory()->create(['name' => 'Hidden College']);

        Livewire::actingAs($employer->user)
            ->test(InstituteShow::class, ['institution' => $unrelated])
            ->assertStatus(404);

        Livewire::actingAs($employer->user)
            ->test(Candidates::class)
            ->call('openApplicationStats', $hired->id + 9999)
            ->assertStatus(404);
    }

    public function test_candidate_page_hides_contact_until_the_student_is_hired(): void
    {
        RoleModel::findOrCreate(Role::Student->value);

        $employer = Employer::factory()->approved()->create();
        $institution = Institution::factory()->create(['name' => 'Casa College']);

        $applicantUser = User::factory()->create([
            'name' => 'Gregory Tremblay',
            'email' => 'gregory.hide@example.test',
        ]);
        $applicantUser->assignRole(Role::Student->value);
        $applicant = StudentProfile::factory()->completed()->create([
            'user_id' => $applicantUser->id,
            'institution_id' => $institution->id,
            'student_id' => 'CAS10004',
            'max_weekly_hours' => 20,
            'phone' => '555-HIDE-ME',
            'house_address' => 'Secret Lane 9',
            'passport_no' => 'SECRET-PASSPORT',
        ]);
        $job = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'title' => 'Weekend analyst',
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $applicant->id,
            'job_listing_id' => $job->id,
        ]);

        $hiredUser = User::factory()->create([
            'name' => 'Marianne Corwin',
            'email' => 'marianne.show@example.test',
        ]);
        $hiredUser->assignRole(Role::Student->value);
        $hired = StudentProfile::factory()->completed()->create([
            'user_id' => $hiredUser->id,
            'institution_id' => $institution->id,
            'phone' => '555-SHOW-ME',
            'house_address' => 'Hired Street 2',
            'passport_no' => 'HIRED-PASSPORT',
        ]);
        $placement = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'title' => 'Front desk',
            'ends_on' => null,
        ]);
        JobApplication::factory()->accepted()->create([
            'student_profile_id' => $hired->id,
            'job_listing_id' => $placement->id,
            'offer_starts_on' => now()->subDay()->toDateString(),
        ]);

        $stranger = StudentProfile::factory()->completed()->create([
            'phone' => '555-STRANGER',
        ]);

        Livewire::actingAs($employer->user)
            ->test(CandidateShow::class, ['profile' => $applicant])
            ->assertSee('Gregory Tremblay')
            ->assertSee('Casa College')
            ->assertSee('Weekend analyst')
            ->assertSee('Email, phone, and address stay hidden until you hire this student.')
            ->assertDontSee('555-HIDE-ME')
            ->assertDontSee('Secret Lane 9')
            ->assertDontSee('gregory.hide@example.test')
            ->assertDontSee('SECRET-PASSPORT');

        Livewire::actingAs($employer->user)
            ->test(CandidateShow::class, ['profile' => $hired])
            ->assertSee('555-SHOW-ME')
            ->assertSee('Hired Street 2')
            ->assertSee('marianne.show@example.test')
            ->assertDontSee('HIRED-PASSPORT');

        Livewire::actingAs($employer->user)
            ->test(CandidateShow::class, ['profile' => $stranger])
            ->assertStatus(404);
    }
}
