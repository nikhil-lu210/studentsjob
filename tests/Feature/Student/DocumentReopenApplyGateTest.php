<?php

namespace Tests\Feature\Student;

use App\Enums\ApplicationStatus;
use App\Enums\DocumentsStatus;
use App\Enums\Role;
use App\Livewire\Student\Overview;
use App\Models\JobApplication;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Student\StudentCanApply;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class DocumentReopenApplyGateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RoleModel::findOrCreate(Role::Student->value);
    }

    protected function studentWithProfile(callable $profileState): User
    {
        $user = User::factory()->create();
        $user->assignRole(Role::Student->value);
        $profileState(StudentProfile::factory()->for($user));

        return $user->fresh();
    }

    public function test_student_cannot_apply_when_documents_are_pending(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->completed()->create());

        $this->assertFalse(StudentCanApply::check($user));
    }

    public function test_student_cannot_apply_when_documents_are_rejected(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsRejected()->create());

        $this->assertFalse(StudentCanApply::check($user));
    }

    public function test_student_can_apply_when_documents_are_approved(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());

        $this->assertTrue(StudentCanApply::check($user));
    }

    public function test_identity_change_after_approval_reopens_documents_and_blocks_apply(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->completed()->create());
        $profile = $user->studentProfile;

        $profile->passport_no = 'SYNTH-PASS-1001';
        $profile->passport_document_path = 'private/passports/synth-one.pdf';
        $profile->save();

        $profile->documents_status = DocumentsStatus::Approved;
        $profile->documents_reviewed_at = now();
        $profile->save();

        $this->assertTrue(StudentCanApply::check($user->fresh()));

        $profile->passport_no = 'SYNTH-PASS-9999';
        $profile->save();
        $profile->refresh();

        $this->assertSame(DocumentsStatus::Pending, $profile->documents_status);
        $this->assertNull($profile->documents_reviewed_at);
        $this->assertFalse(StudentCanApply::check($user->fresh()));
    }

    public function test_overview_shows_exact_apply_blocked_copy_when_documents_not_approved(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->completed()->create());

        Livewire::actingAs($user)
            ->test(Overview::class)
            ->assertSee(StudentCanApply::APPLY_BLOCKED_MESSAGE, false);
    }

    public function test_accepted_application_stays_accepted_when_documents_reopen(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->completed()->create());
        $profile = $user->studentProfile;

        $profile->passport_no = 'SYNTH-PASS-2001';
        $profile->passport_document_path = 'private/passports/synth-two.pdf';
        $profile->save();

        $profile->documents_status = DocumentsStatus::Approved;
        $profile->documents_reviewed_at = now();
        $profile->save();

        $application = JobApplication::factory()->accepted()->create([
            'student_profile_id' => $profile->id,
        ]);

        $profile->passport_no = 'SYNTH-PASS-2999';
        $profile->save();
        $profile->refresh();
        $application->refresh();

        $this->assertSame(DocumentsStatus::Pending, $profile->documents_status);
        $this->assertFalse(StudentCanApply::check($user->fresh()));
        $this->assertSame(ApplicationStatus::Accepted, $application->status);
        $this->assertSame($profile->id, $application->student_profile_id);
    }
}
