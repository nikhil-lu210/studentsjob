<?php

namespace Tests\Feature\Auth;

use App\Models\Institution;
use App\Models\InstitutionEmailDomain;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Features;
use Tests\TestCase;

class StudentRegisterInstituteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->skipUnlessFortifyHas(Features::registration());
    }

    /**
     * @return array{0: Institution, 1: string}
     */
    protected function registrableInstitution(string $domain = 'nup.ac.cy'): array
    {
        $institution = Institution::factory()->create(['is_active' => true]);
        InstitutionEmailDomain::factory()->create([
            'institution_id' => $institution->id,
            'domain' => $domain,
            'is_active' => true,
        ]);

        return [$institution, $domain];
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

    public function test_register_page_lists_registrable_institutes_only(): void
    {
        [$ok] = $this->registrableInstitution('nup.ac.cy');
        $ok->update(['name' => 'Neapolis University Pafos']);

        $inactive = Institution::factory()->inactive()->create(['name' => 'Inactive Uni']);
        InstitutionEmailDomain::factory()->create([
            'institution_id' => $inactive->id,
            'domain' => 'inactive.test',
            'is_active' => true,
        ]);

        $multi = Institution::factory()->create(['name' => 'Multi Domain Uni']);
        InstitutionEmailDomain::factory()->create([
            'institution_id' => $multi->id,
            'domain' => 'one.test',
            'is_active' => true,
        ]);
        InstitutionEmailDomain::factory()->create([
            'institution_id' => $multi->id,
            'domain' => 'two.test',
            'is_active' => true,
        ]);

        $response = $this->get(route('register'));
        $response->assertOk();

        $studentInstitutionNames = $this->studentInstitutionOptionNames($response->getContent());
        $this->assertSame(['Neapolis University Pafos'], $studentInstitutionNames);
    }

    /**
     * @return list<string>
     */
    protected function studentInstitutionOptionNames(string $html): array
    {
        $previous = libxml_use_internal_errors(true);
        $dom = new \DOMDocument;
        $dom->loadHTML($html);
        libxml_use_internal_errors($previous);

        $select = $dom->getElementById('register-institution-id');
        $this->assertNotNull($select, 'Student institution select (#register-institution-id) not found.');

        $names = [];
        foreach ($select->getElementsByTagName('option') as $option) {
            if ($option->getAttribute('value') !== '') {
                $names[] = trim($option->textContent);
            }
        }

        return $names;
    }

    public function test_successful_register_sets_institution_and_creates_early_profile(): void
    {
        [$institution, $domain] = $this->registrableInstitution();

        $response = $this->post(route('register.store'), $this->validStudentPayload($institution));

        $response->assertSessionHasNoErrors();
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'alex.mercer@'.$domain)->first();
        $this->assertNotNull($user);
        $this->assertSame($institution->id, $user->institution_id);
        $this->assertTrue($user->hasRole('student'));

        $this->assertDatabaseHas('student_profiles', [
            'user_id' => $user->id,
            'institution_id' => $institution->id,
            'student_id' => 'STU-2026-1001',
            'profile_completed_at' => null,
        ]);
    }

    public function test_register_ignores_client_email_host_and_uses_institute_domain(): void
    {
        [$institution, $domain] = $this->registrableInstitution('nup.ac.cy');

        $response = $this->post(route('register.store'), $this->validStudentPayload($institution, [
            'email' => 'alex.mercer@gmail.com',
            'email_local' => 'alex.mercer',
        ]));

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', [
            'email' => 'alex.mercer@nup.ac.cy',
            'institution_id' => $institution->id,
        ]);
        $this->assertSame($domain, 'nup.ac.cy');
    }

    public function test_register_rejects_inactive_institution(): void
    {
        $institution = Institution::factory()->inactive()->create();
        InstitutionEmailDomain::factory()->create([
            'institution_id' => $institution->id,
            'domain' => 'nup.ac.cy',
            'is_active' => true,
        ]);

        $response = $this->from(route('register'))->post(
            route('register.store'),
            $this->validStudentPayload($institution),
        );

        $response->assertSessionHasErrors('institution_id');
        $this->assertGuest();
    }

    public function test_register_rejects_duplicate_student_id(): void
    {
        [$institution] = $this->registrableInstitution();
        $existingUser = User::factory()->create(['institution_id' => $institution->id]);
        StudentProfile::factory()->create([
            'user_id' => $existingUser->id,
            'institution_id' => $institution->id,
            'student_id' => 'STU-DUP-1',
        ]);

        $response = $this->from(route('register'))->post(
            route('register.store'),
            $this->validStudentPayload($institution, ['student_id' => 'STU-DUP-1']),
        );

        $response->assertSessionHasErrors([
            'student_id' => StudentProfile::STUDENT_ID_UNIQUENESS_MESSAGE,
        ]);
        $this->assertGuest();
    }

    public function test_register_strips_pasted_domain_from_email_local(): void
    {
        [$institution] = $this->registrableInstitution('nup.ac.cy');

        $response = $this->post(route('register.store'), $this->validStudentPayload($institution, [
            'email_local' => 'alex.mercer@nup.ac.cy',
        ]));

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', ['email' => 'alex.mercer@nup.ac.cy']);
    }

    public function test_register_rejects_email_local_longer_than_sixty_four_characters(): void
    {
        [$institution] = $this->registrableInstitution();

        $response = $this->from(route('register'))->post(
            route('register.store'),
            $this->validStudentPayload($institution, [
                'email_local' => str_repeat('a', 65),
            ]),
        );

        $response->assertSessionHasErrors('email_local');
        $this->assertGuest();
    }

    public function test_register_accepts_pasted_full_email_when_local_part_is_within_sixty_four_characters(): void
    {
        [$institution] = $this->registrableInstitution('nup.ac.cy');

        $longFakeHost = str_repeat('x', 80).'.university.example';

        $response = $this->post(route('register.store'), $this->validStudentPayload($institution, [
            'email_local' => 'alex.mercer@'.$longFakeHost,
        ]));

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', ['email' => 'alex.mercer@nup.ac.cy']);
    }
}
