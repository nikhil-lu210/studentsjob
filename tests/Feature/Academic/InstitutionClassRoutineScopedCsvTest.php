<?php

namespace Tests\Feature\Academic;

use App\Actions\Academic\UploadInstitutionClassRoutine;
use App\Enums\Role;
use App\Livewire\Institute\Academic\ClassRoutine;
use App\Models\AcademicSession;
use App\Models\DegreeType;
use App\Models\Institution;
use App\Models\InstitutionClassRoutine;
use App\Models\Program;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Academic\FindValidProgramRoutine;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class InstitutionClassRoutineScopedCsvTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RoleModel::findOrCreate(Role::Institute->value);
    }

    /**
     * @return array{0: Institution, 1: User, 2: AcademicSession, 3: DegreeType, 4: Program, 5: DegreeType, 6: Program}
     */
    protected function catalog(): array
    {
        $institution = Institution::factory()->create(['is_active' => true]);
        $uploader = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $uploader->assignRole(Role::Institute->value);

        $winter = AcademicSession::factory()->winter()->create([
            'institution_id' => $institution->id,
            'name' => 'Winter',
        ]);
        AcademicSession::factory()->spring()->create([
            'institution_id' => $institution->id,
            'name' => 'Spring',
        ]);

        $msc = DegreeType::factory()->create([
            'institution_id' => $institution->id,
            'name' => 'MSc',
        ]);
        $isdi = Program::factory()->create([
            'institution_id' => $institution->id,
            'degree_type_id' => $msc->id,
            'name' => 'Information Systems & Digital Innovation',
            'teaching_semester_count' => 3,
        ]);

        $bsc = DegreeType::factory()->create([
            'institution_id' => $institution->id,
            'name' => 'BSc',
        ]);
        $cs = Program::factory()->create([
            'institution_id' => $institution->id,
            'degree_type_id' => $bsc->id,
            'name' => 'Computer Science',
            'teaching_semester_count' => 6,
        ]);

        return [$institution, $uploader, $winter, $msc, $isdi, $bsc, $cs];
    }

    protected function scopedCsvHeader(): string
    {
        return 'day,start_time,end_time,degree,program,semester_number,subject_code,subject,location';
    }

    public function test_upload_stores_degree_program_semester_and_subject_fields(): void
    {
        [, $uploader, $winter, , $isdi] = $this->catalog();

        $csv = $this->scopedCsvHeader()."\n"
            .'Mon,10:00,12:00,MSc,Information Systems & Digital Innovation,1,ISDI501,Research Methods,Room B12'."\n";

        $result = app(UploadInstitutionClassRoutine::class)(
            $winter,
            2026,
            UploadedFile::fake()->createWithContent('routine.csv', $csv),
            $uploader,
        );

        $this->assertSame(1, $result['slots']);
        $this->assertDatabaseHas('institution_routine_slots', [
            'day' => 'Mon',
            'program_id' => $isdi->id,
            'semester_number' => 1,
            'subject_code' => 'ISDI501',
            'subject' => 'Research Methods',
            'location' => 'Room B12',
        ]);
    }

    public function test_upload_creates_missing_degree_and_program_then_stores_slot(): void
    {
        [$institution, $uploader, $winter] = $this->catalog();

        $this->assertDatabaseMissing('degree_types', [
            'institution_id' => $institution->id,
            'name' => 'PhD',
        ]);
        $this->assertDatabaseMissing('programs', [
            'institution_id' => $institution->id,
            'name' => 'Accounting & Finance',
        ]);

        $csv = $this->scopedCsvHeader()."\n"
            ."Mon,08:00,09:30,PhD,Accounting & Finance,5,ACC210,Auditing,Room A101\n";

        $result = app(UploadInstitutionClassRoutine::class)(
            $winter,
            2026,
            UploadedFile::fake()->createWithContent('routine.csv', $csv),
            $uploader,
        );

        $this->assertSame(1, $result['slots']);
        $this->assertDatabaseHas('degree_types', [
            'institution_id' => $institution->id,
            'name' => 'PhD',
        ]);
        $this->assertDatabaseHas('programs', [
            'institution_id' => $institution->id,
            'name' => 'Accounting & Finance',
            'is_active' => true,
        ]);

        $program = Program::query()
            ->where('institution_id', $institution->id)
            ->where('name', 'Accounting & Finance')
            ->firstOrFail();

        $this->assertGreaterThanOrEqual(6, (int) $program->teaching_semester_count);
        $this->assertDatabaseHas('institution_routine_slots', [
            'program_id' => $program->id,
            'semester_number' => 5,
            'subject_code' => 'ACC210',
            'subject' => 'Auditing',
        ]);
    }

    public function test_upload_still_requires_semester_number(): void
    {
        [, $uploader, $winter] = $this->catalog();

        try {
            app(UploadInstitutionClassRoutine::class)(
                $winter,
                2026,
                UploadedFile::fake()->createWithContent(
                    'bad2.csv',
                    $this->scopedCsvHeader()."\n"
                    ."Mon,10:00,12:00,MSc,Information Systems & Digital Innovation,,ISDI501,Research Methods,Room B12\n"
                ),
                $uploader,
            );
            $this->fail('Expected semester_number rejection.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('routineFile', $exception->errors());
        }
    }

    public function test_finder_only_matches_slots_for_student_program_and_semester(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-10'));

        [$institution, $uploader, $winter, , $isdi, , $cs] = $this->catalog();

        $csv = $this->scopedCsvHeader()."\n"
            ."Mon,10:00,12:00,MSc,Information Systems & Digital Innovation,1,ISDI501,Research Methods,Room B12\n"
            ."Tue,14:00,16:00,BSc,Computer Science,1,CSC220,Data Structures,Lab L1\n"
            ."Wed,09:00,11:00,MSc,Information Systems & Digital Innovation,2,ISDI601,Thesis Seminar,Room C1\n";

        app(UploadInstitutionClassRoutine::class)(
            $winter,
            2026,
            UploadedFile::fake()->createWithContent('routine.csv', $csv),
            $uploader,
        );

        $isdiStudent = StudentProfile::factory()->create([
            'institution_id' => $institution->id,
            'program_id' => $isdi->id,
            'degree_type_id' => $isdi->degree_type_id,
            'academic_session_id' => $winter->id,
            'start_year' => 2026,
        ]);

        $csStudent = StudentProfile::factory()->create([
            'institution_id' => $institution->id,
            'program_id' => $cs->id,
            'degree_type_id' => $cs->degree_type_id,
            'academic_session_id' => $winter->id,
            'start_year' => 2026,
        ]);

        $finder = app(FindValidProgramRoutine::class);

        $isdiRoutine = $finder->forProfile($isdiStudent, Carbon::parse('2026-11-10'));
        $this->assertNotNull($isdiRoutine);
        $isdiSlots = $finder->slotsForProfile($isdiStudent, Carbon::parse('2026-11-10'));
        $this->assertCount(1, $isdiSlots);
        $this->assertSame('ISDI501', $isdiSlots->first()->subject_code);

        $csSlots = $finder->slotsForProfile($csStudent, Carbon::parse('2026-11-10'));
        $this->assertCount(1, $csSlots);
        $this->assertSame('CSC220', $csSlots->first()->subject_code);

        Carbon::setTestNow();
    }

    public function test_finder_returns_null_when_published_routine_has_no_slots_for_student_cohort(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-10'));

        [$institution, $uploader, $winter, , $isdi, , $cs] = $this->catalog();

        $csv = $this->scopedCsvHeader()."\n"
            ."Tue,14:00,16:00,BSc,Computer Science,1,CSC220,Data Structures,Lab L1\n";

        app(UploadInstitutionClassRoutine::class)(
            $winter,
            2026,
            UploadedFile::fake()->createWithContent('routine.csv', $csv),
            $uploader,
        );

        $isdiStudent = StudentProfile::factory()->create([
            'institution_id' => $institution->id,
            'program_id' => $isdi->id,
            'degree_type_id' => $isdi->degree_type_id,
            'academic_session_id' => $winter->id,
            'start_year' => 2026,
        ]);

        $this->assertNull(
            app(FindValidProgramRoutine::class)->forProfile($isdiStudent, Carbon::parse('2026-11-10'))
        );

        Carbon::setTestNow();
    }

    public function test_class_routine_livewire_accepts_scoped_csv(): void
    {
        [, $officer, $winter] = $this->catalog();

        $csv = $this->scopedCsvHeader()."\n"
            ."Tue,14:00,16:00,MSc,Information Systems & Digital Innovation,1,ISDI502,Seminar,Lab\n";

        Livewire::actingAs($officer)
            ->test(ClassRoutine::class)
            ->set('sessionYear', '2026')
            ->set('academicSessionId', (string) $winter->id)
            ->set('routineFile', UploadedFile::fake()->createWithContent('routine.csv', $csv))
            ->call('uploadRoutine')
            ->assertHasNoErrors();

        $this->assertTrue(
            InstitutionClassRoutine::query()
                ->where('academic_session_id', $winter->id)
                ->where('session_year', 2026)
                ->exists()
        );
        $this->assertDatabaseHas('institution_routine_slots', [
            'subject_code' => 'ISDI502',
            'semester_number' => 1,
        ]);
    }
}
