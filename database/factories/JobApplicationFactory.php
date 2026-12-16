<?php

namespace Database\Factories;

use App\Enums\ApplicationStatus;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JobApplication>
 */
class JobApplicationFactory extends Factory
{
    protected $model = JobApplication::class;

    public function definition(): array
    {
        return [
            'student_profile_id' => StudentProfile::factory()->documentsApproved(),
            'job_listing_id' => JobListing::factory()->published(),
            'status' => ApplicationStatus::Submitted,
            'note' => 'I can work weekend evenings.',
            'rejection_reason' => null,
            'offered_hours_per_week' => null,
            'offer_starts_on' => null,
            'internship_awaiting_confirmation' => false,
            'viewed_at' => null,
            'offered_at' => null,
            'decided_at' => null,
        ];
    }

    public function offered(int $hours = 10): static
    {
        return $this->state(fn (): array => [
            'status' => ApplicationStatus::Offered,
            'offered_hours_per_week' => $hours,
            'offer_starts_on' => now()->addWeek()->toDateString(),
            'offered_at' => now(),
        ]);
    }

    public function accepted(int $hours = 10, bool $awaitingInternship = false): static
    {
        return $this->state(fn (): array => [
            'status' => ApplicationStatus::Accepted,
            'offered_hours_per_week' => $hours,
            'offer_starts_on' => now()->addWeek()->toDateString(),
            'offered_at' => now()->subDay(),
            'decided_at' => now(),
            'internship_awaiting_confirmation' => $awaitingInternship,
        ]);
    }
}
