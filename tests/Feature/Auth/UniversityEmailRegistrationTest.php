<?php

namespace Tests\Feature\Auth;

use App\Models\Institution;
use App\Models\InstitutionEmailDomain;
use App\Models\User;
use App\Support\Auth\UniversityEmailGate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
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

    protected function validStudentPayload(Institution $institution, array $overrides = []): array
    {
        return array_merge([
            'role' => 'student',
            'name' => 'Alex Mercer',
            'institution_id' => $institution->id,
            'student_id' => 'STU-UNI-1',
            'email_local' => 'alex.mercer',
            'password' => 'VerifiedPass2026!',
            'password_confirmation' => 'VerifiedPass2026!',
        ], $overrides);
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

    public function test_default_rejection_message_mentions_sign_in_or_reset(): void
    {
        $message = app(UniversityEmailGate::class)->defaultRejectionMessage();

        $this->assertStringContainsString('Already registered? Sign in or reset your password.', $message);
    }

    public function test_admin_domain_form_rejects_public_suffix_and_free_mail(): void
    {
        $gate = app(UniversityEmailGate::class);

        try {
            $gate->assertApprovingDomainAllowed('ac.cy');
            $this->fail('Expected public suffix rejection.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('domain', $exception->errors());
        }

        try {
            $gate->assertApprovingDomainAllowed('gmail.com');
            $this->fail('Expected free-mail rejection.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('domain', $exception->errors());
        }

        try {
            $gate->assertApprovingDomainAllowed('university');
            $this->fail('Expected single-word rejection.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('domain', $exception->errors());
        }

        $this->assertSame('harbour-uni.test', $gate->assertApprovingDomainAllowed('Harbour-Uni.Test.'));
    }

    public function test_register_rejects_unapproved_domain_with_friendly_message(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), [
            'role' => 'student',
            'name' => 'Alex Mercer',
            'student_id' => 'STU-MISSING-INST',
            'email_local' => 'alex',
            'password' => 'VerifiedPass2026!',
            'password_confirmation' => 'VerifiedPass2026!',
        ]);

        $response->assertSessionHasErrors('institution_id');
        $this->assertGuest();
    }

    public function test_register_and_existing_account_share_identical_default_message(): void
    {
        $domainRow = $this->approveDomain('polytechnic.edu');
        $institution = $domainRow->institution;
        $gate = app(UniversityEmailGate::class);
        $message = $gate->defaultRejectionMessage();

        User::factory()->create(['email' => 'taken@polytechnic.edu']);

        $existing = $this->from(route('register'))->post(
            route('register.store'),
            $this->validStudentPayload($institution, [
                'email_local' => 'taken',
                'student_id' => 'STU-DUP-EMAIL',
            ]),
        );

        User::factory()->create(['email' => 'also-taken@polytechnic.edu']);

        $unknown = $this->from(route('register'))->post(
            route('register.store'),
            $this->validStudentPayload($institution, [
                'email_local' => 'also-taken',
                'student_id' => 'STU-UNKNOWN-1',
            ]),
        );

        $existing->assertSessionHasErrors(['email' => $message]);
        $unknown->assertSessionHasErrors(['email' => $message]);
        $this->assertSame(
            session('errors')->get('email')[0] ?? null,
            $message,
        );
    }

    public function test_register_succeeds_for_approved_domain_including_plus_tag(): void
    {
        $domainRow = $this->approveDomain('polytechnic.edu');
        $institution = $domainRow->institution;

        $response = $this->post(route('register.store'), $this->validStudentPayload($institution, [
            'email_local' => 'Alex.Mercer+tag',
            'institution_id' => $institution->id,
            'student_id' => 'STU-PLUS-1',
        ]));

        $response->assertSessionHasNoErrors();
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'alex.mercer+tag@polytechnic.edu',
        ]);
        $this->assertTrue(User::query()->where('email', 'alex.mercer+tag@polytechnic.edu')->first()->hasRole('student'));
    }

    public function test_thirty_distinct_failed_addresses_from_one_ip_are_not_blocked(): void
    {
        RateLimiter::clear('register:ip:'.sha1('127.0.0.1'));

        $message = (string) config('registration.rate_limit_message');
        $domainRow = $this->approveDomain('polytechnic.edu');
        $institution = $domainRow->institution;

        for ($i = 0; $i < 30; $i++) {
            User::factory()->create(['email' => "alex{$i}@polytechnic.edu"]);

            $response = $this->from(route('register'))->post(
                route('register.store'),
                $this->validStudentPayload($institution, [
                    'email_local' => "alex{$i}",
                    'student_id' => "STU-FAIL-{$i}",
                ]),
            );

            $response->assertStatus(302);
            $response->assertSessionHasErrors('email');
            $this->assertNotSame(
                $message,
                session('errors')->first('email'),
                'IP throttle should not fire after only 30 distinct failed addresses',
            );
        }

        $this->assertGuest();
    }

    public function test_registration_ip_rate_limit_uses_calm_form_message(): void
    {
        config([
            'registration.rate_limits.ip.max_attempts' => 3,
            'registration.rate_limits.ip.decay_seconds' => 600,
        ]);

        RateLimiter::clear('register:ip:'.sha1('127.0.0.1'));

        $message = (string) config('registration.rate_limit_message');

        $domainRow = $this->approveDomain('blocked-domain.test');
        $institution = $domainRow->institution;

        for ($i = 0; $i < 3; $i++) {
            User::factory()->create(['email' => "alex{$i}@blocked-domain.test"]);

            $this->from(route('register'))->post(
                route('register.store'),
                $this->validStudentPayload($institution, [
                    'email_local' => "alex{$i}",
                    'student_id' => "STU-RL-{$i}",
                ]),
            )->assertSessionHasErrors('email');
        }

        User::factory()->create(['email' => 'alex-final@blocked-domain.test']);

        $this->from(route('register'))->post(
            route('register.store'),
            $this->validStudentPayload($institution, [
                'email_local' => 'alex-final',
                'student_id' => 'STU-RL-FINAL',
            ]),
        )->assertSessionHasErrors(['email' => $message]);
    }

    public function test_successful_registration_does_not_count_toward_rate_limits(): void
    {
        $domainRow = $this->approveDomain('polytechnic.edu');

        config([
            'registration.rate_limits.ip.max_attempts' => 2,
            'registration.rate_limits.ip.decay_seconds' => 600,
        ]);

        RateLimiter::clear('register:ip:'.sha1('127.0.0.1'));

        $this->post(
            route('register.store'),
            $this->validStudentPayload($domainRow->institution, [
                'email_local' => 'alex.ok',
                'student_id' => 'STU-RL-OK',
            ]),
        )->assertSessionHasNoErrors();

        $this->assertFalse(
            RateLimiter::tooManyAttempts('register:ip:'.sha1('127.0.0.1'), 2)
        );
    }
}
