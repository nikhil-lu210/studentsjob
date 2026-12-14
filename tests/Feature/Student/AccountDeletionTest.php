<?php

namespace Tests\Feature\Student;

use App\Enums\Role;
use App\Livewire\Institute\StudentShow;
use App\Models\Institution;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\Student\DocumentAccessLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class AccountDeletionTest extends TestCase
{
    use RefreshDatabase;

    private const PASSPORT_PATH = 'student-documents/1/passport.pdf';

    private const ORPHAN_PATH = 'student-documents/99/orphan.pdf';

    protected function setUp(): void
    {
        parent::setUp();

        config(['student_documents.storage_disk' => 'private']);
        Storage::fake('private');

        RoleModel::findOrCreate(Role::Student->value);
        RoleModel::findOrCreate(Role::Institute->value);
    }

    public function test_deleting_account_purges_profile_graph_and_private_files(): void
    {
        $institution = Institution::factory()->create(['is_active' => true, 'domain' => 'nup.ac.cy']);
        $user = User::factory()->create([
            'institution_id' => $institution->id,
            'email' => 'student@nup.ac.cy',
        ]);
        $user->assignRole(Role::Student->value);

        $passportPath = 'student-documents/'.$user->id.'/passport.pdf';
        $replacedPath = 'student-documents/'.$user->id.'/old-passport.pdf';
        Storage::disk('private')->put($passportPath, '%PDF passport');
        Storage::disk('private')->put($replacedPath, '%PDF old');

        $profile = StudentProfile::factory()->for($user)->completed()->create([
            'institution_id' => $institution->id,
            'passport_document_path' => $passportPath,
            'passport_no' => 'DEL-PASS-001',
        ]);

        $education = $profile->educations()->create([
            'institution' => 'Neapolis University Pafos',
            'is_current_nup_enrolment' => true,
        ]);

        $profile->skills()->create(['name' => 'PHP']);

        $staff = User::factory()->create([
            'institution_id' => $institution->id,
            'email' => 'career@nup.ac.cy',
        ]);
        $staff->assignRole(Role::Institute->value);

        app(DocumentAccessLogger::class)->logDownload(
            $staff,
            $profile,
            'passport',
            Request::create('/test', 'GET', server: ['REMOTE_ADDR' => '203.0.113.1', 'HTTP_USER_AGENT' => 'TestAgent']),
        );

        $this->actingAs($user);

        Livewire::test('settings.delete-user-form')
            ->set('password', 'password')
            ->call('deleteUser')
            ->assertHasErrors(['password']);

        $this->assertNotNull($user->fresh());

        $this->actingAs($staff);

        Livewire::test(StudentShow::class, ['profile' => $profile->id])
            ->call('deleteStudent')
            ->assertRedirect(route('institute.students'));

        $this->assertNull($user->fresh());
        $this->assertDatabaseMissing('student_profiles', ['id' => $profile->id]);
        $this->assertDatabaseMissing('student_educations', ['id' => $education->id]);
        $this->assertDatabaseMissing('student_skills', ['student_profile_id' => $profile->id]);
        Storage::disk('private')->assertMissing($passportPath);
        Storage::disk('private')->assertMissing($replacedPath);

        $row = DB::table('activity_log')->where('event', 'document_downloaded')->first();

        $this->assertNotNull($row);
        $this->assertSame($staff->id, $row->causer_id);
        $this->assertNull($row->subject_id);
        $this->assertSame('{}', $row->properties);
        $this->assertStringNotContainsString('203.0.113.1', json_encode($row, JSON_THROW_ON_ERROR));
    }

    public function test_orphan_purge_command_removes_unreferenced_files_and_keeps_referenced(): void
    {
        $user = User::factory()->create();
        $referenced = 'student-documents/'.$user->id.'/kept.pdf';

        Storage::disk('private')->put($referenced, 'kept');
        Storage::disk('private')->put(self::ORPHAN_PATH, 'orphan');

        StudentProfile::factory()->for($user)->completed()->create([
            'passport_document_path' => $referenced,
        ]);

        Artisan::call('student:purge-orphan-documents');

        Storage::disk('private')->assertExists($referenced);
        Storage::disk('private')->assertMissing(self::ORPHAN_PATH);
    }
}
