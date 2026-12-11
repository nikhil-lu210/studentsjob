<?php

namespace Tests\Feature\Student;

use App\Actions\Student\ApplyToJob;
use App\Enums\DocumentsStatus;
use App\Enums\Role;
use App\Enums\StudentStatus;
use App\Livewire\Student\JobShow;
use App\Livewire\Student\Onboarding;
use App\Models\AcademicSession;
use App\Models\DegreeType;
use App\Models\Institution;
use App\Models\JobListing;
use App\Models\Program;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\Feature\Student\Concerns\InteractsWithStudentDocumentUploads;
use Tests\TestCase;

class OnboardingWizardTest extends TestCase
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

    protected function studentUser(): User
    {
        $domain = 'wizard-'.fake()->unique()->numerify('####').'.test';
        $institution = Institution::factory()->create([
            'is_active' => true,
            'domain' => $domain,
        ]);

        $user = User::factory()->create([
            'institution_id' => $institution->id,
            'email' => 'student'.fake()->unique()->numerify('####').'@'.$domain,
            'email_verified_at' => now(),
        ]);
        $user->assignRole(Role::Student->value);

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
     * @return array<string, mixed>
     */
    protected function identityState(?User $user = null): array
    {
        $state = [
            'student_status' => StudentStatus::Cypriot->value,
            'passport_no' => 'SYN-PASS-WIZ-001',
            'student_id' => 'NUP-WIZ-9001',
            'house_address' => '1 Wizard Lane, Paphos',
        ];

        if ($user !== null) {
            $state = array_merge($state, $this->academicStateFor($user));
        }

        return $state;
    }

    public function test_student_can_complete_onboarding_and_access_portal_with_apply_blocked(): void
    {
        $user = $this->studentUser();

        $component = Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->set($this->identityState($user));

        $this->withPassportUpload($component)
            ->call('saveIdentity')
            ->assertHasNoErrors()
            ->set('educations', [[
                'institution' => 'Neapolis University Pafos',
                'programme' => 'BSc Demo',
                'is_current_nup_enrolment' => true,
            ]])
            ->call('saveEducations')
            ->set('has_no_job_experience', true)
            ->call('saveExperience')
            ->set('skills', [[
                'name' => 'PHP',
                'type' => 'skill',
            ]])
            ->call('saveSkills')
            ->set([
                'phone' => '+35799111222',
                'secondary_phone' => '+35799111223',
                'emergency_contact_name' => 'Alex Helper',
                'emergency_contact_phone' => '+35799111224',
                'preferred_contact_method' => 'email',
            ])
            ->call('saveContact')
            ->call('submitProfile');

        $profile = $user->studentProfile->fresh();

        $this->assertNotNull($profile->profile_completed_at);
        $this->assertSame(DocumentsStatus::Pending, $profile->documents_status);

        $this->actingAs($user->fresh())
            ->get(route('student.overview'))
            ->assertOk();

        $listing = JobListing::factory()->published()->create();

        $this->expectException(AuthorizationException::class);
        app(ApplyToJob::class)->apply($user, $listing);
    }

    public function test_save_draft_persists_identity_fields_not_only_document_paths(): void
    {
        $user = $this->studentUser();

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->set($this->identityState())
            ->set('phone', '+35799000001')
            ->call('saveDraft')
            ->assertHasNoErrors();

        $profile = $user->studentProfile->fresh();

        $this->assertSame(StudentStatus::Cypriot, $profile->student_status);
        $this->assertSame('NUP-WIZ-9001', $profile->student_id);
        $this->assertSame('+35799000001', $profile->phone);
    }

    public function test_foreign_document_path_is_rejected_on_draft_save(): void
    {
        $user = $this->studentUser();
        $validPath = 'student-documents/'.$user->id.'/a0eebc99-9c0b-4ef8-bb6d-6bb9bd380a11.pdf';
        Storage::disk('private')->put($validPath, '%PDF');

        StudentProfile::factory()->incomplete()->for($user)->create([
            'passport_document_path' => $validPath,
        ]);

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->set('passport_document_path', 'student-documents/99999/evil.pdf')
            ->call('saveDraft');

        $path = $user->studentProfile->fresh()->passport_document_path;

        $this->assertNotSame('student-documents/99999/evil.pdf', $path);
        $this->assertStringStartsWith('student-documents/'.$user->id.'/', (string) $path);
    }

    public function test_duplicate_student_id_shows_friendly_field_error(): void
    {
        $existing = $this->studentUser();
        StudentProfile::factory()->incomplete()->for($existing)->create([
            'student_id' => 'NUP-DUP-0001',
        ]);

        $user = $this->studentUser();

        $component = Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->set($this->identityState($user))
            ->set('student_id', 'NUP-DUP-0001');

        $this->withPassportUpload($component)
            ->call('saveIdentity')
            ->assertHasErrors(['student_id']);
    }

    public function test_completed_student_livewire_apply_returns_forbidden_until_approved(): void
    {
        $user = $this->studentUser();

        $component = Livewire::actingAs($user)->test(Onboarding::class)->set($this->identityState($user));
        $this->withPassportUpload($component)
            ->call('saveIdentity')
            ->set('educations', [['institution' => 'Neapolis University Pafos', 'is_current_nup_enrolment' => true]])
            ->call('saveEducations')
            ->set('has_no_job_experience', true)
            ->call('saveExperience')
            ->set('skills', [['name' => 'Research', 'type' => 'skill']])
            ->call('saveSkills')
            ->set([
                'phone' => '+35799110001',
                'secondary_phone' => '+35799110002',
                'emergency_contact_name' => 'Pat Contact',
                'emergency_contact_phone' => '+35799110003',
                'preferred_contact_method' => 'phone',
            ])
            ->call('saveContact')
            ->call('submitProfile');

        config(['student_applications.live' => true]);

        $listing = JobListing::factory()->published()->create();
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        Livewire::actingAs($user)
            ->test(JobShow::class, ['hash' => $hash])
            ->call('apply')
            ->assertForbidden();
    }
}
