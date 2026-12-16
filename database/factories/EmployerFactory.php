<?php

namespace Database\Factories;

use App\Enums\EmployerApprovalStatus;
use App\Enums\Role;
use App\Models\Employer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Spatie\Permission\Models\Role as RoleModel;

/**
 * @extends Factory<Employer>
 */
class EmployerFactory extends Factory
{
    protected $model = Employer::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'company_name' => 'Harbour View Cafe',
            'registration_id' => 'CY-'.fake()->numerify('######'),
            'phone' => null,
            'approval_status' => EmployerApprovalStatus::Pending,
            'rejection_reason' => null,
            'reviewed_at' => null,
            'reviewed_by' => null,
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Employer $employer): void {
            RoleModel::findOrCreate(Role::Employer->value);
            $employer->user->assignRole(Role::Employer->value);
        });
    }

    public function approved(?User $reviewer = null): static
    {
        return $this->state(fn (): array => [
            'approval_status' => EmployerApprovalStatus::Approved,
            'rejection_reason' => null,
            'reviewed_at' => now(),
            'reviewed_by' => $reviewer?->id,
        ]);
    }

    public function rejected(string $reason = 'Incomplete company details.', ?User $reviewer = null): static
    {
        return $this->state(fn (): array => [
            'approval_status' => EmployerApprovalStatus::Rejected,
            'rejection_reason' => $reason,
            'reviewed_at' => now(),
            'reviewed_by' => $reviewer?->id,
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (): array => [
            'approval_status' => EmployerApprovalStatus::Pending,
            'rejection_reason' => null,
            'reviewed_at' => null,
            'reviewed_by' => null,
        ]);
    }
}
