<?php

namespace Tests\Feature\Jobs;

use App\Models\Sector;
use App\Support\Jobs\ResolveSectorSelection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ResolveSectorSelectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_numeric_id_returns_active_sector(): void
    {
        $sector = Sector::factory()->create(['name' => 'Hospitality', 'is_active' => true]);

        $resolved = app(ResolveSectorSelection::class)->handle($sector->id);

        $this->assertTrue($resolved->is($sector));
    }

    public function test_new_name_creates_active_sector_with_slug(): void
    {
        $resolved = app(ResolveSectorSelection::class)->handle('Campus Events');

        $this->assertDatabaseHas('sectors', [
            'id' => $resolved->id,
            'name' => 'Campus Events',
            'slug' => 'campus-events',
            'is_active' => true,
        ]);
    }

    public function test_existing_name_is_case_insensitive_and_does_not_duplicate(): void
    {
        $sector = Sector::factory()->create(['name' => 'Retail', 'slug' => 'retail']);

        $resolved = app(ResolveSectorSelection::class)->handle('retail');

        $this->assertTrue($resolved->is($sector));
        $this->assertSame(1, Sector::query()->whereRaw('LOWER(name) = ?', ['retail'])->count());
    }

    public function test_empty_selection_fails_validation(): void
    {
        $this->expectException(ValidationException::class);

        app(ResolveSectorSelection::class)->handle(null);
    }
}
