<?php

namespace Tests\Feature\Auth;

use App\Models\Institution;
use App\Models\InstitutionEmailDomain;
use App\Models\User;
use App\Support\Auth\UniversityEmailGate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Laravel\Fortify\Features;
use Tests\TestCase;

class UniversityEmailRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->skipUnlessFortifyHas(Features::registration());

        config([
            'registration.support_email' => 'help@campus.example',
            'registration.support_label' => 'the careers office',
        ]);
    }

    protected function approveDomain(string $domain, array $institutionOverrides = []): InstitutionEmailDomain
    {
        $institution = Institution::factory()->create(array_merge([
            'is_active' => true,
        ], $institutionOverrides));

        return InstitutionEmailDomain::factory()->create([
            'institution_id' => $institution->id,
            'domain' => $domain,
            'is_active' => true,
        ]);
    }

    public function test_gate_normalizes_capitals_spaces_and_trailing_dot(): void
    {
        $this->approveDomain('polytechnic.edu');
        $gate = app(UniversityEmailGate::class);

        $evaluation = $gate->evaluate('  Alex.Mercer@Polytechnic.EDU.  ');

        $this->assertTrue($evaluation->approved);
        $this->assertSame('alex.mercer@polytechnic.edu', $evaluation->normalizedEmail);
    }

    public function test_gate_rejects_suffix_host_that_contains_approved_domain(): void
    {
        $this->approveDomain('nup.ac.cy');
        $gate = app(UniversityEmailGate::class);

        $evaluation = $gate->evaluate('alex@nup.ac.cy.example.com');

        $this->assertFalse($evaluation->approved);
        $this->assertSame($gate->defaultRejectionMessage(), $evaluation->message);
    }

    public function test_gate_allows_plus_addressing_on_exact_host(): void
    {
        $this->approveDomain('polytechnic.edu');
        $gate = app(UniversityEmailGate::class);

        $evaluation = $gate->evaluate('alex.mercer+campus@polytechnic.edu');

        $this->assertTrue($evaluation->approved);
        $this->assertSame('alex.mercer+campus@polytechnic.edu', $evaluation->normalizedEmail);
    }

    public function test_gate_rejects_unicode_lookalike_with_default_message(): void
    {
        $this->approveDomain('polytechnic.edu');
        $gate = app(UniversityEmailGate::class);

        // Cyrillic 'а' lookalike in the local-looking domain label position
        $evaluation = $gate->evaluate('alex@рolytechnic.edu');

        $this->assertFalse($evaluation->approved);
        $this->assertSame($gate->defaultRejectionMessage(), $evaluation->message);
    }

    public function test_inactive_domain_uses_institution_support_contact(): void
    {
        $institution = Institution::factory()->create([
            'is_active' => true,
            'support_email' => 'office@harbour-uni.test',
            'support_label' => 'Harbour careers desk',
        ]);
        InstitutionEmailDomain::factory()->inactive()->create([
            'institution_id' => $institution->id,
            'domain' => 'old.harbour-uni.test',
        ]);

        $gate = app(UniversityEmailGate::class);
        $evaluation = $gate->evaluate('alex@old.harbour-uni.test');

        $this->assertFalse($evaluation->approved);
        $this->assertStringContainsString('Harbour careers desk', $evaluation->message);
        $this->assertStringContainsString('office@harbour-uni.test', $evaluation->message);
        $this->assertStringNotContainsString('help@campus.example', $evaluation->message);
    }

    public function test_register_rejects_unapproved_domain_with_friendly_message(): void
    {
        $gate = app(UniversityEmailGate::class);

        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Alex Mercer',
            'email' => 'alex@gmail.com',
            'password' => 'VerifiedPass2026!',
            'password_confirmation' => 'VerifiedPass2026!',
        ]);

        $response->assertSessionHasErrors(['email' => $gate->defaultRejectionMessage()]);
        $this->assertGuest();
    }

    public function test_register_and_existing_account_share_identical_default_message(): void
    {
        $this->approveDomain('polytechnic.edu');
        $gate = app(UniversityEmailGate::class);
        $message = $gate->defaultRejectionMessage();

        User::factory()->create(['email' => 'taken@polytechnic.edu']);

        $existing = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Alex Mercer',
            'email' => 'taken@polytechnic.edu',
            'password' => 'VerifiedPass2026!',
            'password_confirmation' => 'VerifiedPass2026!',
        ]);

        $unknown = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Alex Mercer',
            'email' => 'alex@not-approved.test',
            'password' => 'VerifiedPass2026!',
            'password_confirmation' => 'VerifiedPass2026!',
        ]);

        $existing->assertSessionHasErrors(['email' => $message]);
        $unknown->assertSessionHasErrors(['email' => $message]);
        $this->assertSame(
            session('errors')->get('email')[0] ?? null,
            $message,
        );
    }

    public function test_register_succeeds_for_approved_domain_including_plus_tag(): void
    {
        $this->approveDomain('polytechnic.edu');

        $response = $this->post(route('register.store'), [
            'name' => 'Alex Mercer',
            'email' => 'Alex.Mercer+tag@Polytechnic.EDU',
            'password' => 'VerifiedPass2026!',
            'password_confirmation' => 'VerifiedPass2026!',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'alex.mercer+tag@polytechnic.edu',
        ]);
        $this->assertTrue(User::query()->where('email', 'alex.mercer+tag@polytechnic.edu')->first()->hasRole('student'));
    }

    public function test_registration_is_rate_limited_to_five_attempts_per_minute_per_ip(): void
    {
        $key = 'register:127.0.0.1';
        RateLimiter::clear($key);

        $this->approveDomain('polytechnic.edu');

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('register.store'), [
                'name' => 'Alex Mercer',
                'email' => "alex{$i}@not-approved.test",
                'password' => 'VerifiedPass2026!',
                'password_confirmation' => 'VerifiedPass2026!',
            ])->assertStatus(302);
        }

        $this->assertTrue(RateLimiter::tooManyAttempts($key, 5));

        $this->post(route('register.store'), [
            'name' => 'Alex Mercer',
            'email' => 'alex6@not-approved.test',
            'password' => 'VerifiedPass2026!',
            'password_confirmation' => 'VerifiedPass2026!',
        ])->assertStatus(429);
    }
}
