<?php

namespace Tests\Feature\Institute;

use App\Enums\ApplicationStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Livewire\Institute\Vacancies;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class InstituteVacancyApplicationStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_vacancy_column_compares_institution_applications_with_the_total(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);

        $institution = Institution::factory()->create(['is_active' => true]);
        $other = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        $employer = Employer::factory()->approved()->create();
        EmployerInstitution::factory()->create([
            'employer_id' => $employer->id,
            'institution_id' => $institution->id,
            'status' => EmployerInstitutionStatus::Accepted,
        ]);

        $listing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'title' => 'Harbour cafe attendant',
            'ends_on' => null,
        ]);

        $student = User::factory()->create(['name' => 'Lenora Mraz', 'institution_id' => $institution->id]);
        $profile = StudentProfile::factory()->documentsApproved()->create([
            'user_id' => $student->id,
            'institution_id' => $institution->id,
        ]);
        $outsider = User::factory()->create(['name' => 'Foreign Student', 'institution_id' => $other->id]);
        $foreignProfile = StudentProfile::factory()->documentsApproved()->create([
            'user_id' => $outsider->id,
            'institution_id' => $other->id,
        ]);

        $earlierAt = now()->subDays(2);
        $laterAt = now()->subHour();

        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $listing->id,
            'status' => ApplicationStatus::Submitted,
            'created_at' => $earlierAt,
            'updated_at' => $earlierAt,
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $foreignProfile->id,
            'job_listing_id' => $listing->id,
            'status' => ApplicationStatus::Submitted,
            'created_at' => $laterAt,
            'updated_at' => $laterAt,
        ]);

        $hiddenEmployer = Employer::factory()->approved()->create();
        $hidden = JobListing::factory()->published()->create([
            'employer_id' => $hiddenEmployer->id,
            'title' => 'Hidden vacancy',
        ]);

        $zone = config('app.business_timezone');

        Livewire::actingAs($officer)
            ->test(Vacancies::class)
            ->assertSee('1/2')
            ->assertSee('Application stats for Harbour cafe attendant')
            ->call('openApplicationStats', $listing->id)
            ->assertSet('statsOpen', true)
            ->assertSee('1 from your students, 2 applications in total.')
            ->assertSee('Pending')
            ->assertDontSee('Foreign Student')
            ->call('openApplicationList', 'pending')
            ->assertSet('listOpen', true)
            ->assertSee('Lenora Mraz')
            ->assertSee($earlierAt->timezone($zone)->format('j M Y, H:i'))
            ->assertDontSee('Foreign Student')
            ->call('openApplicationStats', $hidden->id)
            ->assertNotFound();
    }

    public function test_accepted_student_appears_as_working_on_that_vacancy(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);

        $institution = Institution::factory()->create(['is_active' => true, 'name' => 'Neapolis University Pafos']);
        $other = Institution::factory()->create(['is_active' => true, 'name' => 'University of Cyprus']);
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        $employer = Employer::factory()->approved()->create();
        EmployerInstitution::factory()->create([
            'employer_id' => $employer->id,
            'institution_id' => $institution->id,
            'status' => EmployerInstitutionStatus::Accepted,
        ]);

        $listing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'title' => 'Cafe attendant',
            'ends_on' => null,
        ]);
        $student = User::factory()->create(['name' => 'Lenora Mraz', 'institution_id' => $institution->id]);
        $profile = StudentProfile::factory()->documentsApproved()->create([
            'user_id' => $student->id,
            'institution_id' => $institution->id,
        ]);
        $joined = now()->subWeek();

        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $listing->id,
            'status' => ApplicationStatus::Accepted,
            'offered_hours_per_week' => 8,
            'offer_starts_on' => $joined->toDateString(),
        ]);
        $outsider = User::factory()->create(['name' => 'Foreign Student', 'institution_id' => $other->id]);
        $foreignProfile = StudentProfile::factory()->documentsApproved()->create([
            'user_id' => $outsider->id,
            'institution_id' => $other->id,
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $foreignProfile->id,
            'job_listing_id' => $listing->id,
            'status' => ApplicationStatus::Accepted,
            'offered_hours_per_week' => 10,
            'offer_starts_on' => $joined->toDateString(),
        ]);

        $creator = User::factory()->create(['name' => 'Hiring, Blue Jetty Cafe']);
        $listing->forceFill(['created_by' => $creator->id])->save();

        Livewire::actingAs($officer)
            ->test(Vacancies::class)
            ->assertSee('Hiring, Blue Jetty Cafe')
            ->assertDontSee('Created by')
            ->assertSee('1/2')
            ->call('openApplicationStats', $listing->id)
            ->assertSee('Working now')
            ->assertSee('Lenora Mraz')
            ->assertSee('Student from University of Cyprus')
            ->assertSee('Joined '.$joined->format('j M Y'))
            ->assertDontSee('Foreign Student')
            ->call('openApplicationList', 'accepted')
            ->assertSee('Student from University of Cyprus')
            ->assertDontSee('Foreign Student');
    }
}
