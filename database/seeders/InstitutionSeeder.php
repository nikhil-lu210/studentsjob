<?php

namespace Database\Seeders;

use App\Models\Institution;
use App\Models\InstitutionEmailDomain;
use Illuminate\Database\Seeder;

class InstitutionSeeder extends Seeder
{
    /**
     * Synthetic institutions + domains for local/demo. Refuses production.
     */
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Refusing to seed institutions in production.');

            return;
        }

        $harbour = Institution::query()->updateOrCreate(
            ['slug' => 'harbour-university'],
            [
                'name' => 'Harbour University',
                'is_active' => true,
                'support_email' => 'careers@harbour-uni.test',
                'support_label' => 'the Harbour careers office',
            ],
        );

        // One active domain per institute (register dropdown requires exactly one).
        InstitutionEmailDomain::query()->updateOrCreate(
            ['domain' => 'harbour-uni.test'],
            [
                'institution_id' => $harbour->id,
                'is_active' => true,
            ],
        );

        $polytechnic = Institution::query()->updateOrCreate(
            ['slug' => 'polytechnic-institute'],
            [
                'name' => 'Polytechnic Institute',
                'is_active' => true,
                'support_email' => 'careers@polytechnic.edu',
                'support_label' => 'the careers office',
            ],
        );

        InstitutionEmailDomain::query()->updateOrCreate(
            ['domain' => 'polytechnic.edu'],
            [
                'institution_id' => $polytechnic->id,
                'is_active' => true,
            ],
        );

        $legacy = Institution::query()->updateOrCreate(
            ['slug' => 'legacy-college'],
            [
                'name' => 'Legacy College',
                'is_active' => true,
                'support_email' => 'help@legacy-college.test',
                'support_label' => 'Legacy student support',
            ],
        );

        InstitutionEmailDomain::query()->updateOrCreate(
            ['domain' => 'old.legacy-college.test'],
            [
                'institution_id' => $legacy->id,
                'is_active' => false,
            ],
        );
    }
}
