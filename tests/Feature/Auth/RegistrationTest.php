<?php

namespace Tests\Feature\Auth;

use App\Models\Institution;
use App\Models\InstitutionEmailDomain;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Features;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->skipUnlessFortifyHas(Features::registration());
    }

    protected function validStudentPayload(Institution $institution, array $overrides = []): array
    {
        return array_merge([
            'role' => 'student',
            'name' => 'John Doe',
            'institution_id' => $institution->id,
            'student_id' => 'STU-REG-1',
            'email_local' => 'test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ], $overrides);
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk();
    }

    public function test_new_users_can_register(): void
    {
        $institution = Institution::factory()->create(['is_active' => true]);
        InstitutionEmailDomain::factory()->create([
            'institution_id' => $institution->id,
            'domain' => 'polytechnic.edu',
            'is_active' => true,
        ]);

        $response = $this->post(route('register.store'), $this->validStudentPayload($institution));

        $response->assertSessionHasNoErrors()
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticated();
    }
}
