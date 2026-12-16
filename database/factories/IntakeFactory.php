<?php

namespace Database\Factories;

use App\Models\Intake;
use App\Models\Program;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Intake>
 */
class IntakeFactory extends Factory
{
    protected $model = Intake::class;

    public function definition(): array
    {
        return [
            'program_id' => Program::factory(),
            'label' => fake()->randomElement(['Oct', 'Feb', 'Sep']).' '.fake()->year(),
            'starts_on' => fake()->optional()->date(),
            'is_open' => true,
        ];
    }
}
