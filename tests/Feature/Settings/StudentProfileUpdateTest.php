<?php

namespace Tests\Feature\Settings;

use App\Enums\Role;
use App\Livewire\Settings\EditStudentProfile;
use App\Models\Institution;
use App\Models\StudentProfile as StudentProfileModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class StudentProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_update_contact_details(): void
    {
        RoleModel::findOrCreate(Role::Student->value);

        $institution = Institution::factory()->create(['name' => 'Neapolis University Pafos']);
        $user = User::factory()->create(['institution_id' => $institution->id]);
        $user->assignRole(Role::Student->value);
        StudentProfileModel::factory()->completed()->create([
            'user_id' => $user->id,
            'institution_id' => $institution->id,
            'phone' => '+357 99 000001',
            'secondary_phone' => '+357 99 000002',
            'emergency_contact_name' => 'Alex',
            'emergency_contact_phone' => '+357 99 000003',
            'preferred_contact_method' => 'email',
            'house_address' => '1 Harbour Road',
        ]);

        $this->actingAs($user);

        $this->get(route('settings.student-profile'))->assertOk()->assertSee('House address');

        Livewire::test(EditStudentProfile::class)
            ->set('house_address', '12 Poseidonos Avenue, Paphos')
            ->set('phone', '+357 99 111111')
            ->set('secondary_phone', '+357 99 222222')
            ->set('emergency_contact_name', 'Synthetic Emergency Contact')
            ->set('emergency_contact_phone', '+357 99 333333')
            ->set('preferred_contact_method', 'whatsapp')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('student_profiles', [
            'user_id' => $user->id,
            'house_address' => '12 Poseidonos Avenue, Paphos',
            'phone' => '+357 99 111111',
            'preferred_contact_method' => 'whatsapp',
            'emergency_contact_name' => 'Synthetic Emergency Contact',
        ]);
    }
}
