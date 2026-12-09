<?php

namespace Tests\Feature\Employer;

use App\Enums\EmployerApprovalStatus;
use App\Enums\Role;
use App\Models\Employer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
