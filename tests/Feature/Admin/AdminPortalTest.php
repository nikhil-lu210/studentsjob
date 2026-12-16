<?php

namespace Tests\Feature\Admin;

use App\Enums\ApplicationStatus;
use App\Enums\EmployerApprovalStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\EmploymentType;
use App\Enums\JobListingLifecycleStatus;
use App\Enums\PayPeriod;
use App\Enums\Role;
use App\Livewire\Admin\EmployerCreate;
use App\Livewire\Admin\Employers;
use App\Livewire\Admin\EmployerShow;
use App\Livewire\Admin\JobCreate;
use App\Livewire\Admin\Jobs;
use App\Livewire\Admin\JobShow;
use App\Livewire\Admin\Students;
use App\Livewire\Admin\InstituteCreate;
use App\Livewire\Admin\InstituteShow;
use App\Livewire\Admin\StudentCreate;
use App\Livewire\Admin\StudentShow;
use App\Livewire\Admin\Institutes;
use App\Livewire\Admin\Overview;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\Sector;
use App\Models\StudentProfile;
use App\Models\User;
use App\Notifications\AccountCredentials;
use App\Support\Admin\InstitutionCohortStats;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class AdminPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_dashboard_and_institutes_use_real_records(): void
    {
        RoleModel::findOrCreate(Role::Superadmin->value);

        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);
        Institution::factory()->create(['name' => 'Neapolis University Pafos', 'is_active' => true]);

        Livewire::actingAs($admin)
            ->test(Overview::class)
            ->assertSee('Dashboard')
            ->assertSee('Applications over time')
            ->assertSee('Employers waiting for approval')
            ->assertDontSee('KYB')
            ->assertDontSee('Global Network Command Center');

        Livewire::actingAs($admin)
            ->test(Institutes::class)
            ->assertSee('Neapolis University Pafos')
            ->assertDontSee('Institute node');

        $this->actingAs($admin)
            ->get(route('admin.overview'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertDontSee('Platform Governance');
    }

    public function test_institute_view_and_student_stats_modal(): void
    {
        RoleModel::findOrCreate(Role::Superadmin->value);
        RoleModel::findOrCreate(Role::Student->value);

        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);
        $institution = Institution::factory()->create(['name' => 'Casa College', 'is_active' => true]);
        $student = User::factory()->create(['institution_id' => $institution->id]);
        $student->assignRole(Role::Student->value);
        $profile = StudentProfile::factory()->documentsApproved()->for($student)->create([
            'institution_id' => $institution->id,
        ]);
        $listing = JobListing::factory()->published()->create();
        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $listing->id,
            'status' => ApplicationStatus::Submitted,
            'created_at' => '2026-03-01 10:00:00',
        ]);
        JobApplication::factory()->accepted()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => JobListing::factory()->published()->create()->id,
            'created_at' => '2026-04-01 10:00:00',
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => JobListing::factory()->published()->create()->id,
            'status' => ApplicationStatus::Rejected,
            'created_at' => '2025-11-01 10:00:00',
        ]);

        $stats = app(InstitutionCohortStats::class)->forInstitution($institution);
        $this->assertSame(3, $stats['applied']);
        $this->assertSame(3, collect($stats['outcomes'])->sum('value'));
        $this->assertSame(1, collect($stats['outcomes'])->firstWhere('key', 'accepted')['value']);
        $this->assertSame(1, collect($stats['outcomes'])->firstWhere('key', 'rejected')['value']);
        $this->assertSame(1, collect($stats['outcomes'])->firstWhere('key', 'submitted')['value']);
        $this->assertCount(12, $stats['monthly']);
        $year2026 = collect($stats['yearly'])->firstWhere('label', '2026');
        $this->assertSame(2, $year2026['values']['applied']);
        $this->assertSame(1, $year2026['values']['accepted']);

        Livewire::actingAs($admin)
            ->test(Institutes::class)
            ->assertSee('View')
            ->call('openStudentStats', $institution->id)
            ->assertSee('Casa College')
            ->assertSee('No result')
            ->assertSee('Viewed')
            ->assertSee('Shortlisted')
            ->assertSee('Hired')
            ->assertSee('Rejected')
            ->assertSee('Declined')
            ->assertSee('Withdrawn')
            ->assertSee('Monthly')
            ->assertSee('Yearly')
            ->assertSee('2026')
            ->assertSee('2025');

        Livewire::actingAs($admin)
            ->test(InstituteShow::class, ['institution' => $institution])
            ->assertSee('Casa College')
            ->assertSee($institution->domain)
            ->assertSee('Overview')
            ->assertSee('Applications over time')
            ->assertSee('Running')
            ->call('toggleActive')
            ->assertSee('Inactive')
            ->set('tab', 'students')
            ->assertSee($student->name)
            ->assertSee('View')
            ->assertDontSee('openBan')
            ->assertSee(route('admin.students.show', $profile), false);

        Livewire::actingAs($admin)
            ->test(StudentShow::class, ['profile' => $profile])
            ->assertSee($student->name)
            ->assertSee('Casa College');
    }

    public function test_superadmin_can_edit_an_institute_ban_a_student_and_manage_partners(): void
    {
        Notification::fake();
        RoleModel::findOrCreate(Role::Superadmin->value);
        RoleModel::findOrCreate(Role::Student->value);

        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);
        $institution = Institution::factory()->create(['name' => 'Casa College']);
        $student = User::factory()->create(['institution_id' => $institution->id]);
        $student->assignRole(Role::Student->value);
        $profile = StudentProfile::factory()->documentsApproved()->for($student)->create([
            'institution_id' => $institution->id,
        ]);
        $employer = Employer::factory()->approved()->create(['company_name' => 'Harbour View Cafe']);

        Livewire::actingAs($admin)
            ->test(InstituteShow::class, ['institution' => $institution])
            ->call('openEdit')
            ->set('editName', 'Casa Campus')
            ->set('editDomain', 'casa.example')
            ->call('saveInstitution')
            ->assertSee('Casa Campus');

        $this->assertSame('casa.example', $institution->fresh()->domain);

        Livewire::actingAs($admin)
            ->test(InstituteShow::class, ['institution' => $institution->fresh()])
            ->call('openAddEmployer')
            ->call('startCollaboration', $employer->id)
            ->assertSee('Harbour View Cafe');

        $collaboration = EmployerInstitution::query()
            ->where('employer_id', $employer->id)
            ->where('institution_id', $institution->id)
            ->first();
        $this->assertSame(EmployerInstitutionStatus::Accepted, $collaboration->status);

        Livewire::actingAs($admin)
            ->test(InstituteShow::class, ['institution' => $institution->fresh()])
            ->set('tab', 'employers')
            ->call('openEndCollaboration', $collaboration->id)
            ->set('endReason', 'Partnership ended by the platform.')
            ->call('endCollaboration');

        $this->assertSame(EmployerInstitutionStatus::Ended, $collaboration->fresh()->status);

        Livewire::actingAs($admin)
            ->test(InstituteShow::class, ['institution' => $institution->fresh()])
            ->call('openBan', $profile->id)
            ->set('banReason', 'Repeated misuse of the platform.')
            ->call('banStudent');

        $this->assertNotNull($student->fresh()->banned_at);

        auth()->logout();

        $this->post(route('login'), [
            'email' => $student->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        Livewire::actingAs($admin)
            ->test(InstituteShow::class, ['institution' => $institution->fresh()])
            ->call('unbanStudent', $profile->id);

        $this->assertNull($student->fresh()->banned_at);
    }

    public function test_superadmin_can_edit_an_employer_and_manage_its_campuses(): void
    {
        Notification::fake();
        RoleModel::findOrCreate(Role::Superadmin->value);
        RoleModel::findOrCreate(Role::Student->value);

        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);
        $employer = Employer::factory()->approved()->create(['company_name' => 'Harbour View Cafe']);
        $institution = Institution::factory()->create(['name' => 'Casa College', 'is_active' => true]);

        Livewire::actingAs($admin)
            ->test(EmployerShow::class, ['employer' => $employer])
            ->assertSee('Edit')
            ->assertSee('Add institute')
            ->assertSee('Ban')
            ->call('openEdit')
            ->set('editName', 'Harbour Bakery')
            ->call('saveEmployer')
            ->assertSee('Harbour Bakery');

        $this->assertSame('Harbour Bakery', $employer->fresh()->company_name);

        Livewire::actingAs($admin)
            ->test(EmployerShow::class, ['employer' => $employer->fresh()])
            ->call('openAddInstitute')
            ->call('startCollaboration', $institution->id);

        $collaboration = EmployerInstitution::query()
            ->where('employer_id', $employer->id)
            ->where('institution_id', $institution->id)
            ->first();
        $this->assertSame(EmployerInstitutionStatus::Accepted, $collaboration->status);

        Livewire::actingAs($admin)
            ->test(EmployerShow::class, ['employer' => $employer->fresh()])
            ->set('tab', 'institutes')
            ->call('openEndCollaboration', $collaboration->id)
            ->set('endReason', 'Partnership ended by the platform.')
            ->call('endCollaboration');

        $this->assertSame(EmployerInstitutionStatus::Ended, $collaboration->fresh()->status);

        $login = $employer->user;

        Livewire::actingAs($admin)
            ->test(EmployerShow::class, ['employer' => $employer->fresh()])
            ->call('openBan')
            ->set('decisionReason', 'Repeated misuse of the platform.')
            ->call('banAccount');

        $this->assertNotNull($login->fresh()->banned_at);

        auth()->logout();

        $this->post(route('login'), [
            'email' => $login->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');
    }

    public function test_application_counts_open_the_stats_and_list_modals(): void
    {
        RoleModel::findOrCreate(Role::Superadmin->value);
        RoleModel::findOrCreate(Role::Student->value);

        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);
        $institution = Institution::factory()->create();
        $student = User::factory()->create(['name' => 'Ada Student', 'institution_id' => $institution->id]);
        $student->assignRole(Role::Student->value);
        $profile = StudentProfile::factory()->documentsApproved()->for($student)->create([
            'institution_id' => $institution->id,
        ]);
        $employer = Employer::factory()->approved()->create();
        $listing = JobListing::factory()->published()->create([
            'title' => 'Library desk',
            'posted_by_institution_id' => $institution->id,
            'employer_id' => $employer->id,
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $listing->id,
            'status' => ApplicationStatus::Submitted,
        ]);

        Livewire::actingAs($admin)
            ->test(InstituteShow::class, ['institution' => $institution])
            ->set('tab', 'students')
            ->call('openStudentApplications', $profile->id)
            ->assertSee('Ada Student')
            ->assertSee('Applied')
            ->assertSee('Pending')
            ->call('openApplicationList', 'pending')
            ->assertSee('Library desk')
            ->call('openListingApplications', $listing->id)
            ->call('openApplicationList', 'applied')
            ->assertSee('Ada Student');

        EmployerInstitution::factory()->create([
            'employer_id' => $employer->id,
            'institution_id' => $institution->id,
            'status' => EmployerInstitutionStatus::Accepted,
        ]);

        Livewire::actingAs($admin)
            ->test(InstituteShow::class, ['institution' => $institution])
            ->set('tab', 'employers')
            ->assertSee('Applications')
            ->assertSee('1/1')
            ->call('openEmployerApplications', $employer->id)
            ->assertSee($employer->company_name)
            ->assertSee('Applied')
            ->call('openApplicationList', 'pending')
            ->assertSee('Library desk')
            ->assertSee('Ada Student');

        Livewire::actingAs($admin)
            ->test(EmployerShow::class, ['employer' => $employer])
            ->set('tab', 'institutes')
            ->assertSee('Applications')
            ->call('openCampusApplications', $institution->id)
            ->assertSee($institution->name)
            ->call('openApplicationList', 'applied')
            ->assertSee('Ada Student')
            ->set('tab', 'applications')
            ->assertSee('Ada Student')
            ->assertSee('Library desk')
            ->assertSee('Review')
            ->call('openApplication', JobApplication::query()->where('student_profile_id', $profile->id)->value('id'))
            ->assertSee('This semester');

        Livewire::actingAs($admin)
            ->test(EmployerShow::class, ['employer' => $employer])
            ->call('openListingApplications', $listing->id, true)
            ->assertSee('Accepted')
            ->assertSee('No applications in this group.');
    }

    public function test_employer_list_opens_vacancy_and_application_modals(): void
    {
        RoleModel::findOrCreate(Role::Superadmin->value);
        RoleModel::findOrCreate(Role::Student->value);

        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);
        $employer = Employer::factory()->approved()->create(['company_name' => 'Harbour View Cafe']);
        $active = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'title' => 'Front desk',
        ]);
        JobListing::factory()->create([
            'employer_id' => $employer->id,
            'title' => 'Kitchen pause',
            'lifecycle_status' => JobListingLifecycleStatus::Paused,
            'is_published' => false,
        ]);
        $student = User::factory()->create();
        $student->assignRole(Role::Student->value);
        $profile = StudentProfile::factory()->documentsApproved()->for($student)->create();
        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $active->id,
            'status' => ApplicationStatus::Submitted,
        ]);

        Livewire::actingAs($admin)
            ->test(Employers::class)
            ->set('filter', 'all')
            ->assertSee('Active vacancies')
            ->assertSee('Total applications')
            ->assertSee('Harbour View Cafe')
            ->call('openActiveVacancies', $employer->id)
            ->assertSee('Active')
            ->assertSee('Paused')
            ->call('openApplicationList', 'published')
            ->assertSee('Front desk')
            ->assertSee(route('admin.jobs.show', app(JobIdEncoder::class)->encode($active->id)), false)
            ->call('openTotalApplications', $employer->id)
            ->assertSee('Applied')
            ->assertSee('Pending')
            ->call('openApplicationList', 'pending')
            ->assertSee('Front desk')
            ->assertSee($student->name);

        Livewire::actingAs($admin)
            ->test(JobShow::class, ['hash' => app(JobIdEncoder::class)->encode($active->id)])
            ->assertSee('Front desk')
            ->assertSee('Harbour View Cafe')
            ->call('openApplications')
            ->assertSee('Applied')
            ->assertSee('Pending')
            ->call('showTab', 'applications')
            ->assertSee($student->name);

        Livewire::actingAs($admin)
            ->test(Jobs::class)
            ->assertSee('Front desk')
            ->assertSee('Applications')
            ->assertSee('Deadline')
            ->assertSee('View')
            ->assertDontSee('Unpublish')
            ->call('openListingApplications', $active->id)
            ->assertSee('Applied')
            ->call('openApplicationList', 'pending')
            ->assertSee($student->name);
    }

    public function test_all_students_lists_study_and_opens_the_record(): void
    {
        RoleModel::findOrCreate(Role::Superadmin->value);
        RoleModel::findOrCreate(Role::Student->value);
        RoleModel::findOrCreate(Role::Alumni->value);

        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);
        $institution = Institution::factory()->create(['name' => 'Casa College']);
        $student = User::factory()->create(['name' => 'Ada Student', 'institution_id' => $institution->id]);
        $student->assignRole(Role::Student->value);
        $profile = StudentProfile::factory()->documentsApproved()->for($student)->create([
            'institution_id' => $institution->id,
        ]);
        $listing = JobListing::factory()->published()->create(['title' => 'Library desk']);
        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $listing->id,
            'status' => ApplicationStatus::Submitted,
        ]);

        Livewire::actingAs($admin)
            ->test(Students::class)
            ->assertSee('Ada Student')
            ->assertSee('Casa College')
            ->assertSee('Semester not set')
            ->assertSee('View')
            ->assertSee('Edit')
            ->call('openStudentApplications', $profile->id)
            ->assertSee('Applied')
            ->call('openApplicationList', 'pending')
            ->assertSee('Library desk');

        Livewire::actingAs($admin)
            ->test(StudentShow::class, ['profile' => $profile])
            ->assertSee('Personal information')
            ->assertSee('Academic information')
            ->assertSee('Applications')
            ->assertSee('Documents')
            ->assertSee('Ban')
            ->assertSee('Edit student')
            ->assertSee('Delete student')
            ->assertSee('Revoke')
            ->call('showTab', 'documents')
            ->assertSee('Upload')
            ->assertSee('Passport number')
            ->call('showTab', 'applications')
            ->assertSee('Library desk')
            ->call('showTab', 'academic')
            ->assertSee('Class routine')
            ->call('openEdit')
            ->assertSet('editOpen', true);
    }

    public function test_superadmin_can_create_an_institute_employer_student_and_job(): void
    {
        Notification::fake();
        RoleModel::findOrCreate(Role::Superadmin->value);
        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);
        $sector = Sector::factory()->create(['is_active' => true]);

        Livewire::actingAs($admin)
            ->test(InstituteCreate::class)
            ->set('name', 'Harbour College')
            ->set('domain', 'harbour.test')
            ->set('officerName', 'Career Desk')
            ->set('officerEmailLocal', 'career')
            ->set('password', '12345678')
            ->call('save')
            ->assertHasNoErrors();

        $institution = Institution::query()->where('domain', 'harbour.test')->first();
        $this->assertNotNull($institution);

        Livewire::actingAs($admin)
            ->test(EmployerCreate::class)
            ->set('companyName', 'Harbour Hiring')
            ->set('registrationId', 'HE-100')
            ->set('phone', '+357 99 000000')
            ->set('contactName', 'Hiring Lead')
            ->set('email', 'hiring@harbour-hiring.test')
            ->set('password', '12345678')
            ->call('save')
            ->assertHasNoErrors();

        $employer = Employer::query()->where('company_name', 'Harbour Hiring')->first();
        $this->assertNotNull($employer);
        $this->assertSame(EmployerApprovalStatus::Approved, $employer->approval_status);

        Livewire::actingAs($admin)
            ->test(StudentCreate::class)
            ->set('institutionId', (string) $institution->id)
            ->set('name', 'New Harbour Student')
            ->set('emailLocal', 'ada')
            ->set('studentId', 'HAR10001')
            ->set('password', '12345678')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('users', ['email' => 'ada@harbour.test']);

        $officer = User::query()->where('email', 'career@harbour.test')->first();
        $student = User::query()->where('email', 'ada@harbour.test')->first();

        Notification::assertSentTo($officer, AccountCredentials::class, function (AccountCredentials $notice) use ($officer): bool {
            $mail = $notice->toMail($officer)->render();
            $stored = json_encode($notice->toArray($officer));

            return $notice->temporaryPassword === '12345678'
                && str_contains($mail, 'career@harbour.test')
                && str_contains($mail, '12345678')
                && $stored !== false
                && ! str_contains($stored, '12345678');
        });
        Notification::assertSentTo($employer->user, AccountCredentials::class);
        Notification::assertSentTo($student, AccountCredentials::class);

        Livewire::actingAs($admin)
            ->test(JobCreate::class)
            ->set('employerId', (string) $employer->id)
            ->set('title', 'Harbour desk')
            ->set('sector_id', $sector->id)
            ->set('employment_type', EmploymentType::PartTime->value)
            ->set('pay_min', '10')
            ->set('pay_period', PayPeriod::Hourly->value)
            ->set('scheduled_hours_per_week', 8)
            ->set('positions_to_fill', 1)
            ->set('work_days', ['mon'])
            ->set('work_starts_at', '09:00')
            ->set('work_ends_at', '17:00')
            ->set('location', 'Harbour')
            ->set('ends_on', now()->addMonth()->toDateString())
            ->set('description', 'Cover the front desk for the afternoon shift.')
            ->call('publish')
            ->assertHasNoErrors();

        $this->assertSame(
            JobListingLifecycleStatus::Published,
            JobListing::query()->where('title', 'Harbour desk')->first()?->lifecycle_status,
        );
    }
}
