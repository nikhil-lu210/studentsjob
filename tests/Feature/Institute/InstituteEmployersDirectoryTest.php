<?php

namespace Tests\Feature\Institute;

use App\Actions\Employer\SuspendEmployer;
use App\Enums\EmployerApprovalStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Livewire\Institute\Employers;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\JobListing;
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
}
