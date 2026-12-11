<?php

namespace Database\Factories;

use App\Enums\IntakeSemesterKind;
use App\Models\Intake;
use App\Models\IntakeSemester;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<IntakeSemester>
 */
class IntakeSemesterFactory extends Factory
{
    protected $model = IntakeSemester::class;

    public function definition(): array
    {
        $starts = now()->toDateString();

        return [
            'intake_id' => Intake::factory(),
            'label' => 'Semester '.fake()->unique()->numberBetween(1, 99),
            'kind' => IntakeSemesterKind::Teaching,
            'starts_on' => $starts,
            'ends_on' => now()->addMonths(3)->toDateString(),
            'sort_order' => 0,
        ];
    }
}
