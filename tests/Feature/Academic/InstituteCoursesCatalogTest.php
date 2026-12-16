<?php

namespace Tests\Feature\Academic;

use App\Enums\Role;
use App\Livewire\Institute\Academic\Courses;
use App\Models\AcademicSession;
use App\Models\DegreeType;
use App\Models\Institution;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class InstituteCoursesCatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function officer(): User
    {
        RoleModel::findOrCreate(Role::Institute->value);
        $institution = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        return $officer;
    }

    public function test_officer_can_create_session_degree_and_program(): void
    {
        $officer = $this->officer();

        Livewire::actingAs($officer)
            ->test(Courses::class)
            ->set('sessionName', 'Winter')
            ->set('sessionStartMonth', '10')
            ->set('sessionEndMonth', '1')
            ->set('sessionBreakStartMonth', '6')
            ->set('sessionBreakEndMonth', '9')
            ->set('sessionIsTeaching', true)
            ->call('saveSession')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('academic_sessions', [
            'institution_id' => $officer->institution_id,
            'name' => 'Winter',
            'start_month' => 10,
            'end_month' => 1,
        ]);

        Livewire::actingAs($officer)
            ->test(Courses::class)
            ->call('showPrograms')
            ->set('degreeName', 'MSc')
            ->call('saveDegreeType')
            ->assertHasNoErrors();

        $degree = DegreeType::query()->where('name', 'MSc')->firstOrFail();

        Livewire::actingAs($officer)
            ->test(Courses::class)
            ->call('selectDegreeType', $degree->id)
            ->set('programName', 'Information Systems & Digital Innovation')
            ->set('programTeachingSemesterCount', 3)
            ->call('saveProgram')
            ->assertHasNoErrors();

        $program = Program::query()->where('name', 'Information Systems & Digital Innovation')->firstOrFail();
        $this->assertSame(3, $program->teaching_semester_count);
        $this->assertInstanceOf(AcademicSession::class, AcademicSession::query()->where('name', 'Winter')->first());
    }

    public function test_courses_route_ok(): void
    {
        $officer = $this->officer();

        $this->actingAs($officer)
            ->get(route('institute.academic.courses'))
            ->assertOk()
            ->assertSeeText('Sessions & Programs');
    }

    public function test_setup_guide_route_ok(): void
    {
        $officer = $this->officer();

        $this->actingAs($officer)
            ->get(route('institute.academic.setup-guide'))
            ->assertOk()
            ->assertSeeText('Academic setup guide')
            ->assertSeeText('Class Routine');
    }

    public function test_class_routine_route_ok(): void
    {
        $officer = $this->officer();

        AcademicSession::factory()->winter()->create([
            'institution_id' => $officer->institution_id,
            'name' => 'Winter',
        ]);

        $this->actingAs($officer)
            ->get(route('institute.academic.class-routine'))
            ->assertOk()
            ->assertSeeText('Class Routine')
            ->assertSeeText('Demo file')
            ->assertSeeText('Format guide')
            ->assertSeeText('Publish routine');
    }
}
