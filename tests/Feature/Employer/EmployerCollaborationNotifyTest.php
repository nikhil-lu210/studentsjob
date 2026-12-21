<?php

namespace Tests\Feature\Employer;

use App\Enums\Role;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\User;
use App\Notifications\EmployerCollaborationRequested;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Laravel\Fortify\Features;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class EmployerCollaborationNotifyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->skipUnlessFortifyHas(Features::registration());
    }

    public function test_verified_employer_notifies_preferred_institute_users(): void
    {
        Notification::fake();

        $institution = Institution::factory()->create(['is_active' => true]);
        RoleModel::findOrCreate(Role::Institute->value);
        $officer = User::factory()->create(['institution_id' => $institution->id]);
        $officer->assignRole(Role::Institute->value);

        $this->post(route('register.store'), $this->employerRegistrationPayload($institution));

        $user = User::query()->where('email', 'hiring@harbour-cafe.test')->first();
        $this->assertNotNull($user);

        event(new Verified($user));

        Notification::assertSentTo($officer, EmployerCollaborationRequested::class);
    }

    public function test_employer_registration_without_verification_does_not_notify_institutes(): void
    {
        Notification::fake();

        $institution = Institution::factory()->create(['is_active' => true]);
        RoleModel::findOrCreate(Role::Institute->value);
        $officer = User::factory()->create(['institution_id' => $institution->id]);
        $officer->assignRole(Role::Institute->value);

        $this->post(route('register.store'), $this->employerRegistrationPayload($institution));

        Notification::assertNotSentTo($officer, EmployerCollaborationRequested::class);
    }

    public function test_verified_employer_does_not_notify_other_institution_officers(): void
    {
        Notification::fake();

        $preferred = Institution::factory()->create(['is_active' => true]);
        $other = Institution::factory()->create(['is_active' => true]);

        RoleModel::findOrCreate(Role::Institute->value);

        $preferredOfficer = User::factory()->create(['institution_id' => $preferred->id]);
        $preferredOfficer->assignRole(Role::Institute->value);

        $otherOfficer = User::factory()->create(['institution_id' => $other->id]);
        $otherOfficer->assignRole(Role::Institute->value);

        $this->post(route('register.store'), $this->employerRegistrationPayload($preferred));

        $user = User::query()->where('email', 'hiring@harbour-cafe.test')->first();
        event(new Verified($user));

        Notification::assertSentTo($preferredOfficer, EmployerCollaborationRequested::class);
        Notification::assertNotSentTo($otherOfficer, EmployerCollaborationRequested::class);
    }

    public function test_verified_employer_does_not_notify_inactive_institution_officers(): void
    {
        Notification::fake();

        $institution = Institution::factory()->inactive()->create();
        RoleModel::findOrCreate(Role::Institute->value);
        $officer = User::factory()->create(['institution_id' => $institution->id]);
        $officer->assignRole(Role::Institute->value);

        $employer = Employer::factory()->create();
        EmployerInstitution::factory()->create([
            'employer_id' => $employer->id,
            'institution_id' => $institution->id,
        ]);

        event(new Verified($employer->user));

        Notification::assertNotSentTo($officer, EmployerCollaborationRequested::class);
    }

    public function test_verified_employer_does_not_notify_users_without_institute_role(): void
    {
        Notification::fake();

        $institution = Institution::factory()->create(['is_active' => true]);
        RoleModel::findOrCreate(Role::Institute->value);

        $officer = User::factory()->create(['institution_id' => $institution->id]);
        $officer->assignRole(Role::Institute->value);

        $nonOfficer = User::factory()->create(['institution_id' => $institution->id]);

        $this->post(route('register.store'), $this->employerRegistrationPayload($institution));

        $user = User::query()->where('email', 'hiring@harbour-cafe.test')->first();
        event(new Verified($user));

        Notification::assertSentTo($officer, EmployerCollaborationRequested::class);
        Notification::assertNotSentTo($nonOfficer, EmployerCollaborationRequested::class);
    }

    /**
     * @return array<string, mixed>
     */
    private function employerRegistrationPayload(Institution $institution): array
    {
        return [
            'role' => Role::Employer->value,
            'company_name' => 'Harbour Cafe Ltd',
            'registration_id' => 'CY-123456',
            'phone' => '+35799111222',
            'name' => 'Harbour Cafe Ltd',
            'email' => 'hiring@harbour-cafe.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'institution_ids' => [$institution->id],
        ];
    }
}
