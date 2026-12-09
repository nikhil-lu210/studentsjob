<?php

namespace Database\Seeders;

use App\Models\Sector;
use Illuminate\Database\Seeder;

class SectorSeeder extends Seeder
{
    /**
     * Idempotent sector catalogue. Safe in production (no synthetic vacancies).
     */
    public function run(): void
    {
        $sectors = [
            ['slug' => 'hospitality', 'name' => 'Hospitality', 'sort_order' => 10],
            ['slug' => 'retail', 'name' => 'Retail', 'sort_order' => 20],
            ['slug' => 'food_service', 'name' => 'Food service', 'sort_order' => 30],
        ];

        foreach ($sectors as $sector) {
            Sector::query()->updateOrCreate(
                ['slug' => $sector['slug']],
                [
                    'name' => $sector['name'],
                    'is_active' => true,
                    'sort_order' => $sector['sort_order'],
                ],
            );
        }
    }
}
