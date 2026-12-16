<?php

namespace Database\Factories;

use App\Models\DegreeType;
use App\Models\Institution;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DegreeType>
 */
class DegreeTypeFactory extends Factory
{
    protected $model = DegreeType::class;

    public function definition(): array
    {
        return [
            'institution_id' => Institution::factory(),
            'name' => fake()->randomElement(['BSc', 'MSc', 'PhD', 'Diploma']).' '.fake()->unique()->numerify('##'),
            'sort_order' => fake()->numberBetween(0, 20),
        ];
    }
}
