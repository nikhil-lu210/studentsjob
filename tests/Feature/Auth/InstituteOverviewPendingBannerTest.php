<?php

namespace Tests\Feature\Auth;

use App\Enums\Role;
use App\Models\Institution;
use App\Models\InstitutionEmailDomain;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class InstituteOverviewPendingBannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_inactive_institution_shows_pending_activation_banner_on_overview(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);

        $institution = Institution::factory()->inactive()->create([
            'name' => 'Pending Polytechnic',
        ]);
        InstitutionEmailDomain::factory()->for($institution)->inactive()->create();

        $user = User::factory()->create([
            'institution_id' => $institution->id,
        ]);
        $user->assignRole(Role::Institute->value);

        $this->actingAs($user)
            ->get(route('institute.overview'))
            ->assertOk()
            ->assertSee('WAITING FOR SUPER ADMIN ACTIVATION', false)
            ->assertSee('A Super Admin still needs to activate it', false)
            ->assertSee('Students cannot sign up with your email domain until then', false)
            ->assertSee('Pending Polytechnic', false);
    }
}
