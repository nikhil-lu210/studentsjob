<?php

namespace Tests\Feature\Student;

use App\Actions\Employer\SaveJobListing;
use App\Actions\Institute\SaveInstituteJobListing;
use App\Actions\Student\ApplyToJob;
use App\Actions\Student\EvaluateListingCompliance;
use App\Enums\ComplianceDecisionContext;
use App\Enums\ComplianceOutcome;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\EmploymentType;
use App\Enums\PayPeriod;
use App\Enums\Role;
use App\Livewire\Employer\JobForm;
use App\Livewire\Student\Jobs;
use App\Livewire\Student\Onboarding;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\Sector;
use App\Models\Skill;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Jobs\JobSkills;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\Concerns\CreatesComplianceReadyStudent;
use Tests\TestCase;

class JobSkillsTest extends TestCase
{
    use CreatesComplianceReadyStudent;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RoleModel::findOrCreate(Role::Student->value);
        RoleModel::findOrCreate(Role::Employer->value);
        RoleModel::findOrCreate(Role::Institute->value);
        RoleModel::findOrCreate(Role::Superadmin->value);
    }

    public function test_employer_can_attach_required_and_preferred_skills_from_the_shared_list(): void
    {
        $employer = Employer::factory()->approved()->create();
        $required = Skill::factory()->create(['name' => 'Customer service']);
        $preferred = Skill::factory()->create(['name' => 'Cash handling']);

        $listing = app(SaveJobListing::class)->handle($employer->user, $this->listingInput([
            'skills' => [
                ['skill_id' => $required->id, 'importance' => 'required'],
                ['skill_id' => $preferred->id, 'importance' => 'preferred'],
            ],
        ]));

        $this->assertDatabaseHas('job_listing_skills', [
            'job_listing_id' => $listing->id,
            'skill_id' => $required->id,
            'importance' => 'required',
        ]);
        $this->assertDatabaseHas('job_listing_skills', [
            'job_listing_id' => $listing->id,
            'skill_id' => $preferred->id,
            'importance' => 'preferred',
        ]);
    }

    public function test_career_office_and_admin_can_attach_job_skills(): void
    {
        $required = Skill::factory()->create(['name' => 'English']);
        $employer = Employer::factory()->approved()->create();
        $institution = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create(['institution_id' => $institution->id]);
        $officer->assignRole(Role::Institute->value);
        EmployerInstitution::factory()->create([
            'employer_id' => $employer->id,
            'institution_id' => $institution->id,
            'status' => EmployerInstitutionStatus::Accepted,
        ]);

        $instituteListing = app(SaveInstituteJobListing::class)->handleForEmployer($officer, $employer, $this->listingInput([
            'title' => 'Campus desk cover',
            'skills' => [
                ['skill_id' => $required->id, 'importance' => 'required'],
            ],
        ]));

        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);
        $adminListing = app(SaveJobListing::class)->handle($admin, $this->listingInput([
            'title' => 'Admin posted desk role',
            'skills' => [
                ['skill_id' => $required->id, 'importance' => 'preferred'],
            ],
        ]), null, $employer);

        $this->assertDatabaseHas('job_listing_skills', [
            'job_listing_id' => $instituteListing->id,
            'skill_id' => $required->id,
            'importance' => 'required',
        ]);
        $this->assertDatabaseHas('job_listing_skills', [
            'job_listing_id' => $adminListing->id,
            'skill_id' => $required->id,
            'importance' => 'preferred',
        ]);
    }

    public function test_job_skills_must_come_from_the_shared_list_and_stay_within_the_small_set(): void
    {
        $employer = Employer::factory()->approved()->create();
        $skills = Skill::factory()->count(JobSkills::MAX + 1)->create();

        try {
            app(SaveJobListing::class)->handle($employer->user, $this->listingInput([
                'skills' => [
                    ['skill_id' => 999999, 'importance' => 'required'],
                ],
            ]));
            $this->fail('Expected an unknown skill to be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('skills.0.skill_id', $exception->errors());
        }

        $this->expectException(ValidationException::class);
        app(SaveJobListing::class)->handle($employer->user, $this->listingInput([
            'skills' => $skills->map(fn (Skill $skill): array => [
                'skill_id' => $skill->id,
                'importance' => 'preferred',
            ])->all(),
        ]));
    }

    public function test_missing_required_skill_excludes_the_job_with_a_clear_reason(): void
    {
        $user = $this->complianceReadyStudent();
        $required = Skill::factory()->create(['name' => 'Food hygiene']);
        $listing = $this->complianceReadyListing(['title' => 'Kitchen hygiene shift']);
        $listing->skills()->create([
            'skill_id' => $required->id,
            'importance' => 'required',
        ]);

        $result = $this->evaluate($user, $listing);

        $this->assertSame(ComplianceOutcome::Block, $result->outcome);
        $this->assertStringContainsString('Food hygiene', $result->primaryReason());
        $this->assertStringContainsString('required', strtolower($result->primaryReason()));

        $this->expectException(AuthorizationException::class);
        app(ApplyToJob::class)->apply($user->fresh(['studentProfile']), $listing, 'I can cover these shifts.');
    }

    public function test_student_with_the_required_skill_is_not_excluded_for_skills(): void
    {
        $user = $this->complianceReadyStudent();
        $required = Skill::factory()->create(['name' => 'Food hygiene']);
        $user->studentProfile->skills()->create([
            'skill_id' => $required->id,
            'name' => $required->name,
            'type' => 'skill',
        ]);
        $listing = $this->complianceReadyListing();
        $listing->skills()->create([
            'skill_id' => $required->id,
            'importance' => 'required',
        ]);

        $result = $this->evaluate($user, $listing);

        $this->assertSame(ComplianceOutcome::Pass, $result->outcome);
    }

    public function test_missing_preferred_skill_does_not_exclude_the_job(): void
    {
        $user = $this->complianceReadyStudent();
        $preferred = Skill::factory()->create(['name' => 'Greek']);
        $listing = $this->complianceReadyListing();
        $listing->skills()->create([
            'skill_id' => $preferred->id,
            'importance' => 'preferred',
        ]);

        $result = $this->evaluate($user, $listing);

        $this->assertSame(ComplianceOutcome::Pass, $result->outcome);
        $this->assertTrue($result->allowsApply());
    }

    public function test_preferred_skills_rank_matching_jobs_first(): void
    {
        $user = $this->complianceReadyStudent();
        $preferred = Skill::factory()->create(['name' => 'Customer service']);
        $user->studentProfile->skills()->create([
            'skill_id' => $preferred->id,
            'name' => $preferred->name,
            'type' => 'skill',
        ]);

        $plain = $this->complianceReadyListing(['title' => 'Plain harbour role']);
        $matched = $this->complianceReadyListing(['title' => 'Customer service harbour role']);
        $matched->skills()->create([
            'skill_id' => $preferred->id,
            'importance' => 'preferred',
        ]);
        $plain->forceFill(['published_at' => now()->subHour()])->save();
        $matched->forceFill(['published_at' => now()->subDay()])->save();

        Livewire::actingAs($user)
            ->test(Jobs::class)
            ->assertSeeInOrder([
                'Customer service harbour role',
                'Plain harbour role',
            ]);
    }

    public function test_existing_free_text_skill_matches_the_shared_name(): void
    {
        $user = $this->complianceReadyStudent();
        $required = Skill::factory()->create(['name' => 'Food hygiene']);
        $user->studentProfile->skills()->create([
            'skill_id' => null,
            'name' => 'food hygiene',
            'type' => 'skill',
        ]);
        $listing = $this->complianceReadyListing();
        $listing->skills()->create([
            'skill_id' => $required->id,
            'importance' => 'required',
        ]);

        $result = $this->evaluate($user, $listing);

        $this->assertSame(ComplianceOutcome::Pass, $result->outcome);
    }

    public function test_duplicate_job_skills_are_rejected(): void
    {
        $employer = Employer::factory()->approved()->create();
        $skill = Skill::factory()->create(['name' => 'English']);

        $this->expectException(ValidationException::class);
        app(SaveJobListing::class)->handle($employer->user, $this->listingInput([
            'skills' => [
                ['skill_id' => $skill->id, 'importance' => 'required'],
                ['skill_id' => $skill->id, 'importance' => 'preferred'],
            ],
        ]));
    }

    public function test_job_skills_cannot_change_after_applications_exist(): void
    {
        $user = $this->complianceReadyStudent();
        $employer = Employer::factory()->approved()->create();
        $skill = Skill::factory()->create(['name' => 'First aid']);
        $listing = app(SaveJobListing::class)->handle($employer->user, $this->listingInput([
            'skills' => [
                ['skill_id' => $skill->id, 'importance' => 'preferred'],
            ],
        ]));
        JobApplication::factory()->create([
            'job_listing_id' => $listing->id,
            'student_profile_id' => $user->studentProfile->id,
        ]);

        $this->expectException(ValidationException::class);
        app(SaveJobListing::class)->handle($employer->user, $this->listingInput([
            'sector_id' => $listing->sector_id,
            'skills' => [],
        ]), $listing->fresh());
    }

    public function test_student_skills_must_come_from_the_shared_list(): void
    {
        $skill = Skill::factory()->create(['name' => 'Customer service']);
        $user = $this->complianceReadyStudent();

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->set('selectedSkillIds', ['PHP'])
            ->call('saveSkills')
            ->assertHasErrors(['selectedSkillIds.0']);

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->set('selectedSkillIds', [$skill->id])
            ->call('saveSkills')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('student_skills', [
            'student_profile_id' => $user->fresh()->studentProfile?->id,
            'skill_id' => $skill->id,
            'name' => 'Customer service',
            'type' => 'skill',
        ]);
    }

    public function test_onboarding_skills_step_uses_a_tag_select(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::Student->value);
        StudentProfile::factory()->incomplete()->for($user)->create([
            'onboarding_step' => 4,
        ]);
        Skill::factory()->create(['name' => 'Customer service']);

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->assertSeeHtml('data-mode="select2-multiple"')
            ->assertDontSee('+ Add skill');
    }

    public function test_employer_job_form_saves_required_and_preferred_skill_tags(): void
    {
        $employer = Employer::factory()->approved()->create();
        $sector = Sector::factory()->create();
        $required = Skill::factory()->create(['name' => 'Customer service']);
        $preferred = Skill::factory()->create(['name' => 'Cash handling']);

        Livewire::actingAs($employer->user)
            ->test(JobForm::class)
            ->assertSeeHtml('data-mode="select2-multiple"')
            ->assertSee('Required skills')
            ->assertSee('Preferred skills')
            ->set('title', 'Harbour cafe attendant')
            ->set('sector_id', $sector->id)
            ->set('employment_type', EmploymentType::PartTime->value)
            ->set('is_unpaid', false)
            ->set('pay_min', '8.50')
            ->set('pay_period', PayPeriod::Hourly->value)
            ->set('scheduled_hours_per_week', 6)
            ->set('work_days', ['fri'])
            ->set('work_starts_at', '10:00')
            ->set('work_ends_at', '16:00')
            ->set('location', 'Paphos harbour')
            ->set('ends_on', now()->addMonth()->toDateString())
            ->set('description', 'Serve guests during a harbour cafe shift for students.')
            ->set('requiredSkillIds', [$required->id])
            ->set('preferredSkillIds', [$preferred->id])
            ->call('saveDraft')
            ->assertHasNoErrors();

        $listing = JobListing::query()->where('title', 'Harbour cafe attendant')->first();
        $this->assertNotNull($listing);
        $this->assertDatabaseHas('job_listing_skills', [
            'job_listing_id' => $listing->id,
            'skill_id' => $required->id,
            'importance' => 'required',
        ]);
        $this->assertDatabaseHas('job_listing_skills', [
            'job_listing_id' => $listing->id,
            'skill_id' => $preferred->id,
            'importance' => 'preferred',
        ]);
    }

    public function test_student_job_page_shows_required_and_preferred_skills(): void
    {
        $user = $this->complianceReadyStudent();
        $required = Skill::factory()->create(['name' => 'Cash handling']);
        $preferred = Skill::factory()->create(['name' => 'Social media']);
        $listing = $this->complianceReadyListing();
        $listing->skills()->create(['skill_id' => $required->id, 'importance' => 'required']);
        $listing->skills()->create(['skill_id' => $preferred->id, 'importance' => 'preferred']);
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        $this->actingAs($user)
            ->get(route('student.jobs.show', ['hash' => $hash]))
            ->assertOk()
            ->assertSee('Cash handling')
            ->assertSee('Required')
            ->assertSee('Social media')
            ->assertSee('Preferred');
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    protected function listingInput(array $overrides = []): array
    {
        $sector = Sector::factory()->create();

        return array_merge([
            'title' => 'Harbour cafe attendant',
            'sector_id' => $sector->id,
            'employment_type' => EmploymentType::PartTime->value,
            'is_unpaid' => false,
            'pay_min' => '8.50',
            'pay_period' => PayPeriod::Hourly->value,
            'scheduled_hours_per_week' => 6,
            'work_days' => ['fri'],
            'work_starts_at' => '10:00',
            'work_ends_at' => '16:00',
            'location' => 'Paphos harbour',
            'ends_on' => now()->addMonth()->toDateString(),
            'description' => 'Serve guests during a harbour cafe shift for students.',
        ], $overrides);
    }

    protected function evaluate(User $user, JobListing $listing): mixed
    {
        return app(EvaluateListingCompliance::class)->handle(
            $user->fresh(['studentProfile']),
            $listing,
            ComplianceDecisionContext::View,
            persist: false,
        );
    }
}
