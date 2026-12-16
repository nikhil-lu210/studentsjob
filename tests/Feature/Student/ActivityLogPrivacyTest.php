<?php

namespace Tests\Feature\Student;

use App\Enums\Role;
use App\Enums\StudentStatus;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class ActivityLogPrivacyTest extends TestCase
{
    use RefreshDatabase;

    private const PASSPORT_NO = 'SYN-PASS-88321';

    private const RESIDENCE_DOC_NO = 'SYN-RES-44109';

    protected function setUp(): void
    {
        parent::setUp();

        RoleModel::findOrCreate(Role::Student->value);
    }

    public function test_activity_log_never_contains_sensitive_identifiers(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::Student->value);

        $passportPath = 'student-documents/'.$user->id.'/passport.pdf';
        Storage::disk('local')->put($passportPath, '%PDF-1.4 synthetic');

        $profile = StudentProfile::factory()->for($user)->incomplete()->create([
            'passport_no' => self::PASSPORT_NO,
            'residence_doc_no' => self::RESIDENCE_DOC_NO,
            'passport_document_path' => $passportPath,
            'phone' => '+35799111222',
        ]);

        $profile->update([
            'student_status' => StudentStatus::Eu,
            'onboarding_step' => 2,
        ]);

        $this->actingAs($user)
            ->get(route('student.documents.download', [
                'studentProfile' => $profile,
                'kind' => 'passport',
            ]))
            ->assertOk();

        $activityPayload = json_encode(DB::table('activity_log')->get()->all(), JSON_THROW_ON_ERROR);

        $this->assertStringNotContainsString(self::PASSPORT_NO, $activityPayload);
        $this->assertStringNotContainsString(self::RESIDENCE_DOC_NO, $activityPayload);
        $this->assertStringNotContainsString($passportPath, $activityPayload);
        $this->assertStringNotContainsString('+35799111222', $activityPayload);
        $this->assertGreaterThan(0, DB::table('activity_log')->count());
    }
}
