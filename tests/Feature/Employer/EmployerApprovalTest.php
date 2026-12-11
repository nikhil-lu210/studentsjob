<?php

namespace Tests\Feature\Employer;

use App\Actions\Employer\ApproveEmployer;
use App\Actions\Employer\RejectEmployer;
use App\Actions\Employer\SuspendEmployer;
use App\Enums\EmployerApprovalStatus;
use App\Enums\JobListingLifecycleStatus;
use App\Enums\Role;
use App\Models\Employer;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class EmployerApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_approve_employer_account(): void
    {
        RoleModel::findOrCreate(Role::Superadmin->value);
        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);

        $pending = Employer::factory()->create();

        app(ApproveEmployer::class)->handle($pending, $admin);

        $this->assertSame(EmployerApprovalStatus::Approved, $pending->refresh()->approval_status);
        $this->assertSame($admin->id, $pending->reviewed_by);
        $this->assertDatabaseHas('activity_log', [
            'description' => 'employer.approved',
            'subject_id' => $pending->id,
            'causer_id' => $admin->id,
        ]);
    }

    public function test_employer_cannot_approve_themselves(): void
    {
        $employer = Employer::factory()->create();

        $this->expectException(ValidationException::class);

        app(ApproveEmployer::class)->handle($employer, $employer->user);
    }

    public function test_reject_requires_reason(): void
    {
        RoleModel::findOrCreate(Role::Superadmin->value);
        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);
        $employer = Employer::factory()->create();

        $this->expectException(ValidationException::class);

        app(RejectEmployer::class)->handle($employer, $admin, '   ');
    }

    public function test_rejecting_or_suspending_approved_employer_unpublishes_live_listings(): void
    {
        RoleModel::findOrCreate(Role::Superadmin->value);
        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);

        $employer = Employer::factory()->approved($admin)->create();
        $listing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'company_name' => $employer->company_name,
        ]);

        app(RejectEmployer::class)->handle($employer, $admin, 'Compliance breach after approval.');

        $this->assertSame(EmployerApprovalStatus::Rejected, $employer->refresh()->approval_status);
        $this->assertFalse($listing->refresh()->is_published);
        $this->assertSame(JobListingLifecycleStatus::Paused, $listing->lifecycle_status);
        $this->assertDatabaseHas('activity_log', [
            'description' => 'job_listing.unpublished',
            'subject_id' => $listing->id,
            'causer_id' => $admin->id,
        ]);

        $employer2 = Employer::factory()->approved($admin)->create();
        $listing2 = JobListing::factory()->published()->create([
            'employer_id' => $employer2->id,
            'company_name' => $employer2->company_name,
        ]);

        app(SuspendEmployer::class)->handle($employer2, $admin, 'Temporary suspension.');

        $this->assertSame(EmployerApprovalStatus::Suspended, $employer2->refresh()->approval_status);
        $this->assertFalse($listing2->refresh()->is_published);
        $this->assertDatabaseHas('activity_log', [
            'description' => 'employer.suspended',
            'subject_id' => $employer2->id,
            'causer_id' => $admin->id,
        ]);
    }
}
