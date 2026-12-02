<?php

namespace Tests\Feature\Student;

use App\Enums\Role;
use App\Livewire\Student\Onboarding;
use App\Models\StudentEducation;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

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

    public function test_model_sets_nup_current_key_from_profile_user_when_flag_is_true(): void
    {
        $user = $this->studentWithProfile();
        $profile = $user->studentProfile;

        $education = $profile->educations()->create([
            'institution' => 'Neapolis University Pafos',
            'is_current_nup_enrolment' => true,
        ]);

        $this->assertSame($user->id, $education->nup_current_key);
        $this->assertDatabaseHas('student_educations', [
            'id' => $education->id,
            'nup_current_key' => $user->id,
            'is_current_nup_enrolment' => true,
        ]);
    }

    public function test_model_clears_nup_current_key_when_flag_is_false(): void
    {
        $user = $this->studentWithProfile();
        $profile = $user->studentProfile;

        $education = $profile->educations()->create([
            'institution' => 'Other Institution',
            'is_current_nup_enrolment' => false,
        ]);

        $this->assertNull($education->nup_current_key);
    }

    public function test_onboarding_rejects_when_no_current_nup_enrolment(): void
    {
        $user = $this->studentWithProfile();

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->set('educations', [
                [
                    'institution' => 'Neapolis University Pafos',
                    'is_current_nup_enrolment' => false,
                ],
            ])
            ->call('saveEducations')
            ->assertHasErrors(['educations']);
    }

    public function test_onboarding_rejects_when_two_current_nup_enrolments(): void
    {
        $user = $this->studentWithProfile();

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->set('educations', [
                [
                    'institution' => 'Neapolis University Pafos',
                    'is_current_nup_enrolment' => true,
                ],
                [
                    'institution' => 'Neapolis University Pafos',
                    'is_current_nup_enrolment' => true,
                ],
            ])
            ->call('saveEducations')
            ->assertHasErrors(['educations']);
    }

    public function test_onboarding_saves_educations_in_transaction_with_one_current_nup(): void
    {
        $user = $this->studentWithProfile();

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->set('educations', [
                [
                    'institution' => 'Neapolis University Pafos',
                    'programme' => 'BSc Synthetic Programme',
                    'is_current_nup_enrolment' => true,
                ],
                [
                    'institution' => 'Prior School',
                    'is_current_nup_enrolment' => false,
                ],
            ])
            ->call('saveEducations')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('student_educations', 2);
        $this->assertDatabaseHas('student_educations', [
            'student_profile_id' => $user->studentProfile->id,
            'institution' => 'Neapolis University Pafos',
            'nup_current_key' => $user->id,
            'is_current_nup_enrolment' => true,
        ]);
        $this->assertDatabaseHas('student_educations', [
            'student_profile_id' => $user->studentProfile->id,
            'institution' => 'Prior School',
            'nup_current_key' => null,
            'is_current_nup_enrolment' => false,
        ]);
    }

    public function test_database_unique_index_blocks_two_current_nup_rows_for_same_user(): void
    {
        $user = $this->studentWithProfile();
        $profile = $user->studentProfile;

        $profile->educations()->create([
            'institution' => 'Neapolis University Pafos',
            'is_current_nup_enrolment' => true,
        ]);

        $this->expectException(QueryException::class);

        StudentEducation::query()->create([
            'student_profile_id' => $profile->id,
            'institution' => 'Duplicate current row',
            'is_current_nup_enrolment' => true,
        ]);
    }
}
