<?php

namespace Tests\Feature\Admin;

use App\Enums\Role;
use App\Livewire\Admin\Institutes;
use App\Livewire\Admin\Overview;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class AdminPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_dashboard_and_institutes_use_real_records(): void
    {
        RoleModel::findOrCreate(Role::Superadmin->value);

        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);
        Institution::factory()->create(['name' => 'Neapolis University Pafos', 'is_active' => true]);

        Livewire::actingAs($admin)
            ->test(Overview::class)
            ->assertSee('Dashboard')
            ->assertDontSee('KYB')
            ->assertDontSee('Global Network Command Center');

        Livewire::actingAs($admin)
            ->test(Institutes::class)
            ->assertSee('Neapolis University Pafos')
            ->assertDontSee('Institute node');

        $this->actingAs($admin)
            ->get(route('admin.overview'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertDontSee('Platform Governance');
    }
}
