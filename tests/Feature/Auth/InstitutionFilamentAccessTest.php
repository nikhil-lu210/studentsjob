<?php

namespace Tests\Feature\Auth;

use App\Enums\Role;
use App\Filament\Resources\Institutions\InstitutionResource;
use App\Filament\Resources\Institutions\Pages\CreateInstitution;
use App\Filament\Resources\Institutions\Pages\EditInstitution;
use App\Filament\Resources\Institutions\RelationManagers\EmailDomainsRelationManager;
use App\Models\Institution;
use App\Models\InstitutionEmailDomain;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class InstitutionFilamentAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([Role::Student, Role::Institute, Role::Superadmin] as $role) {
            RoleModel::findOrCreate($role->value);
        }
    }

    public function test_superadmin_can_open_institutions_index(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::Superadmin->value);

        $this->actingAs($user)
            ->get(InstitutionResource::getUrl('index'))
            ->assertOk();
    }

    public function test_institute_staff_cannot_open_institutions_resource(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::Institute->value);

        $this->actingAs($user)
            ->get(InstitutionResource::getUrl('index'))
            ->assertForbidden();
    }

    public function test_superadmin_can_create_institution_via_filament(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::Superadmin->value);

        $this->actingAs($user);

        Livewire::actingAs($user)
            ->test(CreateInstitution::class)
            ->fillForm([
                'name' => 'Coastal Polytechnic',
                'slug' => 'coastal-polytechnic',
                'is_active' => true,
                'support_email' => 'careers@coastal.test',
                'support_label' => 'Coastal careers',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('institutions', [
            'slug' => 'coastal-polytechnic',
            'support_email' => 'careers@coastal.test',
        ]);
    }

    public function test_superadmin_can_add_email_domain_on_institution(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::Superadmin->value);
        $institution = Institution::factory()->create();

        $this->actingAs($user);

        Livewire::actingAs($user)
            ->test(EmailDomainsRelationManager::class, [
                'ownerRecord' => $institution,
                'pageClass' => EditInstitution::class,
            ])
            ->callTableAction('create', data: [
                'domain' => 'Coastal.Test.',
                'is_active' => true,
            ])
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('institution_email_domains', [
            'institution_id' => $institution->id,
            'domain' => 'coastal.test',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('activity_log', [
            'subject_type' => InstitutionEmailDomain::class,
            'causer_id' => $user->id,
            'event' => 'created',
        ]);
    }

    public function test_institution_changes_are_activity_logged(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::Superadmin->value);
        $this->actingAs($user);

        $institution = Institution::factory()->create(['name' => 'Old Name']);
        $institution->update(['name' => 'New Name']);
        $institution->delete();

        $this->assertDatabaseHas('activity_log', [
            'subject_type' => Institution::class,
            'causer_id' => $user->id,
            'event' => 'updated',
        ]);
        $this->assertDatabaseHas('activity_log', [
            'subject_type' => Institution::class,
            'causer_id' => $user->id,
            'event' => 'deleted',
        ]);
    }
}
