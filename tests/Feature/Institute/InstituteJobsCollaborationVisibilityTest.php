<?php

namespace Tests\Feature\Institute;

use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Livewire\Institute\Vacancies;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\JobListing;
use App\Models\User;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class InstituteJobsCollaborationVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_institute_jobs_only_show_accepted_collaborations(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);

        $institution = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create(['institution_id' => $institution->id]);
        $officer->assignRole(Role::Institute->value);

        $visibleEmployer = Employer::factory()->approved()->create();
        $hiddenEmployer = Employer::factory()->approved()->create();

        EmployerInstitution::factory()->create([
            'employer_id' => $visibleEmployer->id,
            'institution_id' => $institution->id,
            'status' => EmployerInstitutionStatus::Accepted,
        ]);
        EmployerInstitution::factory()->create([
            'employer_id' => $hiddenEmployer->id,
            'institution_id' => $institution->id,
            'status' => EmployerInstitutionStatus::Pending,
        ]);

        $visible = JobListing::factory()->create([
            'employer_id' => $visibleEmployer->id,
            'title' => 'Visible collaboration job XYZ',
        ]);
        $hidden = JobListing::factory()->create([
            'employer_id' => $hiddenEmployer->id,
            'title' => 'Hidden pending collaboration ABC',
        ]);

        Livewire::actingAs($officer)
            ->test(Vacancies::class)
            ->assertSee($visible->title)
            ->assertDontSee($hidden->title);
    }

    public function test_posted_by_us_filter_hides_partner_listings(): void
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

        JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'posted_by_institution_id' => null,
            'title' => 'Partner cafe shift',
        ]);
        JobListing::factory()->published()->create([
            'posted_by_institution_id' => $institution->id,
            'created_by' => $officer->id,
            'title' => 'Career office kitchen role',
        ]);

        Livewire::actingAs($officer)
            ->withQueryParams(['source' => 'office'])
            ->test(Vacancies::class)
            ->assertSee('Career office kitchen role')
            ->assertDontSee('Partner cafe shift');
    }

    public function test_institute_cannot_unpublish_employer_created_listing(): void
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

        $listing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'posted_by_institution_id' => null,
            'created_by' => $employer->user_id,
        ]);

        Livewire::actingAs($officer)
            ->test(Vacancies::class)
            ->call('unpublish', app(JobIdEncoder::class)->encode($listing->id))
            ->assertForbidden();

        $this->assertTrue($listing->refresh()->is_published);
    }

    public function test_institute_can_unpublish_listing_it_posted(): void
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

        $listing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'posted_by_institution_id' => $institution->id,
            'created_by' => $officer->id,
        ]);

        Livewire::actingAs($officer)
            ->test(Vacancies::class)
            ->call('unpublish', app(JobIdEncoder::class)->encode($listing->id))
            ->assertHasNoErrors();

        $this->assertFalse($listing->refresh()->is_published);
    }
}
