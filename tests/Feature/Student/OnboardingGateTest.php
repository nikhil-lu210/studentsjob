<?php

namespace Tests\Feature\Student;

use App\Enums\Role;
use App\Http\Middleware\EnsureStudentProfileComplete;
use App\Livewire\Student\Onboarding;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Drawer\Utils;
use Livewire\Livewire;
use Livewire\Mechanisms\HandleRequests\EndpointResolver;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class OnboardingGateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RoleModel::findOrCreate(Role::Student->value);
    }

    protected function incompleteStudent(): User
    {
        $user = User::factory()->create();
        $user->assignRole(Role::Student->value);

        return $user;
    }

    protected function completeStudent(): User
    {
        $user = User::factory()->create();
        $user->assignRole(Role::Student->value);
        StudentProfile::factory()->documentsApproved()->for($user)->create();

        return $user;
    }

    public function test_incomplete_student_is_redirected_from_portal_routes(): void
    {
        $user = $this->incompleteStudent();

        $this->actingAs($user)
            ->get(route('student.jobs'))
            ->assertRedirect(route('student.onboarding'));
    }

    public function test_incomplete_student_can_open_onboarding(): void
    {
        $user = $this->incompleteStudent();

        $this->actingAs($user)
            ->get(route('student.onboarding'))
            ->assertOk();
    }

    public function test_incomplete_student_can_save_onboarding_draft_via_livewire(): void
    {
        $user = $this->incompleteStudent();

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->call('saveDraft')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('student_profiles', [
            'user_id' => $user->id,
            'onboarding_step' => 1,
        ]);
    }

    public function test_incomplete_student_cannot_open_applications_workspace(): void
    {
        $user = $this->incompleteStudent();

        $this->actingAs($user)
            ->get(route('student.applications'))
            ->assertRedirect(route('student.onboarding'));
    }

    public function test_incomplete_verified_student_cannot_update_applications_via_livewire(): void
    {
        $user = $this->incompleteStudent();

        $this->assertNotNull($user->email_verified_at);

        $html = $this->actingAs($this->completeStudent())
            ->get(route('student.applications'))
            ->assertOk()
            ->getContent();

        $applicationsSnapshot = json_encode(
            Utils::extractAttributeDataFromHtml($html, 'wire:snapshot'),
            JSON_THROW_ON_ERROR,
        );

        $this->actingAs($user)
            ->withHeader('X-Livewire', 'true')
            ->postJson(ltrim(EndpointResolver::updatePath(), '/'), [
                'components' => [
                    [
                        'snapshot' => $applicationsSnapshot,
                        'updates' => [],
                        'calls' => [
                            [
                                'method' => 'openModal',
                                'params' => [],
                                'path' => '',
                            ],
                        ],
                    ],
                ],
            ])
            ->assertForbidden();
    }

    public function test_profile_complete_middleware_is_registered_for_livewire_requests(): void
    {
        $this->assertContains(
            EnsureStudentProfileComplete::class,
            Livewire::getPersistentMiddleware(),
        );
    }

    public function test_incomplete_student_can_open_profile_settings(): void
    {
        $user = $this->incompleteStudent();

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk();
    }

    public function test_incomplete_student_cannot_delete_account_via_settings_livewire(): void
    {
        $user = $this->incompleteStudent();

        Livewire::actingAs($user)
            ->test('settings.delete-user-form')
            ->set('password', 'password')
            ->call('deleteUser')
            ->assertHasErrors(['password']);

        $this->assertNotNull($user->fresh());
    }

    public function test_incomplete_student_can_logout(): void
    {
        $user = $this->incompleteStudent();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect('/');
    }

    public function test_incomplete_student_can_download_own_document_stub(): void
    {
        Storage::fake('private');

        $user = $this->incompleteStudent();
        Storage::disk('private')->put('student-documents/test/passport.pdf', 'synthetic');

        $profile = StudentProfile::factory()->incomplete()->for($user)->create([
            'passport_document_path' => 'student-documents/test/passport.pdf',
        ]);

        $this->actingAs($user)
            ->get(route('student.documents.download', ['studentProfile' => $profile->id, 'kind' => 'passport']))
            ->assertOk();
    }

    public function test_complete_student_can_access_portal(): void
    {
        $user = $this->completeStudent();

        $this->actingAs($user)
            ->get(route('student.overview'))
            ->assertOk();
    }
}
