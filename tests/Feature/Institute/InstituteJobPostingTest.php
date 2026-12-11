<?php

namespace Tests\Feature\Institute;

use App\Actions\Institute\SaveInstituteJobListing;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\EmploymentType;
use App\Enums\JobListingLifecycleStatus;
use App\Enums\PayPeriod;
use App\Enums\Role;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class InstituteJobPostingTest extends TestCase
{
    use RefreshDatabase;

    public function test_institute_can_create_and_publish_job_for_accepted_employer(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);

        $institution = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create(['institution_id' => $institution->id]);
        $officer->assignRole(Role::Institute->value);

        $employer = Employer::factory()->approved()->create();
        EmployerInstitution::factory()->create([
            'employer_id' => $employer->id,
            'institution_id' => $institution->id,
            'status' => EmployerInstitutionStatus::Accepted,
        ]);

        $sector = Sector::factory()->create();

        $listing = app(SaveInstituteJobListing::class)->handleForEmployer($officer, $employer, [
            'title' => 'Campus research assistant',
            'sector_id' => $sector->id,
            'employment_type' => EmploymentType::PartTime->value,
            'is_unpaid' => false,
            'pay_min' => '9.50',
            'pay_period' => PayPeriod::Hourly->value,
            'scheduled_hours_per_week' => 10,
            'work_days' => ['mon', 'wed'],
            'work_starts_at' => '09:00',
            'work_ends_at' => '14:00',
            'location' => 'Main campus',
            'ends_on' => now()->addMonth()->toDateString(),
            'description' => 'Support departmental research during term with fixed shifts around lectures.',
        ]);

        $this->assertSame($employer->id, $listing->employer_id);
        $this->assertSame($institution->id, $listing->posted_by_institution_id);
        $this->assertSame($officer->id, $listing->created_by);
        $this->assertSame(JobListingLifecycleStatus::Draft, $listing->lifecycle_status);

        $this->actingAs($officer)
            ->get(route('institute.vacancies.create'))
            ->assertOk();
    }

    public function test_institute_cannot_create_job_for_pending_collaboration_employer(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);

        $institution = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create(['institution_id' => $institution->id]);
        $officer->assignRole(Role::Institute->value);

        $employer = Employer::factory()->approved()->create();
        EmployerInstitution::factory()->create([
            'employer_id' => $employer->id,
            'institution_id' => $institution->id,
            'status' => EmployerInstitutionStatus::Pending,
        ]);

        $sector = Sector::factory()->create();

        $this->expectException(\Illuminate\Validation\ValidationException::class);

        app(SaveInstituteJobListing::class)->handleForEmployer($officer, $employer, [
            'title' => 'Should fail',
            'sector_id' => $sector->id,
            'employment_type' => EmploymentType::PartTime->value,
            'is_unpaid' => true,
            'scheduled_hours_per_week' => 4,
            'work_days' => ['mon'],
            'work_starts_at' => '09:00',
            'work_ends_at' => '13:00',
            'location' => 'Campus',
            'ends_on' => now()->addWeeks(2)->toDateString(),
            'description' => 'This listing must not be created for a pending collaboration partner.',
        ]);
    }
}
