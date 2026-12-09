<?php

namespace Tests\Feature\Student;

use App\Enums\EmploymentType;
use App\Enums\PayPeriod;
use App\Models\JobListing;
use App\Models\Sector;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\SectorSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class DatabaseSeederPayRulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_keeps_model_events_enabled(): void
    {
        $uses = class_uses_recursive(DatabaseSeeder::class);

        $this->assertNotContains(WithoutModelEvents::class, $uses);
    }

    public function test_database_seeder_runs_with_pay_rules_active(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertGreaterThan(0, JobListing::query()->count());
        $this->assertTrue(
            JobListing::query()->where('scenario_key', 'harbour-cafe-part-time')->exists()
        );
    }

    public function test_broken_listing_seeded_through_database_seeder_call_is_rejected(): void
    {
        $this->seed(SectorSeeder::class);

        $brokenSeeder = new class extends Seeder
        {
            public function run(): void
            {
                $sector = Sector::query()->where('slug', 'hospitality')->firstOrFail();

                JobListing::query()->create([
                    'sector_id' => $sector->id,
                    'title' => 'Broken zero-pay role',
                    'company_name' => 'Bad Seed Co',
                    'location' => 'Test',
                    'employment_type' => EmploymentType::PartTime,
                    'sponsorship_offered' => false,
                    'is_unpaid' => false,
                    'is_student_eligible' => true,
                    'is_recommended' => false,
                    'is_published' => true,
                    'published_at' => now()->subDay(),
                    'summary' => 'Broken',
                    'description' => 'Broken',
                    'responsibilities' => ['x'],
                    'requirements' => ['y'],
                    'pay_min' => 0,
                    'pay_max' => 5,
                    'currency' => 'EUR',
                    'pay_period' => PayPeriod::Hourly,
                    'scheduled_hours_per_week' => 10,
                    'scenario_key' => 'broken-zero-pay',
                ]);
            }
        };

        $parent = new class($brokenSeeder) extends DatabaseSeeder
        {
            public function __construct(private Seeder $broken) {}

            public function run(): void
            {
                $this->broken->run();
            }
        };

        $this->expectException(ValidationException::class);
        $parent->run();
    }
}
