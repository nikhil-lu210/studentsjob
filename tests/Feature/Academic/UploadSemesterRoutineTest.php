<?php

namespace Tests\Feature\Academic;

use App\Actions\Academic\UploadSemesterRoutine;
use App\Enums\IntakeSemesterKind;
use App\Enums\Role;
use App\Models\Intake;
use App\Models\IntakeSemester;
use App\Models\ScheduleException;
use App\Models\SemesterRoutine;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class UploadSemesterRoutineTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RoleModel::findOrCreate(Role::Institute->value);
    }

    public function test_upload_publishes_slots_and_rejects_formula_cells(): void
    {
        $semester = IntakeSemester::factory()->create([
            'kind' => IntakeSemesterKind::Teaching,
        ]);
        $uploader = User::factory()->create();

        $csv = "day,start_time,end_time,course_code,course_title,location\n"
            ."Mon,10:00,12:00,ISDI501,Research Methods,Room B12\n";

        $file = UploadedFile::fake()->createWithContent('routine.csv', $csv);

        $result = app(UploadSemesterRoutine::class)($semester, $file, $uploader);

        $this->assertSame(1, $result['slots']);
        $this->assertDatabaseHas('semester_routines', [
            'intake_semester_id' => $semester->id,
        ]);
        $this->assertDatabaseHas('routine_slots', [
            'day' => 'Mon',
            'course_title' => 'Research Methods',
        ]);

        $bad = UploadedFile::fake()->createWithContent(
            'bad.csv',
            "day,start_time,end_time,course_code,course_title,location\n"
            ."Mon,10:00,12:00,=CMD(),Research Methods,Room B12\n"
        );

        try {
            app(UploadSemesterRoutine::class)($semester, $bad, $uploader);
            $this->fail('Expected formula rejection.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('routineFile', $exception->errors());
        }
    }

    public function test_reupload_flags_mismatched_approved_exceptions(): void
    {
        Notification::fake();

        $semester = IntakeSemester::factory()->create([
            'kind' => IntakeSemesterKind::Teaching,
        ]);
        $uploader = User::factory()->create();
        $profile = StudentProfile::factory()->create([
            'intake_id' => $semester->intake_id,
        ]);

        ScheduleException::query()->create([
            'student_profile_id' => $profile->id,
            'intake_semester_id' => $semester->id,
            'status' => ScheduleException::STATUS_APPROVED,
            'action' => 'change',
            'day' => 'Mon',
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'course_title' => 'Old slot',
            'needs_review' => false,
        ]);

        $csv = "day,start_time,end_time,course_code,course_title,location\n"
            ."Tue,14:00,16:00,ISDI502,New Course,Lab\n";
        $file = UploadedFile::fake()->createWithContent('routine.csv', $csv);

        $result = app(UploadSemesterRoutine::class)($semester, $file, $uploader);

        $this->assertSame(1, $result['exceptions_flagged']);
        $this->assertTrue(ScheduleException::query()->first()->needs_review);
    }

    public function test_empty_csv_publishes_zero_slot_routine(): void
    {
        $semester = IntakeSemester::factory()->create([
            'kind' => IntakeSemesterKind::Teaching,
        ]);
        $uploader = User::factory()->create();
        $file = UploadedFile::fake()->createWithContent(
            'empty.csv',
            "day,start_time,end_time,course_code,course_title,location\n"
        );

        $result = app(UploadSemesterRoutine::class)($semester, $file, $uploader);

        $this->assertSame(0, $result['slots']);
        $this->assertTrue(SemesterRoutine::query()->where('intake_semester_id', $semester->id)->exists());
    }
}
