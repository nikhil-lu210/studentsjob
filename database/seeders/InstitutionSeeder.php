<?php

namespace Database\Seeders;

use App\Models\Institution;
use Illuminate\Database\Seeder;

class InstitutionSeeder extends Seeder
{
    /**
     * Five Cyprus institutes: three universities and two colleges.
     */
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Refusing to seed institutions in production.');

            return;
        }

        foreach ($this->institutes() as $institute) {
            Institution::query()->updateOrCreate(
                ['slug' => $institute['slug']],
                [
                    'name' => $institute['name'],
                    'domain' => $institute['domain'],
                    'is_active' => true,
                    'support_email' => 'career@'.$institute['domain'],
                    'support_label' => $institute['support_label'],
                ],
            );
        }
    }

    /**
     * @return list<array{slug: string, name: string, domain: string, support_label: string}>
     */
    public function institutes(): array
    {
        return [
            [
                'slug' => 'nup',
                'name' => 'Neapolis University Pafos',
                'domain' => 'nup.ac.cy',
                'support_label' => 'the NUP Career Office',
            ],
            [
                'slug' => 'ucy',
                'name' => 'University of Cyprus',
                'domain' => 'ucy.ac.cy',
                'support_label' => 'the UCY Career Office',
            ],
            [
                'slug' => 'cut',
                'name' => 'Cyprus University of Technology',
                'domain' => 'cut.ac.cy',
                'support_label' => 'the CUT Career Office',
            ],
            [
                'slug' => 'cda',
                'name' => 'CDA College',
                'domain' => 'cda.ac.cy',
                'support_label' => 'the CDA Career Office',
            ],
            [
                'slug' => 'casa',
                'name' => 'Casa College',
                'domain' => 'casacollege.ac.cy',
                'support_label' => 'the Casa Career Office',
            ],
        ];
    }
}
