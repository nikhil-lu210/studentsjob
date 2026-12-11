<?php

namespace Tests\Feature\Academic;

use App\Enums\Role;
use App\Enums\StudentStatus;
use App\Livewire\Student\Onboarding;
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

class StudentAcademicOnboardingTest extends TestCase
{
    use RefreshDatabase;

    public function test_identity_step_requires_degree_program_session_and_year(): void
    {
        RoleModel::findOrCreate(Role::Student->value);

        $institution = Institution::factory()->create([
            'is_active' => true,
            'domain' => 'nup.ac.cy',
        ]);
        $degree = DegreeType::factory()->create([
            'institution_id' => $institution->id,
            'name' => 'MSc',
        ]);
        $program = Program::factory()->create([
            'institution_id' => $institution->id,
            'degree_type_id' => $degree->id,
            'name' => 'ISDI',
            'teaching_semester_count' => 3,
        ]);
        $session = AcademicSession::factory()->winter()->create([
            'institution_id' => $institution->id,
            'name' => 'Winter',
        ]);

        $user = User::factory()->create([
            'institution_id' => $institution->id,
            'email' => 'alex@nup.ac.cy',
            'email_verified_at' => now(),
        ]);
        $user->assignRole(Role::Student->value);

        StudentProfile::factory()->create([
            'user_id' => $user->id,
            'institution_id' => $institution->id,
            'student_id' => 'STU-ACAD-1',
        ]);

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->set('student_status', StudentStatus::Eu->value)
            ->set('passport_no', 'P1234567')
            ->set('student_id', 'STU-ACAD-1')
            ->set('house_address', '1 Campus Road')
            ->call('saveIdentity')
            ->assertHasErrors(['degree_type_id', 'program_id', 'academic_session_id', 'start_year']);

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->set('student_status', StudentStatus::Eu->value)
            ->set('passport_no', 'P1234567')
            ->set('student_id', 'STU-ACAD-1')
            ->set('house_address', '1 Campus Road')
            ->set('degree_type_id', $degree->id)
            ->set('program_id', $program->id)
            ->set('academic_session_id', $session->id)
            ->set('start_year', 2025)
            ->call('saveIdentity')
            ->assertHasErrors(['passport_document_upload']);

        $this->assertDatabaseHas('student_profiles', [
            'user_id' => $user->id,
            'degree_type_id' => null,
        ]);
    }

    public function test_profile_defaults_max_weekly_hours_to_twenty(): void
    {
        $profile = StudentProfile::factory()->create();

        $this->assertSame(20, $profile->fresh()->max_weekly_hours);
    }
}
