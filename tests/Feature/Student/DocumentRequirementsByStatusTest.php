<?php

namespace Tests\Feature\Student;

use App\Enums\Role;
use App\Enums\StudentStatus;
use App\Livewire\Student\Onboarding;
use App\Models\AcademicSession;
use App\Models\DegreeType;
use App\Models\Institution;
use App\Models\Program;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\Student\StudentDocumentRequirements;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\Feature\Student\Concerns\InteractsWithStudentDocumentUploads;
use Tests\TestCase;

class DocumentRequirementsByStatusTest extends TestCase
{
    use InteractsWithStudentDocumentUploads;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RoleModel::findOrCreate(Role::Student->value);

        config([
            'livewire.temporary_file_upload.disk' => 'private',
            'student_documents.storage_disk' => 'private',
        ]);

        Storage::fake('private');
    }

    protected function studentWithProfile(): User
    {
        $institution = Institution::factory()->create(['is_active' => true]);
        $user = User::factory()->create(['institution_id' => $institution->id]);
        $user->assignRole(Role::Student->value);
        StudentProfile::factory()->incomplete()->for($user)->create([
            'institution_id' => $institution->id,
        ]);

        return $user;
    }

    /**
     * @return array<string, mixed>
     */
    protected function academicStateFor(User $user): array
    {
        $degree = DegreeType::factory()->create([
            'institution_id' => $user->institution_id,
            'name' => 'BSc',
        ]);
        $program = Program::factory()->create([
            'institution_id' => $user->institution_id,
            'degree_type_id' => $degree->id,
            'name' => 'Demo Programme',
            'is_active' => true,
        ]);
        $session = AcademicSession::factory()->winter()->create([
            'institution_id' => $user->institution_id,
            'name' => 'Winter',
        ]);

        return [
            'degree_type_id' => $degree->id,
            'program_id' => $program->id,
            'academic_session_id' => $session->id,
            'start_year' => 2025,
        ];
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    protected function identityPayload(User $user, array $overrides = []): array
    {
        return array_merge([
            'student_status' => StudentStatus::Eu->value,
            'passport_no' => 'AB123456',
            'student_id' => 'NUP1001',
            'house_address' => '1 Synthetic Street, Paphos',
            'residence_doc_no' => 'EU99001',
        ], $this->academicStateFor($user), $overrides);
    }

    public function test_cypriot_saves_identity_without_residence_document(): void
    {
        $user = $this->studentWithProfile();

        $this->withPassportUpload(Livewire::actingAs($user)->test(Onboarding::class))
            ->set($this->identityPayload($user, [
                'student_status' => StudentStatus::Cypriot->value,
                'residence_doc_no' => null,
                'residence_document_path' => null,
            ]))
            ->call('saveIdentity')
            ->assertHasNoErrors();

        $profile = $user->studentProfile->fresh();

        $this->assertSame(StudentStatus::Cypriot, $profile->student_status);
        $this->assertNull($profile->residence_doc_no);
        $this->assertNull($profile->residence_document_path);
        $this->assertNull($profile->residence_doc_type);
        $this->assertTrue($profile->meetsIdentityDocumentRequirements());
    }

    public function test_eu_requires_residence_document_fields(): void
    {
        $user = $this->studentWithProfile();

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->set($this->identityPayload($user, [
                'student_status' => StudentStatus::Eu->value,
                'residence_doc_no' => null,
                'residence_document_path' => null,
            ]))
            ->call('saveIdentity')
            ->assertHasErrors(['residence_doc_no', 'residence_document_upload']);
    }

    public function test_eu_saves_residence_document_type_from_config(): void
    {
        $user = $this->studentWithProfile();
        $requirements = app(StudentDocumentRequirements::class);

        $this->withRequiredIdentityUploads(Livewire::actingAs($user)->test(Onboarding::class))
            ->set($this->identityPayload($user, [
                'student_status' => StudentStatus::Eu->value,
            ]))
            ->call('saveIdentity')
            ->assertHasNoErrors();

        $profile = $user->studentProfile->fresh();

        $this->assertSame(
            $requirements->residenceDocumentType(StudentStatus::Eu),
            $profile->residence_doc_type,
        );
        $this->assertTrue($profile->meetsIdentityDocumentRequirements());
    }

    public function test_third_country_requires_residence_document_fields(): void
    {
        $user = $this->studentWithProfile();

        $this->withPassportUpload(Livewire::actingAs($user)->test(Onboarding::class))
            ->set($this->identityPayload($user, [
                'student_status' => StudentStatus::ThirdCountry->value,
                'residence_doc_no' => 'ARC-55001',
                'residence_document_path' => null,
            ]))
            ->call('saveIdentity')
            ->assertHasErrors(['residence_document_upload']);
    }

    public function test_third_country_saves_arc_residence_type_from_config(): void
    {
        $user = $this->studentWithProfile();
        $requirements = app(StudentDocumentRequirements::class);

        $this->withRequiredIdentityUploads(Livewire::actingAs($user)->test(Onboarding::class))
            ->set($this->identityPayload($user, [
                'student_status' => StudentStatus::ThirdCountry->value,
                'residence_doc_no' => 'ARC-55001',
            ]))
            ->call('saveIdentity')
            ->assertHasNoErrors();

        $profile = $user->studentProfile->fresh();

        $this->assertSame(
            $requirements->residenceDocumentType(StudentStatus::ThirdCountry),
            $profile->residence_doc_type,
        );
    }

    public function test_review_summary_omits_residence_line_for_cypriot(): void
    {
        $user = $this->studentWithProfile();
        $requirements = app(StudentDocumentRequirements::class);

        $this->withPassportUpload(Livewire::actingAs($user)->test(Onboarding::class))
            ->set($this->identityPayload($user, [
                'student_status' => StudentStatus::Cypriot->value,
                'residence_doc_no' => null,
                'residence_document_path' => null,
            ]))
            ->call('saveIdentity')
            ->assertHasNoErrors();

        $summary = $requirements->reviewSummary($user->studentProfile->fresh());
        $attributes = array_column($summary, 'attribute');

        $this->assertNotContains('residence_doc_no', $attributes);
    }
}
