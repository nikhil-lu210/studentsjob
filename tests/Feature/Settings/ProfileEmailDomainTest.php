<?php

namespace Tests\Feature\Settings;

use App\Enums\Role;
use App\Livewire\Settings\Profile;
use App\Models\Institution;
use App\Models\InstitutionEmailDomain;
use App\Models\User;
use App\Support\Auth\UniversityEmailGate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class ProfileEmailDomainTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RoleModel::findOrCreate(Role::Student->value);

        config([
            'registration.support_email' => 'help@campus.example',
            'registration.support_label' => 'the careers office',
        ]);
    }

    public function test_student_cannot_change_email_to_unapproved_domain(): void
    {
        $institution = Institution::factory()->create();
        InstitutionEmailDomain::factory()->create([
            'institution_id' => $institution->id,
            'domain' => 'polytechnic.edu',
            'is_active' => true,
        ]);

        $user = User::factory()->create(['email' => 'alex@polytechnic.edu']);
        $user->assignRole(Role::Student->value);

        $this->actingAs($user);

        $message = app(UniversityEmailGate::class)->defaultRejectionMessage();

        Livewire::test(Profile::class)
            ->set('name', $user->name)
            ->set('email', 'alex@gmail.com')
            ->call('updateProfileInformation')
            ->assertHasErrors(['email' => $message]);

        $this->assertSame('alex@polytechnic.edu', $user->fresh()->email);
    }

    public function test_student_can_change_email_within_approved_domain(): void
    {
        $institution = Institution::factory()->create();
        InstitutionEmailDomain::factory()->create([
            'institution_id' => $institution->id,
            'domain' => 'polytechnic.edu',
            'is_active' => true,
        ]);

        $user = User::factory()->create(['email' => 'alex@polytechnic.edu']);
        $user->assignRole(Role::Student->value);

        $this->actingAs($user);

        Livewire::test(Profile::class)
            ->set('name', 'Alex Mercer')
            ->set('email', 'Alex.Mercer+new@Polytechnic.EDU')
            ->call('updateProfileInformation')
            ->assertHasNoErrors();

        $user->refresh();

        $this->assertSame('Alex Mercer', $user->name);
        $this->assertSame('alex.mercer+new@polytechnic.edu', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_student_taken_email_uses_same_generic_message_as_registration(): void
    {
        $institution = Institution::factory()->create();
        InstitutionEmailDomain::factory()->create([
            'institution_id' => $institution->id,
            'domain' => 'polytechnic.edu',
            'is_active' => true,
        ]);

        User::factory()->create(['email' => 'taken@polytechnic.edu']);

        $user = User::factory()->create(['email' => 'alex@polytechnic.edu']);
        $user->assignRole(Role::Student->value);

        $message = app(UniversityEmailGate::class)->defaultRejectionMessage();

        $this->actingAs($user);

        Livewire::test(Profile::class)
            ->set('name', $user->name)
            ->set('email', 'taken@polytechnic.edu')
            ->call('updateProfileInformation')
            ->assertHasErrors(['email' => $message]);

        $this->assertSame('alex@polytechnic.edu', $user->fresh()->email);
    }
}
