<?php

namespace Tests\Feature\Institute;

use App\Enums\ApplicationStatus;
use App\Enums\Role;
use App\Livewire\Institute\VacancyShow;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\User;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class InstituteVacancyShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_vacancy_page_shows_counts_and_applications(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);
        $institution = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
            'name' => 'Alex Officer',
        ]);
        $officer->assignRole(Role::Institute->value);

        $listing = JobListing::factory()->published()->create([
            'posted_by_institution_id' => $institution->id,
            'created_by' => $officer->id,
            'title' => 'Weekend café shifts',
            'company_name' => 'Harbour Café',
        ]);

        JobApplication::factory()->create([
            'job_listing_id' => $listing->id,
            'status' => ApplicationStatus::Submitted,
        ]);
        JobApplication::factory()->create([
            'job_listing_id' => $listing->id,
            'status' => ApplicationStatus::Viewed,
            'viewed_at' => now(),
        ]);

        $hash = app(JobIdEncoder::class)->encode($listing->id);

        $this->actingAs($officer)
            ->get(route('institute.vacancies.show', $hash))
            ->assertOk()
            ->assertSeeText('Weekend café shifts')
            ->assertSeeText('Applications')
            ->assertSeeText('Viewed')
            ->assertSeeText('Shortlisted')
            ->assertSee('>2<', false)
            ->assertSee('Review');
    }

    public function test_office_can_review_an_applicant_from_the_job_page(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);
        $institution = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        $listing = JobListing::factory()->published()->create([
            'posted_by_institution_id' => $institution->id,
            'created_by' => $officer->id,
            'scheduled_hours_per_week' => 12,
        ]);
        $application = JobApplication::factory()->create([
            'job_listing_id' => $listing->id,
            'status' => ApplicationStatus::Submitted,
        ]);

        Livewire::actingAs($officer)
            ->test(VacancyShow::class, ['hash' => app(JobIdEncoder::class)->encode($listing->id)])
            ->call('openApplication', $application->id)
            ->assertSee('Shortlist')
            ->assertSee('Make offer')
            ->call('shortlist', $application->id);

        $this->assertSame(ApplicationStatus::Shortlisted, $application->refresh()->status);
    }
}
