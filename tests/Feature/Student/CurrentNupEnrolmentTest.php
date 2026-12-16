<?php

namespace Tests\Feature\Student;

use App\Enums\Role;
use App\Livewire\Student\Onboarding;
use App\Models\StudentEducation;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\Student\StudentOnboardingCompletion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

/**
 * Education history no longer carries “current NUP enrolment”.
 * Current study lives on the student profile (degree / program / session / year).
 */
class CurrentNupEnrolmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RoleModel::findOrCreate(Role::Student->value);
    }

    protected function studentWithProfile(): User
    {
        $user = User::factory()->create();
        $user->assignRole(Role::Student->value);
        StudentProfile::factory()->incomplete()->for($user)->create();

        return $user;
    }

    public function test_onboarding_saves_education_history_without_nup_enrolment_flag(): void
    {
        $user = $this->studentWithProfile();

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->set('educations', [
                [
                    'institution' => 'Prior College',
                    'programme' => 'Diploma',
                    'is_current' => false,
                ],
                [
                    'institution' => 'Another School',
                    'programme' => 'Certificate',
                    'is_current' => true,
                ],
            ])
            ->call('saveEducations')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('student_educations', 2);
        $this->assertDatabaseHas('student_educations', [
            'student_profile_id' => $user->studentProfile->id,
            'institution' => 'Prior College',
            'is_current_nup_enrolment' => false,
            'nup_current_key' => null,
        ]);
        $this->assertDatabaseHas('student_educations', [
            'student_profile_id' => $user->studentProfile->id,
            'institution' => 'Another School',
            'is_current' => true,
            'is_current_nup_enrolment' => false,
        ]);
    }

    public function test_onboarding_still_requires_at_least_one_education_institution(): void
    {
        $user = $this->studentWithProfile();

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->set('educations', [
                [
                    'institution' => '',
                ],
            ])
            ->call('saveEducations')
            ->assertHasErrors(['educations.0.institution']);
    }

    public function test_completion_requires_education_history_but_not_nup_flag(): void
    {
        $user = $this->studentWithProfile();
        $profile = $user->studentProfile;

        $profile->educations()->create([
            'institution' => 'Prior College',
            'is_current_nup_enrolment' => false,
        ]);

        $messages = app(StudentOnboardingCompletion::class)->missingCompletionMessages($profile->fresh());

        $this->assertFalse(
            collect($messages)->contains(
                fn (string $message) => str_contains($message, 'NUP enrolment')
            )
        );
    }

    public function test_legacy_nup_flag_still_sets_unique_key_when_written_directly(): void
    {
        $user = $this->studentWithProfile();
        $profile = $user->studentProfile;

        $education = $profile->educations()->create([
            'institution' => 'Legacy row',
            'is_current_nup_enrolment' => true,
        ]);

        $this->assertSame($user->id, $education->nup_current_key);
        $this->assertInstanceOf(StudentEducation::class, $education);
    }
}
