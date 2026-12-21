<?php

namespace Tests\Feature\Settings;

use App\Actions\Student\EvaluateListingCompliance;
use App\Enums\ComplianceDecisionContext;
use App\Enums\ComplianceOutcome;
use App\Enums\Role;
use App\Livewire\Settings\EditStudentProfile;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\Concerns\CreatesComplianceReadyStudent;
use Tests\TestCase;

class StudentSkillsEditTest extends TestCase
{
    use CreatesComplianceReadyStudent;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RoleModel::findOrCreate(Role::Student->value);
    }

    public function test_profile_page_shows_the_students_current_skills_as_tags(): void
    {
        $user = $this->complianceReadyStudent();
        $skill = Skill::factory()->create(['name' => 'Microsoft Excel']);
        $user->studentProfile->skills()->create([
            'skill_id' => $skill->id,
            'name' => $skill->name,
            'type' => 'skill',
        ]);

        $this->actingAs($user)
            ->get(route('settings.student-profile'))
            ->assertOk()
            ->assertSee('Microsoft Excel')
            ->assertSee('Save skills')
            ->assertSeeHtml('data-mode="select2-multiple"')
            ->assertDontSee('+ Add skill');
    }

    public function test_student_can_add_change_and_remove_catalogue_skills(): void
    {
        $user = $this->complianceReadyStudent();
        $excel = Skill::factory()->create(['name' => 'Microsoft Excel']);
        $english = Skill::factory()->create(['name' => 'English']);
        $user->studentProfile->skills()->create([
            'skill_id' => $excel->id,
            'name' => $excel->name,
            'type' => 'skill',
        ]);

        Livewire::actingAs($user)
            ->test(EditStudentProfile::class)
            ->assertSet('selectedSkillIds', [$excel->id])
            ->set('selectedSkillIds', [$english->id, $excel->id])
            ->call('saveSkills')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('student_skills', [
            'student_profile_id' => $user->studentProfile->id,
            'skill_id' => $english->id,
            'name' => 'English',
            'type' => 'skill',
        ]);
        $this->assertDatabaseHas('student_skills', [
            'student_profile_id' => $user->studentProfile->id,
            'skill_id' => $excel->id,
            'name' => 'Microsoft Excel',
            'type' => 'skill',
        ]);

        Livewire::actingAs($user)
            ->test(EditStudentProfile::class)
            ->set('selectedSkillIds', [$english->id])
            ->call('saveSkills')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('student_skills', [
            'student_profile_id' => $user->studentProfile->id,
            'skill_id' => $excel->id,
        ]);
        $this->assertSame(1, $user->studentProfile->skills()->count());
    }

    public function test_profile_skills_must_come_from_the_shared_list(): void
    {
        $user = $this->complianceReadyStudent();

        Livewire::actingAs($user)
            ->test(EditStudentProfile::class)
            ->set('selectedSkillIds', ['PHP'])
            ->call('saveSkills')
            ->assertHasErrors(['selectedSkillIds.0']);
    }

    public function test_duplicate_profile_skills_are_rejected(): void
    {
        $user = $this->complianceReadyStudent();
        $skill = Skill::factory()->create(['name' => 'Customer service']);

        Livewire::actingAs($user)
            ->test(EditStudentProfile::class)
            ->set('selectedSkillIds', [$skill->id, $skill->id])
            ->call('saveSkills')
            ->assertHasErrors(['selectedSkillIds']);
    }

    public function test_other_experience_can_stay_free_text(): void
    {
        $user = $this->complianceReadyStudent();
        $skill = Skill::factory()->create(['name' => 'English']);

        Livewire::actingAs($user)
            ->test(EditStudentProfile::class)
            ->set('selectedSkillIds', [$skill->id])
            ->set('otherExperiences', ['Weekend volunteering'])
            ->call('saveSkills')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('student_skills', [
            'student_profile_id' => $user->studentProfile->id,
            'name' => 'Weekend volunteering',
            'type' => 'other_experience',
            'skill_id' => null,
        ]);
    }

    public function test_adding_a_required_skill_on_the_profile_makes_the_job_eligible(): void
    {
        $user = $this->complianceReadyStudent();
        $required = Skill::factory()->create(['name' => 'Food hygiene']);
        $listing = $this->complianceReadyListing();
        $listing->skills()->create([
            'skill_id' => $required->id,
            'importance' => 'required',
        ]);

        $blocked = app(EvaluateListingCompliance::class)->handle(
            $user->fresh(['studentProfile']),
            $listing,
            ComplianceDecisionContext::View,
            persist: false,
        );
        $this->assertSame(ComplianceOutcome::Block, $blocked->outcome);

        Livewire::actingAs($user)
            ->test(EditStudentProfile::class)
            ->set('selectedSkillIds', [$required->id])
            ->call('saveSkills')
            ->assertHasNoErrors();

        $allowed = app(EvaluateListingCompliance::class)->handle(
            $user->fresh(['studentProfile']),
            $listing,
            ComplianceDecisionContext::View,
            persist: false,
        );
        $this->assertSame(ComplianceOutcome::Pass, $allowed->outcome);
    }
}
