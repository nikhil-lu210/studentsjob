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

        $this->assertSame(5, Institution::query()->count());
        $this->assertDatabaseHas('institutions', [
            'slug' => 'nup',
            'domain' => 'nup.ac.cy',
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('institutions', [
            'slug' => 'ucy',
            'name' => 'University of Cyprus',
            'domain' => 'ucy.ac.cy',
        ]);
        $this->assertDatabaseHas('institutions', [
            'slug' => 'cut',
            'name' => 'Cyprus University of Technology',
            'domain' => 'cut.ac.cy',
        ]);
        $this->assertDatabaseHas('institutions', [
            'slug' => 'cda',
            'name' => 'CDA College',
            'domain' => 'cda.ac.cy',
        ]);
        $this->assertDatabaseHas('institutions', [
            'slug' => 'casa',
            'name' => 'Casa College',
            'domain' => 'casacollege.ac.cy',
        ]);
        $this->assertSame(1, Institution::query()->where('slug', 'ucy')->count());
        $this->assertSame(5, Institution::query()->registrableForSignup()->count());
    }

    public function test_institution_seeder_refuses_production(): void
    {
        $this->app['env'] = 'production';

        $this->app->make(InstitutionSeeder::class)->run();

        $this->assertSame(0, Institution::query()->count());
    }
}
