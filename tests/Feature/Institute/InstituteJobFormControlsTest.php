<?php

namespace Tests\Feature\Institute;

use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Livewire\Institute\JobForm;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\JobListing;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class InstituteJobFormControlsTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_form_shows_required_stars_and_enhanced_select_hooks(): void
    {
        [$officer] = $this->officerWithPartner();

        Livewire::actingAs($officer)
            ->test(JobForm::class)
            ->assertSeeHtml('text-red-600')
            ->assertSeeHtml('data-mode="select2"')
            ->assertSeeHtml('data-mode="select2-tags"')
            ->assertSeeHtml('data-mode="nice-select"')
            ->assertSeeHtml('data-mode="date"')
            ->assertSeeHtml('data-mode="time"')
            ->assertSeeHtml('js-enhanced-select')
            ->assertSeeHtml('js-enhanced-picker');
    }

    public function test_publishing_with_new_sector_name_creates_sector_and_listing(): void
    {
        [$officer, $employer] = $this->officerWithPartner();

        $before = Sector::query()->count();

        Livewire::actingAs($officer)
            ->test(JobForm::class)
            ->set('employer_id', $employer->id)
            ->set('title', 'Front desk assistant role')
            ->set('sector_id', 'Brand New Campus Sector')
            ->set('employment_type', 'part_time')
            ->set('is_unpaid', false)
            ->set('pay_min', '8.50')
            ->set('pay_period', 'hourly')
            ->set('scheduled_hours_per_week', 12)
            ->set('work_days', ['mon', 'tue', 'wed'])
            ->set('work_starts_at', '09:00')
            ->set('work_ends_at', '13:00')
            ->set('location', 'Main campus')
            ->set('ends_on', now()->addWeeks(3)->toDateString())
            ->set('description', str_repeat('Help students and visitors at the front desk. ', 3))
            ->call('publish')
            ->assertHasNoErrors();

        $this->assertSame($before + 1, Sector::query()->count());
        $this->assertDatabaseHas('sectors', [
            'name' => 'Brand New Campus Sector',
            'is_active' => true,
        ]);

        $listing = JobListing::query()->where('title', 'Front desk assistant role')->first();
        $this->assertNotNull($listing);
        $this->assertSame('Brand New Campus Sector', $listing->sector?->name);
    }

    public function test_existing_sector_id_does_not_create_duplicate(): void
    {
        [$officer, $employer] = $this->officerWithPartner();
        $sector = Sector::factory()->create(['name' => 'Hospitality', 'slug' => 'hospitality']);
        $before = Sector::query()->count();

        Livewire::actingAs($officer)
            ->test(JobForm::class)
            ->set('employer_id', $employer->id)
            ->set('title', 'Hotel floor runner')
            ->set('sector_id', $sector->id)
            ->set('employment_type', 'internship')
            ->set('is_unpaid', true)
            ->set('scheduled_hours_per_week', 8)
            ->set('work_days', ['thu', 'fri'])
            ->set('work_starts_at', '10:00')
            ->set('work_ends_at', '14:00')
            ->set('location', 'Harbour hotel')
            ->set('ends_on', now()->addMonth()->toDateString())
            ->set('description', str_repeat('Support guest services across floors with the team. ', 3))
            ->call('saveDraft')
            ->assertHasNoErrors();

        $this->assertSame($before, Sector::query()->count());
        $this->assertDatabaseHas('job_listings', [
            'title' => 'Hotel floor runner',
            'sector_id' => $sector->id,
        ]);
    }

    /**
     * @return array{0: User, 1: Employer}
     */
    protected function officerWithPartner(): array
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

        return [$officer, $employer];
    }
}
