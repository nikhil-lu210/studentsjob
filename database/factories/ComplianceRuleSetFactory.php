<?php

namespace Database\Factories;

use App\Models\ComplianceRuleSet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ComplianceRuleSet>
 */
class ComplianceRuleSetFactory extends Factory
{
    protected $model = ComplianceRuleSet::class;

    public function definition(): array
    {
        return [
            'version' => 'v'.fake()->unique()->numerify('####'),
            'label' => 'Prototype compliance pack',
            'effective_from' => now()->subMonth()->toDateString(),
            'effective_to' => null,
            'is_active' => true,
            'notes' => 'Prototype reading of the rules — not legal advice.',
        ];
    }
}
