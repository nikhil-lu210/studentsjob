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
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class UploadProgramSemesterRoutineTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RoleModel::findOrCreate(Role::Institute->value);
    }

    /**
     * @return array{0: User, 1: AcademicSession, 2: Program}
     */
    protected function officerWithCatalog(): array
    {
        $institution = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        $session = AcademicSession::factory()->winter()->create([
            'institution_id' => $institution->id,
            'name' => 'Winter',
        ]);

        $degree = DegreeType::factory()->create([
            'institution_id' => $institution->id,
            'name' => 'MSc',
        ]);
        $program = Program::factory()->create([
            'institution_id' => $institution->id,
            'degree_type_id' => $degree->id,
            'name' => 'Information Systems & Digital Innovation',
            'teaching_semester_count' => 3,
        ]);

        return [$officer, $session, $program];
    }

    public function test_upload_publishes_institute_session_routine(): void
    {
        [$uploader, $session, $program] = $this->officerWithCatalog();

        $csv = "day,start_time,end_time,degree,program,semester_number,subject_code,subject,location\n"
            ."Mon,10:00,12:00,MSc,Information Systems & Digital Innovation,1,ISDI501,Research Methods,Room B12\n";

        $file = UploadedFile::fake()->createWithContent('routine.csv', $csv);

        $result = app(UploadInstitutionClassRoutine::class)($session, 2025, $file, $uploader);

        $this->assertSame(1, $result['slots']);
        $this->assertTrue(
            InstitutionClassRoutine::query()
                ->where('institution_id', $session->institution_id)
                ->where('academic_session_id', $session->id)
                ->where('session_year', 2025)
                ->exists()
        );
        $this->assertDatabaseHas('institution_routine_slots', [
            'day' => 'Mon',
            'program_id' => $program->id,
            'semester_number' => 1,
            'subject' => 'Research Methods',
        ]);

        $bad = UploadedFile::fake()->createWithContent(
            'bad.csv',
            "day,start_time,end_time,degree,program,semester_number,subject_code,subject,location\n"
            ."Mon,10:00,12:00,MSc,Information Systems & Digital Innovation,1,=CMD(),Research Methods,Room B12\n"
        );

        try {
            app(UploadInstitutionClassRoutine::class)($session, 2025, $bad, $uploader);
            $this->fail('Expected formula rejection.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('routineFile', $exception->errors());
        }
    }

    public function test_class_routine_livewire_upload(): void
    {
        [$officer, $session] = $this->officerWithCatalog();

        $csv = "day,start_time,end_time,degree,program,semester_number,subject_code,subject,location\n"
            ."Tue,14:00,16:00,MSc,Information Systems & Digital Innovation,1,ISDI502,Seminar,Lab\n";

        Livewire::actingAs($officer)
            ->test(ClassRoutine::class)
            ->set('sessionYear', '2026')
            ->set('academicSessionId', (string) $session->id)
            ->set('routineFile', UploadedFile::fake()->createWithContent('routine.csv', $csv))
            ->call('uploadRoutine')
            ->assertHasNoErrors();

        $this->assertTrue(
            InstitutionClassRoutine::query()
                ->where('academic_session_id', $session->id)
                ->where('session_year', 2026)
                ->exists()
        );
    }
}
