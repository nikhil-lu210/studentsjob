<?php

namespace Tests\Feature\Auth;

use App\Models\Institution;
use Database\Seeders\InstitutionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstitutionSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_institution_seeder_is_idempotent_and_seeds_domains_on_institutions(): void
    {
        $this->seed(InstitutionSeeder::class);
        $this->seed(InstitutionSeeder::class);

        $this->assertSame(3, Institution::query()->count());
        $this->assertDatabaseHas('institutions', [
            'slug' => 'harbour-university',
            'domain' => 'harbour-uni.test',
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('institutions', [
            'slug' => 'polytechnic-institute',
            'domain' => 'polytechnic.edu',
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('institutions', [
            'slug' => 'legacy-college',
            'domain' => 'old.legacy-college.test',
            'is_active' => false,
        ]);
        $this->assertSame(1, Institution::query()->where('slug', 'harbour-university')->count());
        $this->assertSame(2, Institution::query()->registrableForSignup()->count());
    }

    public function test_institution_seeder_refuses_production(): void
    {
        $this->app['env'] = 'production';

        $this->app->make(InstitutionSeeder::class)->run();

        $this->assertSame(0, Institution::query()->count());
    }
}
