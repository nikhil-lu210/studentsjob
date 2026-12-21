<?php

namespace Tests\Feature;

use App\Enums\ComplianceCheckKey;
use App\Enums\StudentStatus;
use App\Models\ComplianceRule;
use App\Models\Sector;
use Database\Seeders\ComplianceRuleSeeder;
use Database\Seeders\SectorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SectorSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_shared_job_categories_include_more_than_the_original_three(): void
    {
        $this->seed(SectorSeeder::class);

        $this->assertGreaterThanOrEqual(15, Sector::query()->where('is_active', true)->count());
        $this->assertDatabaseHas('sectors', ['slug' => 'hospitality', 'name' => 'Hospitality', 'is_active' => true]);
        $this->assertDatabaseHas('sectors', ['slug' => 'retail', 'name' => 'Retail', 'is_active' => true]);
        $this->assertDatabaseHas('sectors', ['slug' => 'food_service', 'name' => 'Food service', 'is_active' => true]);
        $this->assertDatabaseHas('sectors', ['slug' => 'office_administration', 'is_active' => true]);
        $this->assertDatabaseHas('sectors', ['slug' => 'education_tutoring', 'is_active' => true]);
    }

    public function test_reseeding_adds_missing_sector_permission_rules_without_duplicating(): void
    {
        $this->seed(SectorSeeder::class);
        $this->seed(ComplianceRuleSeeder::class);

        $later = Sector::factory()->create([
            'slug' => 'campus-events',
            'name' => 'Campus events',
            'is_active' => true,
        ]);

        $this->seed(ComplianceRuleSeeder::class);
        $this->seed(ComplianceRuleSeeder::class);

        foreach (StudentStatus::cases() as $status) {
            $this->assertSame(1, ComplianceRule::query()
                ->where('check_key', ComplianceCheckKey::SectorPermission)
                ->where('student_status', $status)
                ->where('sector_id', $later->id)
                ->count());
        }
    }
}
