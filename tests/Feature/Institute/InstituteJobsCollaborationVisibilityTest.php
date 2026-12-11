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

    public function test_institute_cannot_unpublish_job_without_accepted_collaboration(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);

        $institution = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create(['institution_id' => $institution->id]);
        $officer->assignRole(Role::Institute->value);

        $pendingEmployer = Employer::factory()->approved()->create();
        $noCollaborationEmployer = Employer::factory()->approved()->create();

        EmployerInstitution::factory()->create([
            'employer_id' => $pendingEmployer->id,
            'institution_id' => $institution->id,
            'status' => EmployerInstitutionStatus::Pending,
        ]);

        $pendingListing = JobListing::factory()->published()->create([
            'employer_id' => $pendingEmployer->id,
        ]);
        $orphanListing = JobListing::factory()->published()->create([
            'employer_id' => $noCollaborationEmployer->id,
        ]);

        $encoder = app(JobIdEncoder::class);

        Livewire::actingAs($officer)
            ->test(Vacancies::class)
            ->call('unpublish', $encoder->encode($pendingListing->id))
            ->assertForbidden();

        Livewire::actingAs($officer)
            ->test(Vacancies::class)
            ->call('unpublish', $encoder->encode($orphanListing->id))
            ->assertForbidden();

        $this->assertTrue($pendingListing->refresh()->is_published);
        $this->assertTrue($orphanListing->refresh()->is_published);
    }
}