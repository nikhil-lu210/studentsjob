<?php

namespace Tests\Feature\Student;

use App\Enums\EmploymentType;
use App\Models\JobListing;
use App\Models\Sector;
use Database\Seeders\JobListingSeeder;
use Database\Seeders\SectorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobListingSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_sector_seeder_is_idempotent(): void
    {
        $this->seed(SectorSeeder::class);
        $this->seed(SectorSeeder::class);

        $this->assertGreaterThanOrEqual(15, Sector::query()->count());
        $this->assertTrue(Sector::query()->where('slug', 'hospitality')->exists());
        $this->assertTrue(Sector::query()->where('slug', 'retail')->exists());
        $this->assertTrue(Sector::query()->where('slug', 'food_service')->exists());
    }

    public function test_job_listing_seeder_is_idempotent_and_hands_named_scenarios(): void
    {
        $this->seed(JobListingSeeder::class);
        $this->seed(JobListingSeeder::class);

        $this->assertGreaterThanOrEqual(7, JobListing::query()->count());
        $this->assertTrue(JobListing::query()->where('scenario_key', 'unpaid-internship')->where('is_unpaid', true)->exists());
        $this->assertTrue(JobListing::query()->where('scenario_key', 'locked-full-time')->where('is_student_eligible', false)->exists());
        $this->assertTrue(JobListing::query()->where('scenario_key', 'locked-full-time')->where('sponsorship_offered', true)->exists());
        $this->assertTrue(JobListing::query()->where('scenario_key', 'sponsorship-eligible-part-time')->where('sponsorship_offered', true)->exists());
        $this->assertTrue(
            JobListing::query()
                ->where('scenario_key', 'eligible-full-time-retail')
                ->where('employment_type', EmploymentType::FullTime)
                ->where('is_student_eligible', true)
                ->exists()
        );
        $this->assertTrue(JobListing::query()->where('scenario_key', 'unpublished-draft')->where('is_published', false)->exists());
        $this->assertTrue(JobListing::query()->where('scenario_key', 'future-dated-scheduled')->where('is_published', true)->where('published_at', '>', now())->exists());
        $this->assertTrue(
            JobListing::query()
                ->where('scenario_key', 'ended-past-deadline')
                ->where('is_published', true)
                ->whereDate('ends_on', '<', now()->toDateString())
                ->exists()
        );
        $this->assertFalse(
            JobListing::query()
                ->openToStudents()
                ->where('scenario_key', 'ended-past-deadline')
                ->exists()
        );
        $this->assertTrue(Sector::query()->whereIn('slug', ['hospitality', 'retail', 'food_service'])->count() === 3);
        $this->assertSame(1, JobListing::query()->where('scenario_key', 'unpaid-internship')->count());
    }

    public function test_job_listing_seeder_refuses_production(): void
    {
        $this->app['env'] = 'production';

        $this->app->make(JobListingSeeder::class)->run();

        $this->assertSame(0, JobListing::query()->count());
    }

    public function test_sector_seeder_still_runs_in_production(): void
    {
        $this->app['env'] = 'production';

        $this->app->make(SectorSeeder::class)->run();

        $this->assertGreaterThanOrEqual(15, Sector::query()->count());
        $this->assertTrue(Sector::query()->where('slug', 'hospitality')->exists());
    }
}
