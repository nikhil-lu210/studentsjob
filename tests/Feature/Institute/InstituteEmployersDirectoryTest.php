<?php

namespace Tests\Feature\Institute;

use App\Enums\EmployerApprovalStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Livewire\Institute\Employers;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
