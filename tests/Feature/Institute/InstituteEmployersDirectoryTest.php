<?php

namespace Tests\Feature\Institute;

use App\Actions\Employer\SuspendEmployer;
use App\Enums\ApplicationStatus;
use App\Enums\EmployerApprovalStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Livewire\Institute\Employers;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Models\User;
use App\Notifications\EmployerCollaborationNotice;
use App\Notifications\EmployerReported;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class InstituteEmployersDirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_directory_lists_accepted_partners_and_supports_search(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);

        $institution = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create(['institution_id' => $institution->id]);
        $officer->assignRole(Role::Institute->value);

        $visible = Employer::factory()->approved()->create(['company_name' => 'Crestmont Consulting Ltd']);
        $hidden = Employer::factory()->approved()->create(['company_name' => 'Other Partner Co']);

        EmployerInstitution::factory()->create([
            'employer_id' => $visible->id,
            'institution_id' => $institution->id,
            'status' => EmployerInstitutionStatus::Accepted,
        ]);
        EmployerInstitution::factory()->create([
            'employer_id' => $hidden->id,
            'institution_id' => $institution->id,
            'status' => EmployerInstitutionStatus::Accepted,
        ]);

        Livewire::actingAs($officer)
            ->test(Employers::class)
            ->assertSee('Crestmont Consulting Ltd')
            ->assertSee('Other Partner Co')
            ->assertSee(__('Search company, email, phone…'))
            ->set('search', 'Crestmont')
            ->assertSee('Crestmont Consulting Ltd')
            ->assertDontSee('Other Partner Co');
    }

    public function test_directory_filter_shows_suspended_partners(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);

        $institution = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create(['institution_id' => $institution->id]);
        $officer->assignRole(Role::Institute->value);

        $active = Employer::factory()->approved()->create(['company_name' => 'Active Partner Ltd']);
        $suspended = Employer::factory()->create([
            'company_name' => 'Suspended Partner Ltd',
            'approval_status' => EmployerApprovalStatus::Suspended,
        ]);

        EmployerInstitution::factory()->create([
            'employer_id' => $active->id,
            'institution_id' => $institution->id,
            'status' => EmployerInstitutionStatus::Accepted,
        ]);
        EmployerInstitution::factory()->create([
            'employer_id' => $suspended->id,
            'institution_id' => $institution->id,
            'status' => EmployerInstitutionStatus::Accepted,
        ]);

        Livewire::actingAs($officer)
            ->test(Employers::class)
            ->set('filter', 'suspended')
            ->assertSee('Suspended Partner Ltd')
            ->assertDontSee('Active Partner Ltd')
            ->assertSee('Showing');
    }

    public function test_institute_ends_collaboration_without_suspending_the_employer(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);

        $institution = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create(['institution_id' => $institution->id]);
        $officer->assignRole(Role::Institute->value);

        Notification::fake();

        $employer = Employer::factory()->approved()->create();
        $listing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'company_name' => $employer->company_name,
        ]);
        $collaboration = EmployerInstitution::factory()->create([
            'employer_id' => $employer->id,
            'institution_id' => $institution->id,
            'status' => EmployerInstitutionStatus::Accepted,
        ]);

        Livewire::actingAs($officer)
            ->test(Employers::class)
            ->set('note', 'We no longer place students with this employer.')
            ->call('endCollaboration', $collaboration->id)
            ->assertHasNoErrors();

        $this->assertSame(EmployerInstitutionStatus::Ended, $collaboration->refresh()->status);
        $this->assertSame(EmployerApprovalStatus::Approved, $employer->refresh()->approval_status);
        $this->assertTrue($listing->refresh()->is_published);
        Notification::assertSentTo($employer->user, EmployerCollaborationNotice::class);
    }

    public function test_institute_cannot_suspend_an_employer(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);

        $institution = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create(['institution_id' => $institution->id]);
        $officer->assignRole(Role::Institute->value);
        $employer = Employer::factory()->approved()->create();

        $this->expectException(ValidationException::class);

        app(SuspendEmployer::class)->handle($employer, $officer, 'This should stay a super admin action.');
    }

    public function test_institute_report_notifies_super_admin_without_changing_the_account(): void
    {
        Notification::fake();
        RoleModel::findOrCreate(Role::Institute->value);
        RoleModel::findOrCreate(Role::Superadmin->value);

        $institution = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create(['institution_id' => $institution->id]);
        $officer->assignRole(Role::Institute->value);
        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);

        $employer = Employer::factory()->approved()->create();
        $collaboration = EmployerInstitution::factory()->create([
            'employer_id' => $employer->id,
            'institution_id' => $institution->id,
            'status' => EmployerInstitutionStatus::Accepted,
        ]);

        Livewire::actingAs($officer)
            ->test(Employers::class)
            ->set('note', 'The company details do not match the listings.')
            ->call('report', $collaboration->id)
            ->assertHasNoErrors();

        Notification::assertSentTo($admin, EmployerReported::class);
        $this->assertSame(EmployerInstitutionStatus::Accepted, $collaboration->refresh()->status);
        $this->assertSame(EmployerApprovalStatus::Approved, $employer->refresh()->approval_status);
    }

    public function test_partner_application_stats_cover_only_this_institutions_students(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);

        $institution = Institution::factory()->create(['is_active' => true]);
        $other = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create(['institution_id' => $institution->id, 'email_verified_at' => now()]);
        $officer->assignRole(Role::Institute->value);

        $employer = Employer::factory()->approved()->create([
            'company_name' => 'Crestmont Consulting Ltd',
            'phone' => '+35799000111',
            'registration_id' => 'CY-9001',
        ]);
        EmployerInstitution::factory()->create([
            'employer_id' => $employer->id,
            'institution_id' => $institution->id,
            'status' => EmployerInstitutionStatus::Accepted,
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

        $current = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'company_name' => 'Crestmont Consulting Ltd',
            'title' => 'Cafe attendant',
            'ends_on' => null,
        ]);
        $upcoming = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'title' => 'Shelf assistant',
            'ends_on' => null,
        ]);
        $ended = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'title' => 'Seasonal closer',
            'ends_on' => now()->subDay()->toDateString(),
        ]);
        $pendingListing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'title' => 'Pending role',
        ]);
        $earlierListing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'title' => 'Earlier role',
        ]);
        $earlierStudent = User::factory()->create(['name' => 'Amina Costa', 'institution_id' => $institution->id]);
        $earlierProfile = StudentProfile::factory()->documentsApproved()->create([
            'user_id' => $earlierStudent->id,
            'institution_id' => $institution->id,
        ]);
        $earlierAt = now()->subDays(2);
        $laterAt = now()->subHour();
        $rejectedListing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'title' => 'Rejected role',
        ]);

        $joined = now()->subWeek();
        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $current->id,
            'status' => ApplicationStatus::Accepted,
            'offered_hours_per_week' => 8,
            'offer_starts_on' => $joined->toDateString(),
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $upcoming->id,
            'status' => ApplicationStatus::Accepted,
            'offer_starts_on' => now()->addWeek()->toDateString(),
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $earlierProfile->id,
            'status' => ApplicationStatus::Submitted,
            'job_listing_id' => $earlierListing->id,
            'created_at' => $earlierAt,
            'updated_at' => $earlierAt,
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'status' => ApplicationStatus::Submitted,
            'job_listing_id' => $pendingListing->id,
            'created_at' => $laterAt,
            'updated_at' => $laterAt,
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'status' => ApplicationStatus::Rejected,
            'job_listing_id' => $rejectedListing->id,
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $ended->id,
            'status' => ApplicationStatus::Accepted,
            'offer_starts_on' => now()->subMonths(2)->toDateString(),
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $foreignProfile->id,
            'job_listing_id' => $current->id,
            'status' => ApplicationStatus::Accepted,
            'offer_starts_on' => $joined->toDateString(),
        ]);

        $zone = config('app.business_timezone');

        $component = Livewire::actingAs($officer)
            ->test(Employers::class)
            ->assertSee('Application stats for Crestmont Consulting Ltd')
            ->call('openApplicationStats', $employer->id)
            ->assertSet('statsOpen', true)
            ->assertSee('Applied')
            ->assertSee('Pending')
            ->assertSee('Offered')
            ->assertSee('Accepted')
            ->assertSee('Rejected')
            ->assertSee('Working now')
            ->assertSee('Starting soon')
            ->assertSee('Lenora Mraz')
            ->assertSee('Cafe attendant')
            ->assertSee('Joined '.$joined->format('j M Y'))
            ->assertSee('Shelf assistant')
            ->assertDontSee('Foreign Student')
            ->assertDontSee('Seasonal closer')
            ->assertDontSee('Pending role')
            ->assertDontSee('Rejected role')
            ->call('openApplicationList', 'pending')
            ->assertSet('listOpen', true)
            ->assertSee('Amina Costa')
            ->assertSee('Earlier role')
            ->assertSee('Pending role')
            ->assertSee($earlierAt->timezone($zone)->format('j M Y, H:i'))
            ->assertSee($laterAt->timezone($zone)->format('j M Y, H:i'))
            ->assertDontSee('Foreign Student');

        $html = $component->html();
        $this->assertLessThan(strpos($html, 'Pending role'), strpos($html, 'Earlier role'));

        $component->call('openApplicationList', 'offered')
            ->assertSee('No applications in this group.');
    }

    public function test_officer_cannot_open_application_stats_for_another_institutions_partner(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);

        $home = Institution::factory()->create(['is_active' => true]);
        $other = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create(['institution_id' => $home->id, 'email_verified_at' => now()]);
        $officer->assignRole(Role::Institute->value);

        $employer = Employer::factory()->approved()->create();
        EmployerInstitution::factory()->create([
            'employer_id' => $employer->id,
            'institution_id' => $other->id,
            'status' => EmployerInstitutionStatus::Accepted,
        ]);

        Livewire::actingAs($officer)
            ->test(Employers::class)
            ->call('openApplicationStats', $employer->id)
            ->assertNotFound();
    }
}
