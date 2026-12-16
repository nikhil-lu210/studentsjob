<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Customer service',
            'Microsoft Excel',
            'English',
            'Greek',
            'Food hygiene',
            'Cash handling',
            'Social media',
            'First aid',
        ] as $name) {
            Skill::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'active' => true],
            );
        }
    }
}
