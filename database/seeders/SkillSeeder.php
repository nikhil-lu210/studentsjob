<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->names() as $name) {
            Skill::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'active' => true],
            );
        }
    }

    /**
     * @return list<string>
     */
    public function names(): array
    {
        return [
            'Customer service',
            'Microsoft Excel',
            'English',
            'Greek',
            'Food hygiene',
            'Cash handling',
            'Social media',
            'First aid',
            'Microsoft Word',
            'Microsoft PowerPoint',
            'Microsoft Outlook',
            'Data entry',
            'Typing',
            'Communication',
            'Teamwork',
            'Time management',
            'Problem solving',
            'Attention to detail',
            'Multitasking',
            'Conflict resolution',
            'Sales',
            'Upselling',
            'Barista skills',
            'Waiting tables',
            'Housekeeping',
            'Kitchen assistant',
            'Food preparation',
            'Cooking',
            'Baking',
            'Inventory management',
            'Stocktaking',
            'Reception',
            'Front desk',
            'Phone handling',
            'Email communication',
            'Filing',
            'Bookkeeping',
            'Accounting basics',
            'Childcare',
            'Tutoring',
            'Driving',
            'Warehouse work',
            'Cleaning',
            'Event support',
            'Photography',
            'Graphic design',
            'Content writing',
            'Translation',
            'German',
            'French',
            'Russian',
            'Basic IT support',
            'Point of sale systems',
            'Reservations',
            'Retail',
            'Merchandising',
            'Health and safety',
            'HACCP',
        ];
    }
}
