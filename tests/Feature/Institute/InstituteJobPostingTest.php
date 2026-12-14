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

    public function test_institute_can_post_for_company_without_portal_account(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);

        $institution = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create(['institution_id' => $institution->id, 'name' => 'Alex Officer']);
        $officer->assignRole(Role::Institute->value);
        $colleague = User::factory()->create(['institution_id' => $institution->id]);
        $colleague->assignRole(Role::Institute->value);

        $sector = Sector::factory()->create();
        $input = [
            'title' => 'Weekend café shifts',
            'sector_id' => $sector->id,
            'employment_type' => EmploymentType::Internship->value,
            'is_unpaid' => true,
            'scheduled_hours_per_week' => 6,
            'work_days' => ['sat'],
            'work_starts_at' => '10:00',
            'work_ends_at' => '16:00',
            'location' => 'Harbour',
            'ends_on' => now()->addWeeks(3)->toDateString(),
            'description' => 'Serve weekend guests. No employer portal account is required for this post.',
        ];

        $listing = app(SaveInstituteJobListing::class)->handleForCompany($officer, null, 'Harbour Café', $input);

        $this->assertNull($listing->employer_id);
        $this->assertSame('Harbour Café', $listing->company_name);
        $this->assertSame($institution->id, $listing->posted_by_institution_id);
        $this->assertTrue(\Illuminate\Support\Facades\Gate::forUser($officer)->allows('update', $listing));
        $this->assertTrue(\Illuminate\Support\Facades\Gate::forUser($officer)->allows('seeUnregisteredCompany', $listing));
        $this->assertFalse(\Illuminate\Support\Facades\Gate::forUser($colleague)->allows('update', $listing));
        $this->assertFalse(\Illuminate\Support\Facades\Gate::forUser($colleague)->allows('seeUnregisteredCompany', $listing));
    }

    public function test_career_office_post_is_only_visible_to_that_institutions_students(): void
    {
        $institution = Institution::factory()->create();
        $other = Institution::factory()->create();
        $sector = Sector::factory()->create();

        $own = \App\Models\JobListing::factory()->create([
            'posted_by_institution_id' => $institution->id,
            'employer_id' => null,
            'company_name' => 'Harbour Café',
            'sector_id' => $sector->id,
            'is_published' => true,
            'published_at' => now()->subHour(),
            'lifecycle_status' => JobListingLifecycleStatus::Published,
            'ends_on' => now()->addMonth(),
        ]);
        $elsewhere = \App\Models\JobListing::factory()->create([
            'posted_by_institution_id' => $other->id,
            'is_published' => true,
            'published_at' => now()->subHour(),
            'lifecycle_status' => JobListingLifecycleStatus::Published,
            'ends_on' => now()->addMonth(),
        ]);

        $visible = \App\Models\JobListing::query()
            ->openToStudents()
            ->visibleToStudentInstitution($institution->id)
            ->pluck('id');

        $this->assertTrue($visible->contains($own->id));
        $this->assertFalse($visible->contains($elsewhere->id));
    }
}
