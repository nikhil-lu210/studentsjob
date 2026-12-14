<?php

namespace Tests\Feature\Student;

use App\Enums\ApplicationStatus;
use App\Enums\Role;
use App\Livewire\Student\Applications;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class ApplicationPipelineTest extends TestCase
{
    use RefreshDatabase;

    public function test_submitted_application_shows_the_current_step_and_what_comes_next(): void
    {
        RoleModel::findOrCreate(Role::Student->value);

        $user = User::factory()->create();
        $user->assignRole(Role::Student->value);
        $profile = StudentProfile::factory()->documentsApproved()->for($user)->create();
        $listing = JobListing::factory()->published()->create(['title' => 'Harbour steward']);

        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $listing->id,
            'status' => ApplicationStatus::Submitted,
            'note' => null,
        ]);

        Livewire::actingAs($user)
            ->test(Applications::class)
            ->assertSee('Harbour steward')
            ->assertSee('Sent to the employer')
            ->assertSee('The employer opens your application');
    }

    public function test_viewed_application_marks_the_employer_open_and_names_the_time(): void
    {
        $application = JobApplication::factory()->create([
            'status' => ApplicationStatus::Viewed,
            'viewed_at' => '2026-12-14 09:40:00',
        ]);

        $pipeline = $application->pipeline();

        $this->assertSame('done', $pipeline['steps'][0]['state']);
        $this->assertSame('current', $pipeline['steps'][1]['state']);
        $this->assertSame('upcoming', $pipeline['steps'][2]['state']);
        $this->assertSame('The employer opened your application', $pipeline['now']);
        $this->assertNotNull($pipeline['viewed_on']);
    }

    public function test_an_offer_can_be_accepted_or_declined_on_the_application(): void
    {
        RoleModel::findOrCreate(Role::Student->value);

        $user = User::factory()->create();
        $user->assignRole(Role::Student->value);
        $profile = StudentProfile::factory()->documentsApproved()->for($user)->create();
        $listing = JobListing::factory()->published()->create([
            'title' => 'Evening host',
            'positions_to_fill' => 1,
        ]);
        $application = JobApplication::factory()->offered()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $listing->id,
        ]);

        Livewire::actingAs($user)
            ->test(Applications::class)
            ->assertSee('Accept offer')
            ->assertSee('Decline offer')
            ->call('decline', $application->id)
            ->assertHasNoErrors();

        $this->assertSame(ApplicationStatus::Declined, $application->refresh()->status);
        $this->assertSame(0, $listing->fresh()->hiredCount());
    }
}
