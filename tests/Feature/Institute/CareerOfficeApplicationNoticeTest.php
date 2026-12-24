<?php

namespace Tests\Feature\Institute;

use App\Actions\Institute\NotifyCareerOfficeOfApplication;
use App\Enums\Role;
use App\Livewire\Institute\Applications;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Models\User;
use App\Notifications\CareerOfficeApplicationReceived;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class CareerOfficeApplicationNoticeTest extends TestCase
{
    use RefreshDatabase;

    public function test_applying_to_an_office_job_notifies_the_career_office(): void
    {
        Notification::fake();
        RoleModel::findOrCreate(Role::Institute->value);

        $institution = Institution::factory()->create();
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        $student = User::factory()->create(['institution_id' => $institution->id]);
        $profile = StudentProfile::factory()->documentsApproved()->for($student)->create([
            'institution_id' => $institution->id,
            'student_id' => 'SYN10001',
        ]);
        $listing = JobListing::factory()->published()->create([
            'posted_by_institution_id' => $institution->id,
            'title' => 'Kitchen helper (Career Office)',
        ]);
        $application = JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $listing->id,
        ]);

        app(NotifyCareerOfficeOfApplication::class)->handle($application);

        Notification::assertSentTo($officer, CareerOfficeApplicationReceived::class);
    }

    public function test_office_can_open_an_application_and_sees_the_time(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);

        $institution = Institution::factory()->create();
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        $student = User::factory()->create([
            'institution_id' => $institution->id,
            'name' => 'Synthetic Student 001',
        ]);
        $profile = StudentProfile::factory()->documentsApproved()->for($student)->create([
            'institution_id' => $institution->id,
            'student_id' => 'SYN10001',
        ]);
        $listing = JobListing::factory()->published()->create([
            'posted_by_institution_id' => $institution->id,
            'title' => 'Kitchen helper (Career Office)',
        ]);
        $application = JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $listing->id,
            'created_at' => '2026-12-14 10:05:00',
        ]);

        Livewire::actingAs($officer)
            ->test(Applications::class)
            ->assertSee('12:05')
            ->call('openApplication', $application->id)
            ->assertSee('SYN10001')
            ->assertSee('Shortlist');

        $this->assertSame('viewed', $application->fresh()->status->value);
    }
}
