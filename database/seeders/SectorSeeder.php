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
        foreach ($this->catalogue() as $sector) {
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

    /**
     * @return list<array{slug: string, name: string, sort_order: int}>
     */
    public function catalogue(): array
    {
        return [
            ['slug' => 'hospitality', 'name' => 'Hospitality', 'sort_order' => 10],
            ['slug' => 'retail', 'name' => 'Retail', 'sort_order' => 20],
            ['slug' => 'food_service', 'name' => 'Food service', 'sort_order' => 30],
            ['slug' => 'tourism', 'name' => 'Tourism', 'sort_order' => 40],
            ['slug' => 'events', 'name' => 'Events', 'sort_order' => 50],
            ['slug' => 'office_administration', 'name' => 'Office administration', 'sort_order' => 60],
            ['slug' => 'education_tutoring', 'name' => 'Education and tutoring', 'sort_order' => 70],
            ['slug' => 'customer_support', 'name' => 'Customer support', 'sort_order' => 80],
            ['slug' => 'warehouse_logistics', 'name' => 'Warehouse and logistics', 'sort_order' => 90],
            ['slug' => 'cleaning_facilities', 'name' => 'Cleaning and facilities', 'sort_order' => 100],
            ['slug' => 'healthcare_support', 'name' => 'Healthcare support', 'sort_order' => 110],
            ['slug' => 'it_digital', 'name' => 'IT and digital', 'sort_order' => 120],
            ['slug' => 'marketing_media', 'name' => 'Marketing and media', 'sort_order' => 130],
            ['slug' => 'accounting_support', 'name' => 'Accounting support', 'sort_order' => 140],
            ['slug' => 'delivery', 'name' => 'Delivery', 'sort_order' => 150],
            ['slug' => 'beauty_wellness', 'name' => 'Beauty and wellness', 'sort_order' => 160],
            ['slug' => 'childcare', 'name' => 'Childcare', 'sort_order' => 170],
            ['slug' => 'agriculture', 'name' => 'Agriculture', 'sort_order' => 180],
            ['slug' => 'translation', 'name' => 'Translation', 'sort_order' => 190],
            ['slug' => 'security', 'name' => 'Security', 'sort_order' => 200],
        ];
    }
}
