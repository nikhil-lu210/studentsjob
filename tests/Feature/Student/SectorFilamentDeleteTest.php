<?php

namespace Tests\Feature\Student;

use App\Enums\Role;
use App\Filament\Resources\Sectors\Pages\ManageSectors;
use App\Models\JobListing;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class SectorFilamentDeleteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RoleModel::findOrCreate(Role::Superadmin->value);
    }

    public function test_filament_delete_shows_plain_message_when_sector_has_listings(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::Superadmin->value);

        $sector = Sector::factory()->create(['name' => 'Busy sector']);
        JobListing::factory()->published()->create(['sector_id' => $sector->id]);

        $this->actingAs($user);

        Livewire::actingAs($user)
            ->test(ManageSectors::class)
            ->callTableAction('delete', $sector)
            ->assertNotified('This sector still has job listings. Move or remove those listings first.');

        $this->assertDatabaseHas('sectors', ['id' => $sector->id]);
    }
}
