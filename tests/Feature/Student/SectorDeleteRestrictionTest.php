<?php

namespace Tests\Feature\Student;

use App\Models\JobListing;
use App\Models\Sector;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SectorDeleteRestrictionTest extends TestCase
{
    use RefreshDatabase;

    public function test_sector_with_listings_cannot_be_deleted_via_model(): void
    {
        $sector = Sector::factory()->create();
        JobListing::factory()->published()->create(['sector_id' => $sector->id]);

        $this->expectException(ValidationException::class);

        $sector->delete();
    }

    public function test_empty_sector_can_be_deleted(): void
    {
        $sector = Sector::factory()->create();

        $this->assertTrue($sector->delete());
        $this->assertDatabaseMissing('sectors', ['id' => $sector->id]);
    }

    public function test_database_restricts_sector_delete_when_listings_exist(): void
    {
        $sector = Sector::factory()->create();
        JobListing::factory()->published()->create(['sector_id' => $sector->id]);

        $this->expectException(QueryException::class);

        Sector::withoutEvents(fn () => $sector->delete());
    }
}
