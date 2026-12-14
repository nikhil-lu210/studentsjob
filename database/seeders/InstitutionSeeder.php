<?php

namespace Database\Seeders;

use App\Models\Institution;
use Illuminate\Database\Seeder;

class InstitutionSeeder extends Seeder
{
    /**
     * Synthetic institutions for local/demo. Refuses production.
     */
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Refusing to seed institutions in production.');

            return;
        }

        Institution::query()->updateOrCreate(
            ['slug' => 'nup'],
            [
                'name' => 'Neapolis University Pafos',
                'domain' => 'nup.ac.cy',
                'is_active' => true,
                'support_email' => 'career@nup.ac.cy',
                'support_label' => 'the NUP Career Office',
            ],
        );

        Institution::query()->updateOrCreate(
            ['slug' => 'harbour-university'],
            [
                'name' => 'Harbour University',
                'domain' => 'harbour-uni.test',
                'is_active' => true,
                'support_email' => 'careers@harbour-uni.test',
                'support_label' => 'the Harbour careers office',
            ],
        );

        Institution::query()->updateOrCreate(
            ['slug' => 'polytechnic-institute'],
            [
                'name' => 'Polytechnic Institute',
                'domain' => 'polytechnic.edu',
                'is_active' => true,
                'support_email' => 'careers@polytechnic.edu',
                'support_label' => 'the careers office',
            ],
        );

        // Inactive institution with a known domain (gate shows support contact).
        Institution::query()->updateOrCreate(
            ['slug' => 'legacy-college'],
            [
                'name' => 'Legacy College',
                'domain' => 'old.legacy-college.test',
                'is_active' => false,
                'support_email' => 'help@legacy-college.test',
                'support_label' => 'Legacy student support',
            ],
        );
    }
}
