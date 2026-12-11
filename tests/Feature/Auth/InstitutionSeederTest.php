<?php

namespace Tests\Feature\Auth;

use App\Models\Institution;
use App\Models\InstitutionEmailDomain;
use Database\Seeders\InstitutionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstitutionSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_institution_seeder_is_idempotent_and_seeds_active_and_inactive_domains(): void
    {
        $this->seed(InstitutionSeeder::class);
        $this->seed(InstitutionSeeder::class);

        $this->assertSame(3, Institution::query()->count());
        $this->assertTrue(
            InstitutionEmailDomain::query()
                ->where('domain', 'harbour-uni.test')
                ->where('is_active', true)
                ->exists()
        );
        $this->assertTrue(
            InstitutionEmailDomain::query()
                ->where('domain', 'polytechnic.edu')
                ->where('is_active', true)
                ->whereHas('institution', fn ($query) => $query->where('slug', 'polytechnic-institute'))
                ->exists()
        );
        $this->assertTrue(
            InstitutionEmailDomain::query()
                ->where('domain', 'old.legacy-college.test')
                ->where('is_active', false)
                ->exists()
        );
        $this->assertSame(1, Institution::query()->where('slug', 'harbour-university')->count());
        $this->assertSame(2, Institution::query()->registrableForSignup()->count());
    }

    public function test_institution_seeder_refuses_production(): void
    {
        $this->app['env'] = 'production';

        $this->app->make(InstitutionSeeder::class)->run();

        $this->assertSame(0, Institution::query()->count());
        $this->assertSame(0, InstitutionEmailDomain::query()->count());
    }
}
