<?php

namespace Tests\Feature\Student;

use App\Enums\DocumentsStatus;
use App\Enums\Role;
use App\Models\Institution;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\Student\StudentDocumentReviewer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class DocumentReviewTest extends TestCase
{
    use RefreshDatabase;

    private const REJECTION_REASON = 'Passport image is unreadable.';

    protected function setUp(): void
    {
        parent::setUp();

        config(['student_documents.storage_disk' => 'private']);
        Storage::fake('private');

        foreach ([Role::Student, Role::Institute, Role::Superadmin, Role::Employer] as $role) {
            RoleModel::findOrCreate($role->value);
        }
    }

    public function test_approve_sets_review_metadata_and_logs_documents_approved_activity(): void
    {
        [, $profile] = $this->studentWithDocument('approve-me.pdf', 'zeta');
        $staff = User::factory()->create();
        $staff->assignRole(Role::Institute->value);

        app(StudentDocumentReviewer::class)->approve($staff, $profile);

        $profile->refresh();

        $this->assertSame(DocumentsStatus::Approved, $profile->documents_status);
        $this->assertSame($staff->id, $profile->documents_reviewed_by);
        $this->assertNotNull($profile->documents_reviewed_at);
        $this->assertNull($profile->documents_rejection_reason);

        $this->assertDatabaseHas('activity_log', [
            'event' => 'documents_approved',
            'subject_type' => StudentProfile::class,
            'subject_id' => $profile->id,
            'causer_id' => $staff->id,
        ]);

        $this->assertReviewActivityExcludesSensitiveIdentifiers($profile);
    }

    public function test_reject_with_empty_reason_fails_validation(): void
    {
        [, $profile] = $this->studentWithDocument('empty-reason.pdf', 'eta');
        $staff = User::factory()->create();
        $staff->assignRole(Role::Superadmin->value);

        $this->expectException(ValidationException::class);

        try {
            app(StudentDocumentReviewer::class)->reject($staff, $profile, '   ');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('reason', $exception->errors());

            throw $exception;
        }
    }

    public function test_non_staff_cannot_download_via_staff_route(): void
    {
        [$student, $profile] = $this->studentWithDocument('no-staff.pdf', 'theta');

        $this->actingAs($student)
            ->get(route('staff.documents.download', ['studentProfile' => $profile->id, 'kind' => 'passport']))
            ->assertForbidden();

        $employer = User::factory()->create();
        $employer->assignRole(Role::Employer->value);

        $this->actingAs($employer)
            ->get(route('staff.documents.download', ['studentProfile' => $profile->id, 'kind' => 'passport']))
            ->assertForbidden();
    }

    public function test_student_cannot_download_another_students_document(): void
    {
        [$studentA, $profileA] = $this->studentWithDocument('student-a.pdf', 'alpha');
        [$studentB] = $this->studentWithDocument('student-b.pdf', 'beta');

        $this->actingAs($studentA)
            ->get(route('student.documents.download', ['studentProfile' => $profileA->id, 'kind' => 'passport']))
            ->assertOk();

        $this->actingAs($studentB)
            ->get(route('student.documents.download', ['studentProfile' => $profileA->id, 'kind' => 'passport']))
            ->assertForbidden();
    }

    public function test_staff_can_download_student_documents_and_access_is_logged(): void
    {
        $institution = Institution::factory()->create();
        [, $profile] = $this->studentWithDocument('staff-view.pdf', 'gamma', $institution);

        $staff = User::factory()->create(['institution_id' => $institution->id]);
        $staff->assignRole(Role::Institute->value);

        $this->actingAs($staff)
            ->get(route('staff.documents.download', ['studentProfile' => $profile->id, 'kind' => 'passport']))
            ->assertOk();

        $this->assertSame(
            1,
            DB::table('activity_log')->where('event', 'document_downloaded')->count(),
        );
    }

    public function test_reject_sets_review_metadata_and_student_sees_reason(): void
    {
        [$student, $profile] = $this->studentWithDocument('reject-me.pdf', 'delta');
        $staff = User::factory()->create();
        $staff->assignRole(Role::Superadmin->value);

        app(StudentDocumentReviewer::class)->reject($staff, $profile, self::REJECTION_REASON);

        $profile->refresh();

        $this->assertSame(DocumentsStatus::Rejected, $profile->documents_status);
        $this->assertSame($staff->id, $profile->documents_reviewed_by);
        $this->assertNotNull($profile->documents_reviewed_at);
        $this->assertSame(self::REJECTION_REASON, $profile->documents_rejection_reason);

        $this->actingAs($student)
            ->get(route('student.overview'))
            ->assertOk()
            ->assertSee(self::REJECTION_REASON, false);

        $this->assertReviewActivityExcludesSensitiveIdentifiers($profile);
    }

    public function test_resubmit_after_rejection_returns_to_pending(): void
    {
        [, $profile] = $this->studentWithDocument('resubmit.pdf', 'epsilon');
        $staff = User::factory()->create();
        $staff->assignRole(Role::Institute->value);

        app(StudentDocumentReviewer::class)->reject($staff, $profile, self::REJECTION_REASON);

        $profile->update(['passport_no' => 'NEW-PASS-9001']);

        $profile->refresh();
        $this->assertSame(DocumentsStatus::Pending, $profile->documents_status);
        $this->assertNull($profile->documents_rejection_reason);
    }

    public function test_editing_identity_on_approved_profile_resets_to_pending(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::Student->value);

        $path = 'student-documents/'.$user->id.'/approved.pdf';
        Storage::disk('private')->put($path, 'approved-contents');

        $profile = StudentProfile::factory()->documentsApproved()->for($user)->create([
            'passport_document_path' => $path,
        ]);

        $profile->update(['passport_document_path' => 'student-documents/'.$user->id.'/replaced.pdf']);

        $profile->refresh();
        $this->assertSame(DocumentsStatus::Pending, $profile->documents_status);
        $this->assertNull($profile->documents_reviewed_by);
    }

    /**
     * @return array{0: User, 1: StudentProfile}
     */
    private function studentWithDocument(string $filename, string $passportSuffix, ?Institution $institution = null): array
    {
        $user = User::factory()->create([
            'institution_id' => $institution?->id,
        ]);
        $user->assignRole(Role::Student->value);

        $path = 'student-documents/'.$user->id.'/'.$filename;
        Storage::disk('private')->put($path, 'pdf-contents-'.$passportSuffix);

        $profile = StudentProfile::factory()->completed()->for($user)->create([
            'institution_id' => $institution?->id,
            'passport_document_path' => $path,
            'passport_no' => 'TEST-'.$passportSuffix,
        ]);

        return [$user, $profile];
    }

    private function assertReviewActivityExcludesSensitiveIdentifiers(StudentProfile $profile): void
    {
        $payload = json_encode(DB::table('activity_log')->get()->all(), JSON_THROW_ON_ERROR);

        $this->assertStringNotContainsString($profile->passport_no, $payload);

        if (filled($profile->residence_doc_no)) {
            $this->assertStringNotContainsString($profile->residence_doc_no, $payload);
        }
    }
}
