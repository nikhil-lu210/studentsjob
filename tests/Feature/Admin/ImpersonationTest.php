<?php

namespace Tests\Feature\Admin;

use App\Enums\Role;
use App\Livewire\Admin\EmployerShow;
use App\Livewire\Admin\InstituteShow;
use App\Livewire\Admin\StudentShow;
use App\Models\Employer;
use App\Models\Institution;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Auth\Impersonation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class ImpersonationTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_confirms_then_signs_in_as_the_student_and_can_return(): void
    {
        RoleModel::findOrCreate(Role::Superadmin->value);
        RoleModel::findOrCreate(Role::Student->value);

        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);

        $student = User::factory()->create(['name' => 'Ada Student']);
        $student->assignRole(Role::Student->value);
        $profile = StudentProfile::factory()->create([
            'user_id' => $student->id,
            'institution_id' => null,
        ]);

        Livewire::actingAs($admin)
            ->test(StudentShow::class, ['profile' => $profile])
            ->assertSee('Login as Ada Student')
            ->set('impersonateOpen', true)
            ->assertSee('Are you sure you want to log in as Ada Student?');

        $this->actingAs($admin)
            ->post(route('admin.impersonate', $student))
            ->assertRedirect(route('student.overview'));

        $this->assertAuthenticatedAs($student);
        $this->assertSame($admin->id, session(Impersonation::SESSION_KEY));

        $this->get(route('student.onboarding'))
            ->assertSee('Logout & Go back to Superadmin');

        $this->post(route('logout'))
            ->assertRedirect(route('admin.overview'));

        $this->assertAuthenticatedAs($admin);
        $this->assertFalse(session()->has(Impersonation::SESSION_KEY));
    }

    public function test_superadmin_can_confirm_login_as_an_employer_and_an_institute_officer(): void
    {
        RoleModel::findOrCreate(Role::Superadmin->value);
        RoleModel::findOrCreate(Role::Employer->value);
        RoleModel::findOrCreate(Role::Institute->value);

        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);

        $employer = Employer::factory()->approved()->create();
        $employer->user->update(['name' => 'Harbour Contact']);

        $institution = Institution::factory()->create();
        $officer = User::factory()->create([
            'name' => 'Career Desk',
            'institution_id' => $institution->id,
        ]);
        $officer->assignRole(Role::Institute->value);

        Livewire::actingAs($admin)
            ->test(EmployerShow::class, ['employer' => $employer])
            ->assertSee('Login as Harbour Contact')
            ->set('impersonateOpen', true)
            ->assertSee('Are you sure you want to log in as Harbour Contact?');

        Livewire::actingAs($admin)
            ->test(InstituteShow::class, ['institution' => $institution])
            ->assertSee('Login as Career Desk')
            ->call('openImpersonate', $officer->id)
            ->assertSet('impersonateOpen', true)
            ->assertSee('Are you sure you want to log in as Career Desk?');

        $this->actingAs($admin)
            ->post(route('admin.impersonate', $employer->user))
            ->assertRedirect(route('employer.overview'));

        $this->assertAuthenticatedAs($employer->user);

        auth()->logout();
        session()->forget(Impersonation::SESSION_KEY);

        $this->actingAs($admin)
            ->post(route('admin.impersonate', $officer))
            ->assertRedirect(route('institute.overview'));

        $this->assertAuthenticatedAs($officer);
        $this->assertSame($admin->id, session(Impersonation::SESSION_KEY));
    }

    public function test_a_student_cannot_impersonate_and_a_superadmin_cannot_open_another_superadmin(): void
    {
        RoleModel::findOrCreate(Role::Superadmin->value);
        RoleModel::findOrCreate(Role::Student->value);

        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);
        $otherAdmin = User::factory()->create();
        $otherAdmin->assignRole(Role::Superadmin->value);
        $student = User::factory()->create();
        $student->assignRole(Role::Student->value);

        $this->actingAs($student)
            ->post(route('admin.impersonate', $admin))
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('admin.impersonate', $otherAdmin))
            ->assertForbidden();

        $this->assertAuthenticatedAs($admin);
    }

    public function test_superadmin_cannot_impersonate_a_suspended_account(): void
    {
        RoleModel::findOrCreate(Role::Superadmin->value);
        RoleModel::findOrCreate(Role::Student->value);

        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);
        $student = User::factory()->create(['banned_at' => now()]);
        $student->assignRole(Role::Student->value);

        $this->actingAs($admin)
            ->post(route('admin.impersonate', $student))
            ->assertSessionHasErrors('impersonate');

        $this->assertAuthenticatedAs($admin);
    }
}
