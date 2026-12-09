<?php

namespace Database\Factories;

use App\Models\Institution;
use App\Models\InstitutionEmailDomain;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InstitutionEmailDomain>
 */
class InstitutionEmailDomainFactory extends Factory
{
    protected $model = InstitutionEmailDomain::class;

    public function definition(): array
    {
        return [
            'institution_id' => Institution::factory(),
            'domain' => fake()->unique()->domainName(),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (): array => ['is_active' => false]);
    }
}
