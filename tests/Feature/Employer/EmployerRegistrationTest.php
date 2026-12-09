<?php

namespace Tests\Feature\Employer;

use App\Enums\EmployerApprovalStatus;
use App\Enums\Role;
use App\Models\Employer;
use App\Models\User;
use App\Support\Auth\UniversityEmailGate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Laravel\Fortify\Features;
use Tests\TestCase;

class EmployerRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->skipUnlessFortifyHas(Features::registration());
    }

    public function test_employer_can_register_and_starts_pending(): void
    {
        $response = $this->post(route('register.store'), [
            'role' => Role::Employer->value,
            'company_name' => 'Harbour Cafe Ltd',
            'registration_id' => 'CY-123456',
            'phone' => '+35799111222',
            'name' => 'Harbour Cafe Ltd',
            'email' => 'hiring@harbour-cafe.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticated();

        $user = User::query()->where('email', 'hiring@harbour-cafe.test')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole(Role::Employer->value));

        $employer = Employer::query()->where('user_id', $user->id)->first();
        $this->assertNotNull($employer);
        $this->assertSame(EmployerApprovalStatus::Pending, $employer->approval_status);
        $this->assertSame('Harbour Cafe Ltd', $employer->company_name);
    }

    public function test_employer_registration_sanitises_company_fields(): void
    {
        $this->post(route('register.store'), [
            'role' => Role::Employer->value,
            'company_name' => '<script>alert(1)</script>Safe Co',
            'registration_id' => '<b>CY-9</b>',
            'name' => 'ignored',
            'email' => 'safe@co.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasNoErrors();

        $employer = Employer::query()->first();
        $this->assertNotNull($employer);
        $this->assertStringNotContainsString('<script>', $employer->company_name);
        $this->assertStringNotContainsString('<b>', $employer->registration_id);
    }

    public function test_existing_employer_email_uses_generic_rejection_message(): void
    {
        User::factory()->create(['email' => 'taken@co.test']);

        $message = app(UniversityEmailGate::class)->defaultRejectionMessage();

        $this->from(route('register'))->post(route('register.store'), [
            'role' => Role::Employer->value,
            'company_name' => 'Second Co',
            'registration_id' => 'CY-222',
            'name' => 'Second Co',
            'email' => 'taken@co.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors(['email' => $message]);
    }

    public function test_successful_employer_registration_counts_toward_rate_limits(): void
    {
        config([
            'registration.rate_limits.ip.max_attempts' => 2,
            'registration.rate_limits.ip.decay_seconds' => 600,
        ]);

        RateLimiter::clear('register:ip:'.sha1('127.0.0.1'));

        $this->post(route('register.store'), [
            'role' => Role::Employer->value,
            'company_name' => 'First Co',
            'registration_id' => 'CY-1',
            'name' => 'First Co',
            'email' => 'first@co.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasNoErrors();

        $this->post(route('logout'));
        $this->assertGuest();

        $this->post(route('register.store'), [
            'role' => Role::Employer->value,
            'company_name' => 'Second Co',
            'registration_id' => 'CY-2',
            'name' => 'Second Co',
            'email' => 'second@co.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasNoErrors();

        $this->post(route('logout'));
        $this->assertGuest();

        $message = (string) config('registration.rate_limit_message');

        $this->from(route('register'))->post(route('register.store'), [
            'role' => Role::Employer->value,
            'company_name' => 'Third Co',
            'registration_id' => 'CY-3',
            'name' => 'Third Co',
            'email' => 'third@co.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors(['email' => $message]);
    }
}
