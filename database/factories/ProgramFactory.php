<?php

namespace Database\Factories;

use App\Models\DegreeType;
use App\Models\Institution;
use App\Models\Program;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Program>
 */
class ProgramFactory extends Factory
{
    protected $model = Program::class;

    public function definition(): array
    {
        return [
            'institution_id' => Institution::factory(),
            'degree_type_id' => DegreeType::factory(),
            'name' => fake()->unique()->words(3, true),
            'department_label' => fake()->optional()->word(),
            'teaching_semester_count' => 3,
            'is_active' => true,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (Program $program): void {
            if ($program->degree_type_id && ! $program->institution_id) {
                $degree = DegreeType::query()->find($program->degree_type_id);
                if ($degree) {
                    $program->institution_id = $degree->institution_id;
                }
            }
        })->afterCreating(function (Program $program): void {
            $degree = $program->degreeType;
            if ($degree && $program->institution_id !== $degree->institution_id) {
                $program->forceFill(['institution_id' => $degree->institution_id])->saveQuietly();
            }
        });
    }
}
