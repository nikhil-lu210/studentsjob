<?php

namespace Tests\Feature\Student;

use App\Livewire\Student\Onboarding;
use App\Models\Institution;
use App\Models\InstitutionEmailDomain;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Features;
use Livewire\Livewire;
use Tests\TestCase;

class RegisterThenOnboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->skipUnlessFortifyHas(Features::registration());
    }

    /**
     * @return array{0: Institution}
     */
    protected function registrableInstitution(string $domain = 'nup.ac.cy'): array
    {
        $institution = Institution::factory()->create(['is_active' => true]);
        InstitutionEmailDomain::factory()->create([
            'institution_id' => $institution->id,
            'domain' => $domain,
            'is_active' => true,
        ]);

        return [$institution];
    }

    protected function validStudentPayload(Institution $institution, array $overrides = []): array
    {
        return array_merge([
            'role' => 'student',
            'name' => 'Alex Mercer',
            'institution_id' => $institution->id,
            'student_id' => 'STU-2026-1001',
            'email_local' => 'alex.mercer',
            'password' => 'VerifiedPass2026!',
            'password_confirmation' => 'VerifiedPass2026!',
        ], $overrides);
    }

    public function test_onboarding_prefills_student_id_from_registration(): void
    {
        [$institution] = $this->registrableInstitution('nup.ac.cy');

        $this->post(route('register.store'), $this->validStudentPayload($institution));

        $user = User::query()->where('email', 'alex.mercer@nup.ac.cy')->first();
        $this->assertNotNull($user);
        $user->forceFill(['email_verified_at' => now()])->save();

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->assertSet('student_id', 'STU-2026-1001');
    }
}
