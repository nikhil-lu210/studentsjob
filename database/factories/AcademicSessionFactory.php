<?php

namespace Database\Factories;

use App\Models\AcademicSession;
use App\Models\Institution;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AcademicSession>
 */
class AcademicSessionFactory extends Factory
{
    protected $model = AcademicSession::class;

    public function definition(): array
    {
        return [
            'institution_id' => Institution::factory(),
            'name' => fake()->unique()->words(2, true),
            'start_month' => 10,
            'end_month' => 1,
            'break_start_month' => 6,
            'break_end_month' => 9,
            'is_teaching' => true,
            'sort_order' => 0,
        ];
    }

    public function winter(): static
    {
        return $this->state(fn () => [
            'name' => 'Winter',
            'start_month' => 10,
            'end_month' => 1,
            'break_start_month' => 6,
            'break_end_month' => 9,
            'is_teaching' => true,
            'sort_order' => 0,
        ]);
    }

    public function spring(): static
    {
        return $this->state(fn () => [
            'name' => 'Spring',
            'start_month' => 2,
            'end_month' => 5,
            'break_start_month' => 6,
            'break_end_month' => 9,
            'is_teaching' => true,
            'sort_order' => 1,
        ]);
    }

    public function summer(): static
    {
        return $this->state(fn () => [
            'name' => 'Summer',
            'start_month' => 6,
            'end_month' => 9,
            'break_start_month' => null,
            'break_end_month' => null,
            'is_teaching' => false,
            'sort_order' => 2,
        ]);
    }
}
