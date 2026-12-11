<?php

namespace Tests\Feature\Auth;

use App\Actions\Institution\UpdateInstitutionDomain;
use App\Enums\Role;
use App\Filament\Resources\Institutions\InstitutionResource;
use App\Filament\Resources\Institutions\Pages\CreateInstitution;
use App\Filament\Resources\Institutions\Pages\EditInstitution;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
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
                'domain' => 'Coastal.Test.',
                'is_active' => true,
                'support_email' => 'careers@coastal.test',
                'support_label' => 'Coastal careers',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('institutions', [
            'slug' => 'coastal-polytechnic',
            'domain' => 'coastal.test',
            'support_email' => 'careers@coastal.test',
        ]);
    }

    public function test_superadmin_domain_change_rewrites_matching_institute_emails(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);
        $this->actingAs($admin);

        $institution = Institution::factory()->create([
            'domain' => 'old-campus.test',
        ]);

        $student = User::factory()->create([
            'institution_id' => $institution->id,
            'email' => 'alex@old-campus.test',
        ]);
        $staff = User::factory()->create([
            'institution_id' => $institution->id,
            'email' => 'career@old-campus.test',
        ]);
        $outsider = User::factory()->create([
            'institution_id' => $institution->id,
            'email' => 'guest@gmail.com',
        ]);

        $updated = app(UpdateInstitutionDomain::class)($institution, 'New-Campus.Test.');

        $this->assertSame(2, $updated);
        $this->assertSame('new-campus.test', $institution->fresh()->domain);
        $this->assertSame('alex@new-campus.test', $student->fresh()->email);
        $this->assertSame('career@new-campus.test', $staff->fresh()->email);
        $this->assertSame('guest@gmail.com', $outsider->fresh()->email);

        $this->assertDatabaseHas('activity_log', [
            'subject_type' => Institution::class,
            'subject_id' => $institution->id,
            'event' => 'domain_updated',
            'causer_id' => $admin->id,
        ]);
    }

    public function test_domain_change_aborts_when_rewritten_email_collides(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);
        $this->actingAs($admin);

        $institution = Institution::factory()->create([
            'domain' => 'old-campus.test',
        ]);

        User::factory()->create([
            'institution_id' => $institution->id,
            'email' => 'alex@old-campus.test',
        ]);
        User::factory()->create([
            'email' => 'alex@new-campus.test',
        ]);

        try {
            app(UpdateInstitutionDomain::class)($institution, 'new-campus.test');
            $this->fail('Expected collision ValidationException.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('domain', $exception->errors());
        }

        $this->assertSame('old-campus.test', $institution->fresh()->domain);
        $this->assertDatabaseHas('users', [
            'institution_id' => $institution->id,
            'email' => 'alex@old-campus.test',
        ]);
    }

    public function test_superadmin_can_edit_institution_domain_via_filament(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::Superadmin->value);
        $institution = Institution::factory()->create([
            'domain' => 'old-campus.test',
            'name' => 'Campus Uni',
        ]);
        $member = User::factory()->create([
            'institution_id' => $institution->id,
            'email' => 'alex@old-campus.test',
        ]);

        $this->actingAs($user);

        Livewire::actingAs($user)
            ->test(EditInstitution::class, ['record' => $institution->getRouteKey()])
            ->fillForm([
                'name' => 'Campus Uni',
                'slug' => $institution->slug,
                'domain' => 'new-campus.test',
                'is_active' => true,
                'support_email' => $institution->support_email,
                'support_label' => $institution->support_label,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('new-campus.test', $institution->fresh()->domain);
        $this->assertSame('alex@new-campus.test', $member->fresh()->email);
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
