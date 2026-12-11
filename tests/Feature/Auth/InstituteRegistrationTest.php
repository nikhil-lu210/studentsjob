<?php

namespace Tests\Feature\Auth;

use App\Models\Institution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Features;
use Tests\TestCase;

class InstituteRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->skipUnlessFortifyHas(Features::registration());
    }

    protected function validPayload(array $overrides = []): array
    {
        return array_merge([
            'role' => 'institute',
            'name' => 'Dr. Elena Vance',
            'institution_name' => 'Neapolis University Pafos',
            'domain' => 'nup.ac.cy',
            'email_local' => 'career',
            'password' => 'VerifiedPass2026!',
            'password_confirmation' => 'VerifiedPass2026!',
        ], $overrides);
    }

    public function test_institute_can_register_with_unique_domain_and_grouped_email(): void
    {
        $response = $this->post(route('register.store'), $this->validPayload());

        $response->assertSessionHasNoErrors();
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'career@nup.ac.cy')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('institute'));

        $institution = Institution::query()->where('name', 'Neapolis University Pafos')->first();
        $this->assertNotNull($institution);
        $this->assertFalse($institution->is_active);
        $this->assertSame('nup.ac.cy', $institution->domain);
        $this->assertSame($institution->id, $user->institution_id);
        $this->assertSame('career@nup.ac.cy', $institution->support_email);

        $this->assertSame(0, Institution::query()->registrableForSignup()->whereKey($institution->id)->count());
    }

    public function test_institute_register_rejects_duplicate_domain(): void
    {
        Institution::factory()->create([
            'is_active' => true,
            'domain' => 'nup.ac.cy',
        ]);

        $response = $this->from(route('register'))->post(
            route('register.store'),
            $this->validPayload(),
        );

        $response->assertSessionHasErrors('domain');
        $this->assertGuest();
    }

    public function test_institute_register_ignores_client_email_host(): void
    {
        $response = $this->post(route('register.store'), $this->validPayload([
            'email' => 'career@gmail.com',
            'email_local' => 'career',
            'domain' => 'nup.ac.cy',
        ]));

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', ['email' => 'career@nup.ac.cy']);
    }

    public function test_institute_register_rejects_free_mail_domain(): void
    {
        $response = $this->from(route('register'))->post(
            route('register.store'),
            $this->validPayload(['domain' => 'gmail.com', 'email_local' => 'career']),
        );

        $response->assertSessionHasErrors('domain');
        $this->assertGuest();
    }

    public function test_activating_institution_makes_it_registrable_for_students(): void
    {
        $this->post(route('register.store'), $this->validPayload());
        $institution = Institution::query()->where('name', 'Neapolis University Pafos')->firstOrFail();

        $this->assertSame(0, Institution::query()->registrableForSignup()->whereKey($institution->id)->count());

        $institution->update(['is_active' => true]);

        $this->assertSame(1, Institution::query()->registrableForSignup()->whereKey($institution->id)->count());
    }
}
