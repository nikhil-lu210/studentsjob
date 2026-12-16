<?php

namespace Database\Factories;

use App\Models\AcademicTerm;
use App\Models\Institution;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AcademicTerm>
 */
class AcademicTermFactory extends Factory
{
    protected $model = AcademicTerm::class;

    public function definition(): array
    {
        return [
            'institution_id' => Institution::factory(),
            'name' => 'Autumn 2026',
            'starts_on' => '2026-09-01',
            'ends_on' => '2027-01-31',
            'is_active' => true,
        ];
    }
}
