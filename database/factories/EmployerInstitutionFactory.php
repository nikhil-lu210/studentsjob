<?php

namespace Database\Factories;

use App\Enums\EmployerInstitutionStatus;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EmployerInstitution>
 */
class EmployerInstitutionFactory extends Factory
{
    protected $model = EmployerInstitution::class;

    public function definition(): array
    {
        return [
            'employer_id' => Employer::factory(),
            'institution_id' => Institution::factory(),
            'status' => EmployerInstitutionStatus::Pending,
            'rejection_reason' => null,
            'responded_at' => null,
            'responded_by' => null,
        ];
    }

    public function accepted(): static
    {
        return $this->state(fn (): array => [
            'status' => EmployerInstitutionStatus::Accepted,
            'rejection_reason' => null,
            'responded_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (): array => [
            'status' => EmployerInstitutionStatus::Rejected,
            'rejection_reason' => 'Collaboration declined.',
            'responded_at' => now(),
        ]);
    }
}
