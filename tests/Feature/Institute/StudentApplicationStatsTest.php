<?php

namespace Tests\Feature\Institute;

use App\Enums\ApplicationStatus;
use App\Enums\Role;
use App\Livewire\Institute\Students;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class StudentApplicationStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_officer_sees_application_counts_and_current_placement(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);

        $institution = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        $student = User::factory()->create([
            'name' => 'Lenora Mraz',
            'institution_id' => $institution->id,
        ]);
        $profile = StudentProfile::factory()->documentsApproved()->create([
            'user_id' => $student->id,
            'institution_id' => $institution->id,
        ]);

        $current = JobListing::factory()->published()->create([
            'company_name' => 'Blue Jetty Cafe',
            'title' => 'Cafe attendant',
            'ends_on' => null,
        ]);
        $ended = JobListing::factory()->published()->create([
            'company_name' => 'Closed Kiosk',
            'title' => 'Seasonal closer',
            'ends_on' => now()->subDay()->toDateString(),
        ]);

        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $current->id,
            'status' => ApplicationStatus::Accepted,
            'offered_hours_per_week' => 8,
            'offer_starts_on' => now()->subWeek()->toDateString(),
        ]);
        $pendingAt = now()->subDays(3);
        $pendingListing = JobListing::factory()->published()->create([
            'company_name' => 'Lemon Grove Terrace',
            'title' => 'Terrace waiter',
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $pendingListing->id,
            'status' => ApplicationStatus::Submitted,
            'created_at' => $pendingAt,
            'updated_at' => $pendingAt,
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'status' => ApplicationStatus::Rejected,
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $ended->id,
            'status' => ApplicationStatus::Accepted,
            'offer_starts_on' => now()->subMonths(2)->toDateString(),
        ]);
        $upcoming = JobListing::factory()->published()->create([
            'company_name' => 'Harbour Mart',
            'title' => 'Shelf assistant',
            'ends_on' => null,
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $upcoming->id,
            'status' => ApplicationStatus::Accepted,
            'offer_starts_on' => now()->addWeek()->toDateString(),
        ]);

        Livewire::actingAs($officer)
            ->test(Students::class)
            ->assertSee('Lenora Mraz')
            ->assertSee('Applications')
            ->call('openApplicationStats', $profile->id)
            ->assertSet('statsOpen', true)
            ->assertSee('Applied')
            ->assertSee('Pending')
            ->assertSee('Shortlisted')
            ->assertSee('Accepted')
            ->assertSee('Rejected')
            ->assertSee('Working now')
            ->assertSee('Starting soon')
            ->assertSee('Blue Jetty Cafe')
            ->assertSee('Cafe attendant')
            ->assertSee('Harbour Mart')
            ->assertDontSee('Closed Kiosk')
            ->call('openApplicationList', 'pending')
            ->assertSet('listOpen', true)
            ->assertSee('Terrace waiter')
            ->assertSee('Lemon Grove Terrace')
            ->assertSee($pendingAt->timezone(config('app.business_timezone'))->format('j M Y, H:i'))
            ->call('openApplicationList', 'offered')
            ->assertSee('No job posts in this group.');
    }

    public function test_officer_cannot_open_stats_for_another_institution(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);

        $home = Institution::factory()->create(['is_active' => true]);
        $other = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create([
            'institution_id' => $home->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        $foreign = StudentProfile::factory()->documentsApproved()->create([
            'institution_id' => $other->id,
        ]);

        Livewire::actingAs($officer)
            ->test(Students::class)
            ->call('openApplicationStats', $foreign->id)
            ->assertNotFound();
    }
}
