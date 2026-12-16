<?php

namespace Tests\Feature\Academic;

use App\Enums\Role;
use App\Livewire\Institute\Academic\ClassRoutine;
use App\Livewire\Institute\Academic\ClassRoutineShow;
use App\Models\AcademicSession;
use App\Models\DegreeType;
use App\Models\Institution;
use App\Models\InstitutionClassRoutine;
use App\Models\InstitutionRoutineSlot;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class ClassRoutineTableTest extends TestCase
{
    use RefreshDatabase;

    protected function officerWithRoutine(): array
    {
        RoleModel::findOrCreate(Role::Institute->value);
        $institution = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        $winter = AcademicSession::factory()->winter()->create([
            'institution_id' => $institution->id,
            'name' => 'Winter',
        ]);

        $routine = InstitutionClassRoutine::query()->create([
            'institution_id' => $institution->id,
            'academic_session_id' => $winter->id,
            'session_year' => 2026,
            'window_starts_on' => '2026-10-01',
            'window_ends_on' => '2027-01-31',
            'uploaded_at' => now(),
            'original_filename' => 'demo.csv',
        ]);

        $degree = DegreeType::factory()->create([
            'institution_id' => $institution->id,
            'name' => 'BSc',
        ]);
        $program = Program::factory()->create([
            'institution_id' => $institution->id,
            'degree_type_id' => $degree->id,
            'name' => 'Computer Science',
        ]);

        InstitutionRoutineSlot::query()->create([
            'institution_class_routine_id' => $routine->id,
            'degree_type_id' => $degree->id,
            'program_id' => $program->id,
            'semester_number' => 1,
            'day' => 'Wed',
            'start_time' => '11:00:00',
            'end_time' => '13:00:00',
            'subject_code' => 'CSC220',
            'subject' => 'Data Structures',
        ]);

        return [$officer, $routine];
    }

    public function test_published_routines_table_lists_view_and_delete(): void
    {
        [$officer, $routine] = $this->officerWithRoutine();

        $this->actingAs($officer)
            ->get(route('institute.academic.class-routine'))
            ->assertOk()
            ->assertSeeText('Published routines')
            ->assertSeeText('Winter 2026')
            ->assertSeeText('View')
            ->assertSeeText('Delete');

        $this->actingAs($officer)
            ->get(route('institute.academic.class-routine.show', $routine))
            ->assertOk()
            ->assertSeeText('Data Structures')
            ->assertSeeText('CSC220');
    }

    public function test_officer_can_delete_routine_from_list(): void
    {
        [$officer, $routine] = $this->officerWithRoutine();

        Livewire::actingAs($officer)
            ->test(ClassRoutine::class)
            ->call('deleteRoutine', $routine->id)
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('institution_class_routines', ['id' => $routine->id]);
    }

    public function test_officer_can_delete_routine_from_show_page(): void
    {
        [$officer, $routine] = $this->officerWithRoutine();

        Livewire::actingAs($officer)
            ->test(ClassRoutineShow::class, ['routine' => $routine])
            ->call('deleteRoutine')
            ->assertRedirect(route('institute.academic.class-routine'));

        $this->assertDatabaseMissing('institution_class_routines', ['id' => $routine->id]);
    }
}
