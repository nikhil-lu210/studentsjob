<?php

namespace Database\Factories;

use App\Enums\DocumentsStatus;
use App\Enums\StudentStatus;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentProfile>
 */
class StudentProfileFactory extends Factory
{
    protected $model = StudentProfile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'onboarding_step' => 1,
            'has_no_job_experience' => false,
            'max_weekly_hours' => 20,
        ];
    }

    public function incomplete(): static
    {
        return $this->state(fn () => [
            'profile_completed_at' => null,
            'documents_status' => null,
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn () => [
            'student_status' => StudentStatus::Eu,
            'student_id' => fake()->unique()->numerify('NUP####'),
            'house_address' => fake()->streetAddress(),
            'phone' => fake()->phoneNumber(),
            'secondary_phone' => fake()->phoneNumber(),
            'emergency_contact_name' => fake()->name(),
            'emergency_contact_phone' => fake()->phoneNumber(),
            'preferred_contact_method' => 'email',
            'profile_completed_at' => now(),
            'documents_status' => DocumentsStatus::Pending,
        ]);
    }

    public function documentsApproved(): static
    {
        return $this->completed()->state(fn () => [
            'documents_status' => DocumentsStatus::Approved,
            'documents_reviewed_at' => now(),
        ]);
    }

    public function documentsRejected(): static
    {
        return $this->completed()->state(fn () => [
            'documents_status' => DocumentsStatus::Rejected,
            'documents_rejection_reason' => 'Synthetic rejection for testing.',
        ]);
    }
}
