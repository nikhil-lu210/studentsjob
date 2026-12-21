<?php

namespace Tests\Feature\Student;

use App\Actions\Student\EvaluateListingCompliance;
use App\Enums\ComplianceDecisionContext;
use App\Enums\ComplianceOutcome;
use App\Enums\EmploymentType;
use App\Enums\Role;
use App\Livewire\Settings\EditStudentProfile;
use App\Livewire\Student\Jobs;
use App\Livewire\Student\Onboarding;
use App\Models\Sector;
use App\Models\Skill;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\Concerns\CreatesComplianceReadyStudent;
use Tests\TestCase;

class JobPreferenceTest extends TestCase
{
    use CreatesComplianceReadyStudent;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RoleModel::findOrCreate(Role::Student->value);
    }

    public function test_profile_page_lets_a_student_set_optional_job_preferences(): void
    {
        $user = $this->complianceReadyStudent();

        $this->actingAs($user)
            ->get(route('settings.student-profile'))
            ->assertOk()
            ->assertSee('Preferred job categories')
            ->assertSee('Preferred job types')
            ->assertSee('Save preferences')
            ->assertSee('Preferences never hide a job');
    }

    public function test_student_can_save_and_change_preferences(): void
    {
        $user = $this->complianceReadyStudent();
        $hospitality = Sector::query()->where('slug', 'hospitality')->firstOrFail();
        $retail = Sector::query()->where('slug', 'retail')->firstOrFail();

        Livewire::actingAs($user)
            ->test(EditStudentProfile::class)
            ->set('preferredSectorIds', [$hospitality->id])
            ->set('preferredEmploymentTypes', [EmploymentType::PartTime->value])
            ->call('savePreferences')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('student_preferred_sectors', [
            'student_profile_id' => $user->studentProfile->id,
            'sector_id' => $hospitality->id,
        ]);
        $this->assertDatabaseHas('student_preferred_employment_types', [
            'student_profile_id' => $user->studentProfile->id,
            'employment_type' => EmploymentType::PartTime->value,
        ]);

        Livewire::actingAs($user)
            ->test(EditStudentProfile::class)
            ->set('preferredSectorIds', [$retail->id])
            ->set('preferredEmploymentTypes', [EmploymentType::Internship->value])
            ->call('savePreferences')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('student_preferred_sectors', [
            'student_profile_id' => $user->studentProfile->id,
            'sector_id' => $hospitality->id,
        ]);
        $this->assertDatabaseHas('student_preferred_sectors', [
            'student_profile_id' => $user->studentProfile->id,
            'sector_id' => $retail->id,
        ]);
        $this->assertDatabaseHas('student_preferred_employment_types', [
            'student_profile_id' => $user->studentProfile->id,
            'employment_type' => EmploymentType::Internship->value,
        ]);
    }

    public function test_empty_preferences_are_allowed(): void
    {
        $user = $this->complianceReadyStudent();

        Livewire::actingAs($user)
            ->test(EditStudentProfile::class)
            ->set('preferredSectorIds', [])
            ->set('preferredEmploymentTypes', [])
            ->call('savePreferences')
            ->assertHasNoErrors();

        $this->assertSame(0, $user->studentProfile->preferredSectors()->count());
        $this->assertSame(0, $user->studentProfile->preferredEmploymentTypes()->count());
    }

    public function test_unknown_category_and_job_type_are_rejected(): void
    {
        $user = $this->complianceReadyStudent();

        Livewire::actingAs($user)
            ->test(EditStudentProfile::class)
            ->set('preferredSectorIds', [999999])
            ->call('savePreferences')
            ->assertHasErrors(['preferredSectorIds.0']);

        Livewire::actingAs($user)
            ->test(EditStudentProfile::class)
            ->set('preferredEmploymentTypes', ['night_shift'])
            ->call('savePreferences')
            ->assertHasErrors(['preferredEmploymentTypes.0']);

        $inactive = Sector::factory()->inactive()->create();

        Livewire::actingAs($user)
            ->test(EditStudentProfile::class)
            ->set('preferredSectorIds', [$inactive->id])
            ->call('savePreferences')
            ->assertHasErrors(['preferredSectorIds.0']);
    }

    public function test_preferred_category_ranks_matching_jobs_first_without_hiding_others(): void
    {
        $user = $this->complianceReadyStudent();
        $hospitality = Sector::query()->where('slug', 'hospitality')->firstOrFail();
        $retail = Sector::query()->where('slug', 'retail')->firstOrFail();
        $user->studentProfile->preferredSectors()->attach($hospitality->id);

        $other = $this->complianceReadyListing([
            'title' => 'Retail stock role',
            'sector_id' => $retail->id,
        ]);
        $matched = $this->complianceReadyListing([
            'title' => 'Hospitality desk role',
            'sector_id' => $hospitality->id,
        ]);
        $other->forceFill(['published_at' => now()->subHour()])->save();
        $matched->forceFill(['published_at' => now()->subDay()])->save();

        Livewire::actingAs($user)
            ->test(Jobs::class)
            ->assertSee('Retail stock role')
            ->assertSee('Hospitality desk role')
            ->assertSeeInOrder([
                'Hospitality desk role',
                'Retail stock role',
            ]);
    }

    public function test_preferred_job_type_ranks_matching_jobs_first_without_hiding_others(): void
    {
        $user = $this->complianceReadyStudent();
        $user->studentProfile->preferredEmploymentTypes()->create([
            'employment_type' => EmploymentType::Internship->value,
        ]);

        $other = $this->complianceReadyListing([
            'title' => 'Part time harbour role',
            'employment_type' => EmploymentType::PartTime->value,
        ]);
        $matched = $this->complianceReadyListing([
            'title' => 'Internship harbour role',
            'employment_type' => EmploymentType::Internship->value,
            'is_unpaid' => false,
        ]);
        $other->forceFill(['published_at' => now()->subHour()])->save();
        $matched->forceFill(['published_at' => now()->subDay()])->save();

        Livewire::actingAs($user)
            ->test(Jobs::class)
            ->assertSee('Part time harbour role')
            ->assertSee('Internship harbour role')
            ->assertSeeInOrder([
                'Internship harbour role',
                'Part time harbour role',
            ]);
    }

    public function test_student_with_no_preferences_keeps_the_existing_date_order(): void
    {
        $user = $this->complianceReadyStudent();
        $older = $this->complianceReadyListing(['title' => 'Older plain role']);
        $newer = $this->complianceReadyListing(['title' => 'Newer plain role']);
        $older->forceFill(['published_at' => now()->subDay()])->save();
        $newer->forceFill(['published_at' => now()->subHour()])->save();

        Livewire::actingAs($user)
            ->test(Jobs::class)
            ->assertSeeInOrder([
                'Newer plain role',
                'Older plain role',
            ]);
    }

    public function test_preferences_do_not_block_a_job_outside_those_preferences(): void
    {
        $user = $this->complianceReadyStudent();
        $hospitality = Sector::query()->where('slug', 'hospitality')->firstOrFail();
        $retail = Sector::query()->where('slug', 'retail')->firstOrFail();
        $user->studentProfile->preferredSectors()->attach($hospitality->id);
        $user->studentProfile->preferredEmploymentTypes()->create([
            'employment_type' => EmploymentType::Internship->value,
        ]);

        $listing = $this->complianceReadyListing([
            'title' => 'Retail part time role',
            'sector_id' => $retail->id,
            'employment_type' => EmploymentType::PartTime->value,
        ]);

        $result = app(EvaluateListingCompliance::class)->handle(
            $user->fresh(['studentProfile']),
            $listing,
            ComplianceDecisionContext::View,
            persist: false,
        );

        $this->assertSame(ComplianceOutcome::Pass, $result->outcome);
        $this->assertTrue($result->allowsApply());
    }

    public function test_onboarding_preferences_are_optional(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::Student->value);
        $profile = StudentProfile::factory()->incomplete()->for($user)->create([
            'onboarding_step' => 4,
        ]);
        $skill = Skill::factory()->create(['name' => 'English']);

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->assertSee('Preferred job categories')
            ->set('selectedSkillIds', [$skill->id])
            ->set('preferredSectorIds', [])
            ->set('preferredEmploymentTypes', [])
            ->call('saveSkills')
            ->assertHasNoErrors()
            ->assertSet('onboardingStep', 5);

        $this->assertSame(0, $profile->fresh()->preferredSectors()->count());
    }

    public function test_onboarding_can_save_preferences_with_skills(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::Student->value);
        StudentProfile::factory()->incomplete()->for($user)->create([
            'onboarding_step' => 4,
        ]);
        $skill = Skill::factory()->create(['name' => 'Customer service']);
        $hospitality = Sector::factory()->create(['name' => 'Hospitality', 'slug' => 'hospitality-onboarding', 'is_active' => true]);

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->set('selectedSkillIds', [$skill->id])
            ->set('preferredSectorIds', [$hospitality->id])
            ->set('preferredEmploymentTypes', [EmploymentType::PartTime->value])
            ->call('saveSkills')
            ->assertHasNoErrors();

        $profile = $user->fresh()->studentProfile;
        $this->assertDatabaseHas('student_preferred_sectors', [
            'student_profile_id' => $profile->id,
            'sector_id' => $hospitality->id,
        ]);
        $this->assertDatabaseHas('student_preferred_employment_types', [
            'student_profile_id' => $profile->id,
            'employment_type' => EmploymentType::PartTime->value,
        ]);
    }
}
