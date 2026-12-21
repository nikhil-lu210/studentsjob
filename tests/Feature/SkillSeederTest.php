<?php

namespace Tests\Feature;

use App\Models\Skill;
use Database\Seeders\SkillSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SkillSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_shared_skills_list_has_at_least_fifty_active_skills(): void
    {
        $this->seed(SkillSeeder::class);

        $this->assertGreaterThanOrEqual(50, Skill::query()->where('active', true)->count());
        $this->assertDatabaseHas('skills', ['name' => 'Microsoft Excel', 'active' => true]);
        $this->assertDatabaseHas('skills', ['name' => 'Customer service', 'active' => true]);
    }
}
