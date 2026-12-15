<?php

namespace Tests\Feature\Employer;

use App\Enums\ApplicationStatus;
use App\Enums\Role;
use App\Livewire\Employer\Applications;
use App\Livewire\Employer\Jobs;
use App\Models\Employer;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class EmployerVacanciesNavTest extends TestCase
{
    use RefreshDatabase;

    public function test_vacancies_and_applications_are_scoped_to_the_employer(): void
    {
        RoleModel::findOrCreate(Role::Student->value);

        $employer = Employer::factory()->approved()->create();
        $other = Employer::factory()->approved()->create();

        $user = User::factory()->create(['name' => 'Gregory Tremblay']);
        $user->assignRole(Role::Student->value);
        $profile = StudentProfile::factory()->completed()->create([
            'user_id' => $user->id,
            'student_id' => 'CAS10004',
            'max_weekly_hours' => 20,
        ]);

        $ours = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'title' => 'Weekend analyst',
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $ours->id,
            'status' => ApplicationStatus::Submitted,
        ]);

        $theirs = JobListing::factory()->published()->create([
            'employer_id' => $other->id,
            'title' => 'Hidden role',
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $theirs->id,
        ]);

        Livewire::actingAs($employer->user)
            ->test(Jobs::class)
            ->assertSee('Vacancies')
            ->assertSee('Weekend analyst')
            ->assertDontSee('Hidden role')
            ->call('openApplicationStats', $ours->id)
            ->assertSee('Applications to this role.')
            ->call('openApplicationList', 'pending')
            ->assertSee('Gregory Tremblay')
            ->assertSee('Programme not set')
            ->assertSee('Semester not set')
            ->assertSee('20 hrs/wk');

        Livewire::actingAs($employer->user)
            ->test(Applications::class)
            ->assertSee('Gregory Tremblay')
            ->assertSee('Weekend analyst')
            ->assertDontSee('Hidden role')
            ->set('filter', 'pending')
            ->assertSee('Weekend analyst')
            ->set('filter', 'offered')
            ->assertDontSee('Weekend analyst');
    }
}
