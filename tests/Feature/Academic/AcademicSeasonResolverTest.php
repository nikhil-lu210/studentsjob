<?php

namespace Tests\Feature\Academic;

use App\Models\AcademicSession;
use App\Models\Institution;
use App\Models\InstitutionClassRoutine;
use App\Models\InstitutionRoutineSlot;
use App\Models\Program;
use App\Models\StudentProfile;
use App\Support\Academic\FindValidProgramRoutine;
use App\Support\Academic\InstitutionSessionCalendar;
use App\Support\Academic\ResolveStudentSemester;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicSeasonResolverTest extends TestCase
{
    use RefreshDatabase;

    public function test_winter_window_from_session_months(): void
    {
        $session = AcademicSession::factory()->winter()->create(['name' => 'Winter']);
        $calendar = new InstitutionSessionCalendar;
        $window = $calendar->windowFor($session, 2025);

        $this->assertSame('2025-10-01', $window['starts_on']);
        $this->assertSame('2026-01-31', $window['ends_on']);
    }

    public function test_resolver_marks_teaching_break_and_last_no_classes(): void
    {
        $institution = Institution::factory()->create();
        $winter = AcademicSession::factory()->winter()->create([
            'institution_id' => $institution->id,
            'name' => 'Winter',
            'sort_order' => 0,
        ]);
        AcademicSession::factory()->spring()->create([
            'institution_id' => $institution->id,
            'name' => 'Spring',
            'sort_order' => 1,
        ]);
        AcademicSession::factory()->summer()->create([
            'institution_id' => $institution->id,
            'name' => 'Summer',
            'sort_order' => 2,
        ]);

        $program = Program::factory()->create([
            'institution_id' => $institution->id,
            'teaching_semester_count' => 3,
        ]);
        $profile = StudentProfile::factory()->create([
            'institution_id' => $institution->id,
            'program_id' => $program->id,
            'academic_session_id' => $winter->id,
            'start_year' => 2025,
        ]);

        $resolver = app(ResolveStudentSemester::class);

        $sem1 = $resolver->forProfile($profile, Carbon::parse('2025-11-15'));
        $this->assertSame(1, $sem1['semester_number']);
        $this->assertTrue($sem1['is_teaching']);
        $this->assertSame($winter->id, $sem1['academic_session_id']);

        $sem2 = $resolver->forProfile($profile, Carbon::parse('2026-03-01'));
        $this->assertSame(2, $sem2['semester_number']);
        $this->assertTrue($sem2['is_teaching']);

        $break = $resolver->forProfile($profile, Carbon::parse('2026-07-01'));
        $this->assertNull($break['semester_number']);
        $this->assertSame('summer_break', $break['reason']);

        $sem3 = $resolver->forProfile($profile, Carbon::parse('2026-11-01'));
        $this->assertSame(3, $sem3['semester_number']);
        $this->assertFalse($sem3['is_teaching']);
        $this->assertTrue($sem3['is_last_no_classes']);
    }

    public function test_prior_year_routine_does_not_satisfy_later_window(): void
    {
        $institution = Institution::factory()->create();
        $winter = AcademicSession::factory()->winter()->create([
            'institution_id' => $institution->id,
            'name' => 'Winter',
        ]);
        AcademicSession::factory()->spring()->create([
            'institution_id' => $institution->id,
            'name' => 'Spring',
            'sort_order' => 1,
        ]);

        $program = Program::factory()->create([
            'institution_id' => $institution->id,
            'teaching_semester_count' => 3,
        ]);
        $profile = StudentProfile::factory()->create([
            'institution_id' => $institution->id,
            'program_id' => $program->id,
            'academic_session_id' => $winter->id,
            'start_year' => 2026,
        ]);

        InstitutionClassRoutine::query()->create([
            'institution_id' => $institution->id,
            'academic_session_id' => $winter->id,
            'session_year' => 2025,
            'window_starts_on' => '2025-10-01',
            'window_ends_on' => '2026-01-31',
            'uploaded_at' => now(),
        ]);

        $finder = app(FindValidProgramRoutine::class);
        $this->assertNull($finder->forProfile($profile, Carbon::parse('2026-11-01')));

        $routine = InstitutionClassRoutine::query()->create([
            'institution_id' => $institution->id,
            'academic_session_id' => $winter->id,
            'session_year' => 2026,
            'window_starts_on' => '2026-10-01',
            'window_ends_on' => '2027-01-31',
            'uploaded_at' => now(),
        ]);

        InstitutionRoutineSlot::query()->create([
            'institution_class_routine_id' => $routine->id,
            'degree_type_id' => $program->degree_type_id,
            'program_id' => $program->id,
            'semester_number' => 1,
            'day' => 'Mon',
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'subject_code' => 'ISDI501',
            'subject' => 'Research Methods',
        ]);

        $this->assertNotNull($finder->forProfile($profile, Carbon::parse('2026-11-01')));
    }

    public function test_final_semester_ignores_class_rows_for_that_semester(): void
    {
        $institution = Institution::factory()->create();
        $winter = AcademicSession::factory()->winter()->create([
            'institution_id' => $institution->id,
            'name' => 'Winter',
            'sort_order' => 0,
        ]);
        AcademicSession::factory()->spring()->create([
            'institution_id' => $institution->id,
            'name' => 'Spring',
            'sort_order' => 1,
        ]);

        $program = Program::factory()->create([
            'institution_id' => $institution->id,
            'teaching_semester_count' => 3,
        ]);
        $profile = StudentProfile::factory()->create([
            'institution_id' => $institution->id,
            'program_id' => $program->id,
            'academic_session_id' => $winter->id,
            'start_year' => 2025,
        ]);

        $routine = InstitutionClassRoutine::query()->create([
            'institution_id' => $institution->id,
            'academic_session_id' => $winter->id,
            'session_year' => 2026,
            'window_starts_on' => '2026-10-01',
            'window_ends_on' => '2027-01-31',
            'uploaded_at' => now(),
        ]);

        InstitutionRoutineSlot::query()->create([
            'institution_class_routine_id' => $routine->id,
            'degree_type_id' => $program->degree_type_id,
            'program_id' => $program->id,
            'semester_number' => 3,
            'day' => 'Wed',
            'start_time' => '16:45:00',
            'end_time' => '18:15:00',
            'subject_code' => 'ACC120',
            'subject' => 'Corporate Finance',
        ]);

        $this->assertNull(app(FindValidProgramRoutine::class)->forProfile($profile, Carbon::parse('2026-12-14')));
    }
}
