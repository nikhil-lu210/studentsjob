<?php

namespace Tests\Feature\Employer;

use App\Enums\EmployerApprovalStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Models\Employer;
use App\Models\Institution;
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

    public function test_employer_can_register_approved_with_preferred_institutes(): void
    {
        $institution = Institution::factory()->create(['is_active' => true]);

        $response = $this->post(route('register.store'), [
            'role' => Role::Employer->value,
            'company_name' => 'Harbour Cafe Ltd',
            'registration_id' => 'CY-123456',
            'phone' => '+35799111222',
            'name' => 'Harbour Cafe Ltd',
            'email' => 'hiring@harbour-cafe.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'institution_ids' => [$institution->id],
        ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticated();

        $user = User::query()->where('email', 'hiring@harbour-cafe.test')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole(Role::Employer->value));

        $employer = Employer::query()->where('company_name', 'Harbour Cafe Ltd')->first();
        $this->assertNotNull($employer);
        $this->assertSame(EmployerApprovalStatus::Approved, $employer->approval_status);
        $this->assertSame('+35799111222', $employer->phone);
        $this->assertSame('Harbour Cafe Ltd', $employer->company_name);

        $this->assertDatabaseHas('employer_institution', [
            'employer_id' => $employer->id,
            'institution_id' => $institution->id,
            'status' => EmployerInstitutionStatus::Pending->value,
        ]);
    }

    public function test_employer_registration_requires_phone_and_at_least_one_institution(): void
    {
        $this->from(route('register'))->post(route('register.store'), [
            'role' => Role::Employer->value,
            'company_name' => 'No Phone Co',
            'registration_id' => 'CY-1',
            'phone' => '',
            'email' => 'nophone@co.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'institution_ids' => [],
        ])->assertSessionHasErrors(['phone', 'institution_ids']);
    }

    public function test_employer_registration_rejects_inactive_institution_ids(): void
    {
        $inactive = Institution::factory()->create(['is_active' => false]);

        $this->from(route('register'))->post(route('register.store'), [
            'role' => Role::Employer->value,
            'company_name' => 'Bad Inst Co',
            'registration_id' => 'CY-2',
            'phone' => '+35799000000',
            'email' => 'badinst@co.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'institution_ids' => [$inactive->id],
        ])->assertSessionHasErrors(['institution_ids']);
    }

    public function test_employer_registration_sanitises_company_fields(): void
    {
        $institution = Institution::factory()->create(['is_active' => true]);

        $this->post(route('register.store'), [
            'role' => Role::Employer->value,
            'company_name' => '<script>alert(1)</script>Safe Co',
            'registration_id' => '<b>CY-9</b>',
            'phone' => '+35799111222',
            'name' => 'ignored',
            'email' => 'safe@co.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'institution_ids' => [$institution->id],
        ])->assertSessionHasNoErrors();

        $employer = Employer::query()->first();
        $this->assertNotNull($employer);
        $this->assertStringNotContainsString('<script>', $employer->company_name);
        $this->assertStringNotContainsString('<b>', $employer->registration_id);
    }

    public function test_existing_employer_email_uses_generic_rejection_message(): void
    {
        $institution = Institution::factory()->create(['is_active' => true]);

        User::factory()->create(['email' => 'taken@co.test']);

        $message = app(UniversityEmailGate::class)->defaultRejectionMessage();

        $this->from(route('register'))->post(route('register.store'), [
            'role' => Role::Employer->value,
            'company_name' => 'Second Co',
            'registration_id' => 'CY-222',
            'phone' => '+35799111222',
            'name' => 'Second Co',
            'email' => 'taken@co.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'institution_ids' => [$institution->id],
        ])->assertSessionHasErrors(['email' => $message]);
    }

    public function test_successful_employer_registration_counts_toward_rate_limits(): void
    {
        $institution = Institution::factory()->create(['is_active' => true]);

        config([
            'registration.rate_limits.ip.max_attempts' => 2,
            'registration.rate_limits.ip.decay_seconds' => 600,
        ]);

        RateLimiter::clear('register:ip:'.sha1('127.0.0.1'));

        $this->post(route('register.store'), [
            'role' => Role::Employer->value,
            'company_name' => 'First Co',
            'registration_id' => 'CY-1',
            'phone' => '+35799111222',
            'name' => 'First Co',
            'email' => 'first@co.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'institution_ids' => [$institution->id],
        ])->assertSessionHasNoErrors();

        $this->post(route('logout'));
        $this->assertGuest();

        $this->post(route('register.store'), [
            'role' => Role::Employer->value,
            'company_name' => 'Second Co',
            'registration_id' => 'CY-2',
            'phone' => '+35799111223',
            'name' => 'Second Co',
            'email' => 'second@co.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'institution_ids' => [$institution->id],
        ])->assertSessionHasNoErrors();

        $this->post(route('logout'));
        $this->assertGuest();

        $message = (string) config('registration.rate_limit_message');

        $this->from(route('register'))->post(route('register.store'), [
            'role' => Role::Employer->value,
            'company_name' => 'Third Co',
            'registration_id' => 'CY-3',
            'phone' => '+35799111224',
            'name' => 'Third Co',
            'email' => 'third@co.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'institution_ids' => [$institution->id],
        ])->assertSessionHasErrors(['email' => $message]);
    }
}
