<?php

namespace Tests\Feature\Institute;

use App\Enums\DocumentsStatus;
use App\Enums\Role;
use App\Enums\StudentStatus;
use App\Livewire\Institute\Approvals\Students;
use App\Livewire\Institute\StudentShow;
use App\Models\AcademicSession;
use App\Models\DegreeType;
use App\Models\Institution;
use App\Models\InstitutionClassRoutine;
use App\Models\InstitutionRoutineSlot;
use App\Models\Program;
use App\Models\StudentProfile;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class StudentDocumentApprovalReviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RoleModel::findOrCreate(Role::Institute->value);
        RoleModel::findOrCreate(Role::Student->value);
    }

    /**
     * @return array{0: User, 1: StudentProfile, 2: Institution}
     */
    protected function officerWithPendingStudent(): array
    {
        $institution = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        $degree = DegreeType::factory()->create([
            'institution_id' => $institution->id,
            'name' => 'BSc',
        ]);
        $program = Program::factory()->create([
            'institution_id' => $institution->id,
            'degree_type_id' => $degree->id,
            'name' => 'Accounting & Finance',
        ]);
        $session = AcademicSession::factory()->winter()->create([
            'institution_id' => $institution->id,
            'name' => 'Winter',
        ]);

        $student = User::factory()->create([
            'institution_id' => $institution->id,
            'name' => 'Synthetic Student 001',
            'email' => 'student001@example.test',
            'email_verified_at' => now(),
        ]);
        $student->assignRole(Role::Student->value);

        $profile = StudentProfile::factory()->completed()->create([
            'user_id' => $student->id,
            'institution_id' => $institution->id,
            'degree_type_id' => $degree->id,
            'program_id' => $program->id,
            'academic_session_id' => $session->id,
            'start_year' => 2026,
            'student_id' => 'SYN10001',
            'student_status' => StudentStatus::ThirdCountry,
            'documents_status' => DocumentsStatus::Pending,
            'profile_completed_at' => now(),
            'passport_document_path' => 'students/docs/passport.pdf',
        ]);

        return [$officer, $profile, $institution];
    }

    public function test_approvals_table_shows_programme_and_session(): void
    {
        [$officer] = $this->officerWithPendingStudent();

        $this->actingAs($officer)
            ->get(route('institute.approvals.students'))
            ->assertOk()
            ->assertSeeText('Synthetic Student 001')
            ->assertSeeText('SYN10001')
            ->assertSeeText('BSc')
            ->assertSeeText('Accounting & Finance')
            ->assertSeeText('Winter')
            ->assertSeeText('2026');
    }

    public function test_directory_shows_view_for_approved_student(): void
    {
        [$officer, $profile] = $this->officerWithPendingStudent();
        $profile->update(['documents_status' => DocumentsStatus::Approved]);

        $this->actingAs($officer)
            ->get(route('institute.students'))
            ->assertOk()
            ->assertSeeText('Synthetic Student 001')
            ->assertSeeText('View')
            ->assertDontSee('>—<');
    }

    public function test_profile_page_shows_details_and_actions(): void
    {
        [$officer, $profile] = $this->officerWithPendingStudent();

        $this->actingAs($officer)
            ->get(route('institute.students.show', $profile).'?tab=academic')
            ->assertOk()
            ->assertSeeText('Synthetic Student 001')
            ->assertSeeText('Accounting & Finance')
            ->assertSeeText('Approve')
            ->assertSeeText('Reject')
            ->assertSeeText('Class routine');
    }

    public function test_profile_shows_current_semester_class_routine(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-10'));

        [$officer, $profile] = $this->officerWithPendingStudent();
        $winter = AcademicSession::query()->findOrFail($profile->academic_session_id);

        $routine = InstitutionClassRoutine::query()->create([
            'institution_id' => $profile->institution_id,
            'academic_session_id' => $winter->id,
            'session_year' => 2026,
            'window_starts_on' => '2026-10-01',
            'window_ends_on' => '2027-01-31',
            'uploaded_at' => now(),
        ]);

        InstitutionRoutineSlot::query()->create([
            'institution_class_routine_id' => $routine->id,
            'degree_type_id' => $profile->degree_type_id,
            'program_id' => $profile->program_id,
            'semester_number' => 1,
            'day' => 'Mon',
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'subject_code' => 'ACC210',
            'subject' => 'Auditing',
            'location' => 'Room A101',
        ]);

        $this->actingAs($officer)
            ->get(route('institute.students.show', $profile).'?tab=academic')
            ->assertOk()
            ->assertSeeText('Class routine')
            ->assertSeeText('Auditing')
            ->assertSeeText('ACC210')
            ->assertSeeText('Room A101')
            ->assertSeeText('10:00');

        Carbon::setTestNow();
    }

    public function test_officer_can_approve_from_profile_modal(): void
    {
        [$officer, $profile] = $this->officerWithPendingStudent();

        Livewire::actingAs($officer)
            ->test(StudentShow::class, ['profile' => $profile])
            ->call('openApproveModal')
            ->call('approve')
            ->assertHasNoErrors();

        $this->assertSame(DocumentsStatus::Approved, $profile->fresh()->documents_status);
    }

    public function test_officer_must_provide_reason_to_reject(): void
    {
        [$officer, $profile] = $this->officerWithPendingStudent();

        Livewire::actingAs($officer)
            ->test(StudentShow::class, ['profile' => $profile])
            ->call('openRejectModal')
            ->set('rejectionReason', '')
            ->call('reject')
            ->assertHasErrors(['reason']);

        $this->assertSame(DocumentsStatus::Pending, $profile->fresh()->documents_status);
    }

    public function test_officer_can_reject_with_reason_from_profile_modal(): void
    {
        [$officer, $profile] = $this->officerWithPendingStudent();

        Livewire::actingAs($officer)
            ->test(StudentShow::class, ['profile' => $profile])
            ->call('openRejectModal')
            ->set('rejectionReason', 'Passport image is unreadable.')
            ->call('reject')
            ->assertHasNoErrors();

        $profile->refresh();
        $this->assertSame(DocumentsStatus::Rejected, $profile->documents_status);
        $this->assertSame('Passport image is unreadable.', $profile->documents_rejection_reason);
    }

    public function test_officer_can_revoke_approved_student(): void
    {
        [$officer, $profile] = $this->officerWithPendingStudent();
        $profile->update(['documents_status' => DocumentsStatus::Approved]);

        Livewire::actingAs($officer)
            ->test(StudentShow::class, ['profile' => $profile])
            ->assertSee(__('Revoke'))
            ->call('openRejectModal')
            ->set('rejectionReason', 'Documents need re-check.')
            ->call('reject')
            ->assertHasNoErrors();

        $this->assertSame(DocumentsStatus::Rejected, $profile->fresh()->documents_status);
    }

    public function test_officer_cannot_open_other_institution_profile(): void
    {
        [, $profile] = $this->officerWithPendingStudent();

        $other = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create([
            'institution_id' => $other->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        $this->actingAs($officer)
            ->get(route('institute.students.show', $profile))
            ->assertNotFound();
    }

    public function test_legacy_approvals_show_url_redirects_to_profile(): void
    {
        [$officer, $profile] = $this->officerWithPendingStudent();

        $this->actingAs($officer)
            ->get('/institute/approvals/students/'.$profile->id)
            ->assertRedirect('/institute/students/'.$profile->id);
    }

    public function test_approvals_list_page_has_no_inline_approve(): void
    {
        [$officer, $profile] = $this->officerWithPendingStudent();

        Livewire::actingAs($officer)
            ->test(Students::class)
            ->assertDontSee('Approve documents');

        $this->assertSame(DocumentsStatus::Pending, $profile->fresh()->documents_status);
    }
}
