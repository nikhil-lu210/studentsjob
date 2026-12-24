<?php

namespace Tests\Feature\Institute;

use App\Enums\DocumentsStatus;
use App\Enums\Role;
use App\Enums\StudentStatus;
use App\Livewire\Institute\StudentShow;
use App\Models\AcademicSession;
use App\Models\DegreeType;
use App\Models\Institution;
use App\Models\Program;
use App\Models\StudentProfile;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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
            'name' => 'Synthetic Student 001',
            'email' => 'student001@nup.ac.cy',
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
            'student_id' => 'SYN10001',
            'house_address' => '1 Synthetic Street, Example Campus, Paphos',
            'phone' => '+357 99 000001',
            'preferred_contact_method' => 'whatsapp',
            'max_weekly_hours' => 20,
        ]);

        $this->actingAs($officer);

        Livewire::test(StudentShow::class, ['profile' => $profile->id])
            ->call('startEditing')
            ->set('name', 'Updated Student')
            ->set('email', 'student001.updated@nup.ac.cy')
            ->set('phone', '+357 99 111111')
            ->call('saveStudent')
            ->assertHasNoErrors();

        $student->refresh();
        $profile->refresh();

        $this->assertSame('Updated Student', $student->name);
        $this->assertSame('student001.updated@nup.ac.cy', $student->email);
        $this->assertSame('+357 99 111111', $profile->phone);
    }

    public function test_saving_programme_and_contact_keeps_approved_documents(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);
        RoleModel::findOrCreate(Role::Student->value);

        $institution = Institution::factory()->create([
            'is_active' => true,
            'domain' => 'nup.ac.cy',
        ]);
        $officer = User::factory()->create(['institution_id' => $institution->id]);
        $officer->assignRole(Role::Institute->value);

        $student = User::factory()->create([
            'institution_id' => $institution->id,
            'email' => 'student001@nup.ac.cy',
        ]);
        $student->assignRole(Role::Student->value);

        $degree = DegreeType::factory()->create(['institution_id' => $institution->id, 'name' => 'BSc']);
        $program = Program::factory()->create([
            'institution_id' => $institution->id,
            'degree_type_id' => $degree->id,
            'name' => 'Accounting & Finance',
            'teaching_semester_count' => 3,
        ]);
        $other = Program::factory()->create([
            'institution_id' => $institution->id,
            'degree_type_id' => $degree->id,
            'name' => 'Computer Science',
            'teaching_semester_count' => 8,
        ]);
        $session = AcademicSession::factory()->winter()->create([
            'institution_id' => $institution->id,
            'name' => 'Winter',
        ]);

        $profile = StudentProfile::factory()->documentsApproved()->create([
            'user_id' => $student->id,
            'institution_id' => $institution->id,
            'degree_type_id' => $degree->id,
            'program_id' => $program->id,
            'academic_session_id' => $session->id,
            'start_year' => 2025,
            'student_status' => StudentStatus::ThirdCountry,
            'student_id' => 'SYN10001',
            'house_address' => '1 Synthetic Street, Example Campus, Paphos',
            'phone' => '+357 99 000001',
            'preferred_contact_method' => 'whatsapp',
            'max_weekly_hours' => 20,
            'profile_completed_at' => now(),
        ]);

        $profile->update(['passport_no' => 'P00000001']);
        StudentProfile::query()->whereKey($profile->id)->update([
            'documents_status' => DocumentsStatus::Approved->value,
        ]);
        $profile->refresh();

        $this->actingAs($officer);

        Livewire::test(StudentShow::class, ['profile' => $profile->id])
            ->call('startEditing')
            ->set('program_id', $other->id)
            ->set('preferred_contact_method', 'email')
            ->set('secondary_phone', '+357 99 000099')
            ->call('saveStudent')
            ->assertHasNoErrors();

        $profile->refresh();

        $this->assertSame($other->id, $profile->program_id);
        $this->assertSame('email', $profile->preferred_contact_method);
        $this->assertSame('+357 99 000099', $profile->secondary_phone);
        $this->assertSame(DocumentsStatus::Approved, $profile->documents_status);
        $this->assertSame('Computer Science', $profile->educations()->first()?->programme);
    }

    public function test_a_student_who_finished_every_semester_becomes_an_alumnus(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-14'));

        RoleModel::findOrCreate(Role::Institute->value);
        RoleModel::findOrCreate(Role::Student->value);
        RoleModel::findOrCreate(Role::Alumni->value);

        $institution = Institution::factory()->create(['domain' => 'nup.ac.cy']);
        $officer = User::factory()->create(['institution_id' => $institution->id]);
        $officer->assignRole(Role::Institute->value);

        $student = User::factory()->create([
            'institution_id' => $institution->id,
            'email' => 'finished@nup.ac.cy',
        ]);
        $student->assignRole(Role::Student->value);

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
        $degree = DegreeType::factory()->create(['institution_id' => $institution->id, 'name' => 'BSc']);
        $program = Program::factory()->create([
            'institution_id' => $institution->id,
            'degree_type_id' => $degree->id,
            'teaching_semester_count' => 3,
        ]);

        $profile = StudentProfile::factory()->completed()->create([
            'user_id' => $student->id,
            'institution_id' => $institution->id,
            'degree_type_id' => $degree->id,
            'program_id' => $program->id,
            'academic_session_id' => $winter->id,
            'start_year' => 2024,
            'student_status' => StudentStatus::Cypriot,
            'student_id' => 'FIN10001',
            'house_address' => 'Harbour Street',
            'phone' => '+357 99 100001',
            'preferred_contact_method' => 'email',
            'max_weekly_hours' => 20,
        ]);

        $this->actingAs($officer);

        Livewire::test(StudentShow::class, ['profile' => $profile->id])
            ->assertSee('Alumni');

        $this->assertTrue($student->fresh()->hasRole(Role::Alumni->value));
        $this->assertFalse($student->fresh()->hasRole(Role::Student->value));

        Carbon::setTestNow();
    }

    public function test_institute_can_upload_a_cv_and_the_student_can_download_it(): void
    {
        Storage::fake('private');
        RoleModel::findOrCreate(Role::Institute->value);
        RoleModel::findOrCreate(Role::Student->value);

        $institution = Institution::factory()->create(['is_active' => true, 'domain' => 'nup.ac.cy']);
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        $student = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $student->assignRole(Role::Student->value);

        $profile = StudentProfile::factory()->completed()->create([
            'user_id' => $student->id,
            'institution_id' => $institution->id,
            'documents_status' => DocumentsStatus::Approved,
        ]);

        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
        $file = UploadedFile::fake()->createWithContent('cv.png', $png);

        Livewire::actingAs($officer)
            ->test(StudentShow::class, ['profile' => $profile->id])
            ->call('showTab', 'documents')
            ->assertSee('CV')
            ->assertSee('Certificates')
            ->assertSee('Transcripts')
            ->set('cv_upload', $file)
            ->assertHasNoErrors();

        $path = $profile->fresh()->cv_path;
        $this->assertNotNull($path);
        Storage::disk('private')->assertExists($path);
        $this->assertSame(DocumentsStatus::Approved, $profile->fresh()->documents_status);

        $this->actingAs($student)
            ->get(route('student.documents.download', ['studentProfile' => $profile, 'kind' => 'cv']))
            ->assertOk();
    }
}
