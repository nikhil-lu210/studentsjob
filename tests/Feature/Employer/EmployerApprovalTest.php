<?php

namespace Tests\Feature\Employer;

use App\Actions\Employer\ApproveEmployer;
use App\Actions\Employer\RejectEmployer;
use App\Actions\Employer\SuspendEmployer;
use App\Enums\EmployerApprovalStatus;
use App\Enums\JobListingLifecycleStatus;
use App\Enums\Role;
use App\Livewire\Institute\Employers;
use App\Models\Employer;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class EmployerApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_institute_can_approve_and_reject_employers(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);

        $officer = User::factory()->create();
        $officer->assignRole(Role::Institute->value);

        $pending = Employer::factory()->create();
        $other = Employer::factory()->create();

        Livewire::actingAs($officer)
            ->test(Employers::class)
            ->call('approve', $pending->id)
            ->assertHasNoErrors();

        $this->assertSame(EmployerApprovalStatus::Approved, $pending->refresh()->approval_status);
        $this->assertSame($officer->id, $pending->reviewed_by);
        $this->assertDatabaseHas('activity_log', [
            'description' => 'employer.approved',
            'subject_id' => $pending->id,
            'causer_id' => $officer->id,
        ]);

        Livewire::actingAs($officer)
            ->test(Employers::class)
            ->set('rejectionReason', 'Missing company registration details.')
            ->call('reject', $other->id)
            ->assertHasNoErrors();

        $this->assertSame(EmployerApprovalStatus::Rejected, $other->refresh()->approval_status);
        $this->assertSame('Missing company registration details.', $other->rejection_reason);
        $this->assertDatabaseHas('activity_log', [
            'description' => 'employer.rejected',
            'subject_id' => $other->id,
            'causer_id' => $officer->id,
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
        RoleModel::findOrCreate(Role::Institute->value);
        $officer = User::factory()->create();
        $officer->assignRole(Role::Institute->value);

        $employer = Employer::factory()->approved($officer)->create();
        $listing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'company_name' => $employer->company_name,
        ]);

        app(RejectEmployer::class)->handle($employer, $officer, 'Compliance breach after approval.');

        $this->assertSame(EmployerApprovalStatus::Rejected, $employer->refresh()->approval_status);
        $this->assertFalse($listing->refresh()->is_published);
        $this->assertSame(JobListingLifecycleStatus::Paused, $listing->lifecycle_status);
        $this->assertDatabaseHas('activity_log', [
            'description' => 'job_listing.unpublished',
            'subject_id' => $listing->id,
            'causer_id' => $officer->id,
        ]);

        $employer2 = Employer::factory()->approved($officer)->create();
        $listing2 = JobListing::factory()->published()->create([
            'employer_id' => $employer2->id,
            'company_name' => $employer2->company_name,
        ]);

        app(SuspendEmployer::class)->handle($employer2, $officer, 'Temporary suspension.');

        $this->assertSame(EmployerApprovalStatus::Suspended, $employer2->refresh()->approval_status);
        $this->assertFalse($listing2->refresh()->is_published);
        $this->assertDatabaseHas('activity_log', [
            'description' => 'employer.suspended',
            'subject_id' => $employer2->id,
            'causer_id' => $officer->id,
        ]);
    }
}
