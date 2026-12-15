<?php

namespace Tests\Feature\Employer;

use App\Enums\ApplicationStatus;
use App\Enums\Role;
use App\Livewire\Employer\Candidates;
use App\Livewire\Employer\InstituteShow;
use App\Models\Employer;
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

        Livewire::actingAs($employer->user)
            ->test(InstituteShow::class, ['institution' => $institution])
            ->assertSee('Casa College')
            ->assertViewHas('applicants', 2);

        $unrelated = Institution::factory()->create(['name' => 'Hidden College']);

        Livewire::actingAs($employer->user)
            ->test(InstituteShow::class, ['institution' => $unrelated])
            ->assertStatus(404);

        Livewire::actingAs($employer->user)
            ->test(Candidates::class)
            ->call('openApplicationStats', $hired->id + 9999)
            ->assertStatus(404);
    }
}
