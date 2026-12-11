<?php

namespace Tests\Feature\Academic;

use App\Actions\Academic\UploadInstitutionClassRoutine;
use App\Enums\Role;
use App\Livewire\Institute\Academic\ClassRoutine;
use App\Models\AcademicSession;
use App\Models\InstitutionClassRoutine;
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

    public function test_upload_publishes_institute_session_routine(): void
    {
        $uploader = User::factory()->create();
        $session = AcademicSession::factory()->winter()->create([
            'institution_id' => $uploader->institution_id ?? \App\Models\Institution::factory()->create()->id,
            'name' => 'Winter',
        ]);
        $uploader->forceFill(['institution_id' => $session->institution_id])->save();

        $csv = "day,start_time,end_time,course_code,course_title,location\n"
            ."Mon,10:00,12:00,ISDI501,Research Methods,Room B12\n";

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
            'course_title' => 'Research Methods',
        ]);

        $bad = UploadedFile::fake()->createWithContent(
            'bad.csv',
            "day,start_time,end_time,course_code,course_title,location\n"
            ."Mon,10:00,12:00,=CMD(),Research Methods,Room B12\n"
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
        RoleModel::findOrCreate(Role::Institute->value);
        $institution = \App\Models\Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        $session = AcademicSession::factory()->winter()->create([
            'institution_id' => $institution->id,
            'name' => 'Winter',
        ]);

        $csv = "day,start_time,end_time,course_code,course_title,location\n"
            ."Tue,14:00,16:00,ISDI502,Seminar,Lab\n";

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
