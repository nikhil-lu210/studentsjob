<?php

namespace Tests\Feature\Institute;

use App\Enums\Role;
use App\Livewire\Institute\StudentShow;
use App\Enums\StudentStatus;
use App\Models\AcademicSession;
use App\Models\DegreeType;
use App\Models\Institution;
use App\Models\Program;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class InstituteStudentRecordTest extends TestCase
{
    use RefreshDatabase;

    public function test_institute_can_update_a_student_email_and_phone(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);
        RoleModel::findOrCreate(Role::Student->value);

        $institution = Institution::factory()->create([
            'is_active' => true,
            'domain' => 'nup.ac.cy',
        ]);
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        $student = User::factory()->create([
            'institution_id' => $institution->id,
            'name' => 'N. Kurmi',
            'email' => 'n.kurmi@nup.ac.cy',
            'email_verified_at' => now(),
        ]);
        $student->assignRole(Role::Student->value);

        $degree = DegreeType::factory()->create(['institution_id' => $institution->id, 'name' => 'BSc']);
        $program = Program::factory()->create([
            'institution_id' => $institution->id,
            'degree_type_id' => $degree->id,
            'name' => 'Accounting & Finance',
        ]);
        $session = AcademicSession::factory()->winter()->create([
            'institution_id' => $institution->id,
            'name' => 'Winter',
        ]);

        $profile = StudentProfile::factory()->completed()->create([
            'user_id' => $student->id,
            'institution_id' => $institution->id,
            'degree_type_id' => $degree->id,
            'program_id' => $program->id,
            'academic_session_id' => $session->id,
            'start_year' => 2025,
            'student_status' => StudentStatus::ThirdCountry,
            'student_id' => '1251114979',
            'house_address' => 'Ekalis 5, Geroskipou 8200, Paphos, Cyprus',
            'phone' => '+357 99 000001',
            'preferred_contact_method' => 'whatsapp',
            'max_weekly_hours' => 20,
        ]);

        $this->actingAs($officer);

        Livewire::test(StudentShow::class, ['profile' => $profile->id])
            ->call('startEditing')
            ->set('name', 'Updated Student')
            ->set('email', 'nabin.kurmi@nup.ac.cy')
            ->set('phone', '+357 99 111111')
            ->call('saveStudent')
            ->assertHasNoErrors();

        $student->refresh();
        $profile->refresh();

        $this->assertSame('Updated Student', $student->name);
        $this->assertSame('nabin.kurmi@nup.ac.cy', $student->email);
        $this->assertSame('+357 99 111111', $profile->phone);
    }
}
