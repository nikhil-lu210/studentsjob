<?php

namespace Database\Factories;

use App\Enums\EmploymentType;
use App\Enums\JobListingLifecycleStatus;
use App\Enums\PayPeriod;
use App\Models\JobListing;
use App\Models\Sector;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JobListing>
 */
class JobListingFactory extends Factory
{
    protected $model = JobListing::class;

    public function definition(): array
    {
        return [
            'employer_id' => null,
            'lifecycle_status' => JobListingLifecycleStatus::Published,
            'sector_id' => Sector::factory(),
            'title' => 'Front of house attendant',
            'company_name' => 'Harbour View Cafe',
            'location' => 'Paphos harbour',
            'employment_type' => EmploymentType::PartTime,
            'sponsorship_offered' => false,
            'is_unpaid' => false,
            'is_student_eligible' => true,
            'is_recommended' => false,
            'is_published' => true,
            'published_at' => now()->subDay(),
            'summary' => 'Help guests during evening service.',
            'description' => 'Greet guests, take orders, and keep the floor tidy during busy shifts.',
            'responsibilities' => ['Welcome guests', 'Take simple orders'],
            'requirements' => ['Friendly manner', 'Able to stand for shifts'],
            'pay_min' => 8.00,
            'pay_max' => 10.00,
            'currency' => 'EUR',
            'pay_period' => PayPeriod::Hourly,
            'scheduled_hours_per_week' => 15,
            'work_days' => ['mon', 'tue', 'wed', 'thu', 'fri'],
            'work_starts_at' => '09:00',
            'work_ends_at' => '17:00',
            'starts_on' => now()->toDateString(),
            'ends_on' => null,
            'scenario_key' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (): array => [
            'lifecycle_status' => JobListingLifecycleStatus::Published,
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);
    }

    public function unpublished(): static
    {
        return $this->state(fn (): array => [
            'lifecycle_status' => JobListingLifecycleStatus::Draft,
            'is_published' => false,
            'published_at' => null,
        ]);
    }

    public function draft(): static
    {
        return $this->unpublished();
    }

    public function paused(): static
    {
        return $this->state(fn (): array => [
            'lifecycle_status' => JobListingLifecycleStatus::Paused,
            'is_published' => false,
        ]);
    }

    public function closed(): static
    {
        return $this->state(fn (): array => [
            'lifecycle_status' => JobListingLifecycleStatus::Closed,
            'is_published' => false,
        ]);
    }

    public function unpaidInternship(): static
    {
        return $this->state(fn (): array => [
            'title' => 'Kitchen internship (unpaid)',
            'employment_type' => EmploymentType::Internship,
            'is_unpaid' => true,
            'pay_min' => null,
            'pay_max' => null,
            'pay_period' => null,
            'scheduled_hours_per_week' => 20,
        ]);
    }

    public function ineligible(): static
    {
        return $this->state(fn (): array => [
            'is_student_eligible' => false,
            'employment_type' => EmploymentType::FullTime,
            'sponsorship_offered' => true,
            'title' => 'Full-time hotel supervisor',
        ]);
    }

    public function recommended(): static
    {
        return $this->state(fn (): array => [
            'is_recommended' => true,
            'is_student_eligible' => true,
        ]);
    }

    public function ended(): static
    {
        return $this->state(fn (): array => [
            'is_published' => true,
            'published_at' => now()->subWeeks(2),
            'ends_on' => now()->subDay()->toDateString(),
        ]);
    }
}
