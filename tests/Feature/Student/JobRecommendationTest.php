<?php

namespace Tests\Feature\Student;

use App\Enums\EmploymentType;
use App\Enums\Role;
use App\Livewire\Student\Recommendations;
use App\Models\ComplianceDecision;
use App\Models\JobApplication;
use App\Models\Sector;
use App\Models\Skill;
use App\Models\StudentClassSlot;
use App\Models\StudentTimetable;
use App\Models\User;
use App\Support\Jobs\JobRecommendationScorer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\Concerns\CreatesComplianceReadyStudent;
use Tests\TestCase;

class JobRecommendationTest extends TestCase
{
    use CreatesComplianceReadyStudent;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RoleModel::findOrCreate(Role::Student->value);
        RoleModel::findOrCreate(Role::Employer->value);
    }

    public function test_recommendations_have_a_stable_student_url(): void
    {
        $user = $this->complianceReadyStudent();
        $this->complianceReadyListing(['title' => 'Open harbour role']);

        $this->actingAs($user)
            ->get('/student/recommendations')
            ->assertOk()
            ->assertSee('Recommendations')
            ->assertSee('Open harbour role')
            ->assertSee('60% skills')
            ->assertSee('40% preferences');

        $this->assertSame(url('/student/recommendations'), route('student.recommendations'));
    }

    public function test_guest_and_employer_cannot_open_recommendations(): void
    {
        $this->get('/student/recommendations')->assertRedirect();

        $employer = User::factory()->create();
        $employer->assignRole(Role::Employer->value);

        $this->actingAs($employer)
            ->get('/student/recommendations')
            ->assertForbidden();
    }

    public function test_only_eligible_jobs_are_ranked_and_excluded_jobs_show_the_hard_constraint(): void
    {
        $user = $this->complianceReadyStudent();
        $eligible = $this->complianceReadyListing(['title' => 'Eligible evening role']);
        $blocked = $this->complianceReadyListing(['title' => 'Clashing class role']);
        $required = Skill::factory()->create(['name' => 'Food hygiene']);
        $blocked->skills()->create([
            'skill_id' => $required->id,
            'importance' => 'required',
        ]);

        $html = $this->actingAs($user)
            ->get(route('student.recommendations'))
            ->assertOk()
            ->assertSee('Eligible evening role')
            ->assertSee('Clashing class role')
            ->getContent();

        $this->assertTrue(
            strpos($html, 'Eligible evening role') < strpos($html, 'Clashing class role'),
        );
        $this->assertStringContainsString('This job requires Food hygiene', $html);
        $this->assertStringNotContainsString('data-test="recommended-job-'.$blocked->id.'"', $html);
        $this->assertStringContainsString('data-test="recommended-job-'.$eligible->id.'"', $html);
        $this->assertStringContainsString('data-test="excluded-job-'.$blocked->id.'"', $html);
    }

    public function test_skills_and_preferences_are_normalised_and_weighted(): void
    {
        $user = $this->complianceReadyStudent();
        $hospitality = Sector::query()->where('slug', 'hospitality')->firstOrFail();
        $retail = Sector::query()->where('slug', 'retail')->firstOrFail();
        $excel = Skill::factory()->create(['name' => 'Microsoft Excel']);
        $barista = Skill::factory()->create(['name' => 'Barista skills']);
        $user->studentProfile->skills()->create([
            'skill_id' => $excel->id,
            'name' => $excel->name,
            'type' => 'skill',
        ]);
        $user->studentProfile->preferredSectors()->attach($retail->id);

        $skillsJob = $this->complianceReadyListing([
            'title' => 'Skills only harbour role',
            'sector_id' => $hospitality->id,
        ]);
        $skillsJob->skills()->create(['skill_id' => $excel->id, 'importance' => 'preferred']);

        $preferenceJob = $this->complianceReadyListing([
            'title' => 'Preference only harbour role',
            'sector_id' => $retail->id,
        ]);
        $preferenceJob->skills()->create(['skill_id' => $barista->id, 'importance' => 'preferred']);

        $scorer = app(JobRecommendationScorer::class);
        $skillsScore = $scorer->score($user->studentProfile->fresh(), $skillsJob->fresh(['skills', 'sector']));
        $preferenceScore = $scorer->score($user->studentProfile->fresh(), $preferenceJob->fresh(['skills', 'sector']));

        $this->assertSame(100.0, $skillsScore['skills_score']);
        $this->assertSame(0.0, $skillsScore['preferences_score']);
        $this->assertSame(60.0, $skillsScore['overall_score']);
        $this->assertSame(0.0, $preferenceScore['skills_score']);
        $this->assertSame(100.0, $preferenceScore['preferences_score']);
        $this->assertSame(40.0, $preferenceScore['overall_score']);

        Livewire::actingAs($user)
            ->test(Recommendations::class)
            ->assertSeeInOrder([
                'Skills only harbour role',
                'Preference only harbour role',
            ])
            ->assertSee('1/1 skills matched')
            ->assertSee('Preferred category');
    }

    public function test_changing_the_weights_changes_the_order(): void
    {
        config([
            'recommendations.skills_weight' => 0.20,
            'recommendations.preferences_weight' => 0.80,
        ]);

        $user = $this->complianceReadyStudent();
        $hospitality = Sector::query()->where('slug', 'hospitality')->firstOrFail();
        $retail = Sector::query()->where('slug', 'retail')->firstOrFail();
        $excel = Skill::factory()->create(['name' => 'Microsoft Excel']);
        $barista = Skill::factory()->create(['name' => 'Barista skills']);
        $user->studentProfile->skills()->create([
            'skill_id' => $excel->id,
            'name' => $excel->name,
            'type' => 'skill',
        ]);
        $user->studentProfile->preferredSectors()->attach($retail->id);

        $skillsJob = $this->complianceReadyListing([
            'title' => 'Skills only harbour role',
            'sector_id' => $hospitality->id,
        ]);
        $skillsJob->skills()->create(['skill_id' => $excel->id, 'importance' => 'preferred']);

        $preferenceJob = $this->complianceReadyListing([
            'title' => 'Preference only harbour role',
            'sector_id' => $retail->id,
        ]);
        $preferenceJob->skills()->create(['skill_id' => $barista->id, 'importance' => 'preferred']);

        Livewire::actingAs($user)
            ->test(Recommendations::class)
            ->assertSeeInOrder([
                'Preference only harbour role',
                'Skills only harbour role',
            ]);
    }

    public function test_partial_skill_match_is_a_percentage_of_the_jobs_listed_skills(): void
    {
        $user = $this->complianceReadyStudent();
        $excel = Skill::factory()->create(['name' => 'Microsoft Excel']);
        $greek = Skill::factory()->create(['name' => 'Greek']);
        $user->studentProfile->skills()->create([
            'skill_id' => $excel->id,
            'name' => $excel->name,
            'type' => 'skill',
        ]);

        $listing = $this->complianceReadyListing(['title' => 'Partial skill role']);
        $listing->skills()->create(['skill_id' => $excel->id, 'importance' => 'preferred']);
        $listing->skills()->create(['skill_id' => $greek->id, 'importance' => 'preferred']);

        $score = app(JobRecommendationScorer::class)->score(
            $user->studentProfile->fresh(),
            $listing->fresh(['skills']),
        );

        $this->assertSame(50.0, $score['skills_score']);
        $this->assertSame(1, $score['matched_skills']);
        $this->assertSame(2, $score['job_skills']);
    }

    public function test_ties_use_skills_then_publish_date_then_listing_id(): void
    {
        $user = $this->complianceReadyStudent();
        $older = $this->complianceReadyListing(['title' => 'Older tied role']);
        $newer = $this->complianceReadyListing(['title' => 'Newer tied role']);
        $older->forceFill(['published_at' => now()->subDay()])->save();
        $newer->forceFill(['published_at' => now()->subHour()])->save();

        $sameTime = now()->subDays(2);
        $firstId = $this->complianceReadyListing(['title' => 'Lower id tied role']);
        $secondId = $this->complianceReadyListing(['title' => 'Higher id tied role']);
        $firstId->forceFill(['published_at' => $sameTime])->save();
        $secondId->forceFill(['published_at' => $sameTime])->save();

        $this->assertTrue($firstId->id < $secondId->id);

        Livewire::actingAs($user)
            ->test(Recommendations::class)
            ->assertSeeInOrder([
                'Newer tied role',
                'Older tied role',
                'Lower id tied role',
                'Higher id tied role',
            ]);
    }

    public function test_empty_cases_stay_predictable(): void
    {
        $user = $this->complianceReadyStudent();

        $this->actingAs($user)
            ->get(route('student.recommendations'))
            ->assertOk()
            ->assertSee('No eligible jobs to recommend right now.');

        $noSkillJob = $this->complianceReadyListing(['title' => 'Job with no skills']);
        $score = app(JobRecommendationScorer::class)->score(
            $user->studentProfile->fresh(),
            $noSkillJob->fresh(['skills']),
        );

        $this->assertSame(0.0, $score['skills_score']);
        $this->assertSame(0.0, $score['preferences_score']);
        $this->assertSame(0.0, $score['overall_score']);

        $this->actingAs($user)
            ->get(route('student.recommendations'))
            ->assertSee('Job with no skills')
            ->assertSee('This job lists no skills')
            ->assertSee('No preferences set');

        $skilled = Skill::factory()->create(['name' => 'Cash handling']);
        $skilledJob = $this->complianceReadyListing(['title' => 'Job needing a skill']);
        $skilledJob->skills()->create(['skill_id' => $skilled->id, 'importance' => 'preferred']);

        $emptyStudent = app(JobRecommendationScorer::class)->score(
            $user->studentProfile->fresh(),
            $skilledJob->fresh(['skills']),
        );

        $this->assertSame(0.0, $emptyStudent['skills_score']);
        $this->assertSame(0, $emptyStudent['matched_skills']);
        $this->assertSame(1, $emptyStudent['job_skills']);
    }

    public function test_viewing_recommendations_does_not_write_compliance_or_application_records(): void
    {
        $user = $this->complianceReadyStudent();
        $this->complianceReadyListing(['title' => 'Quiet harbour role']);
        $blocked = $this->complianceReadyListing([
            'title' => 'Too many hours role',
            'scheduled_hours_per_week' => 30,
        ]);

        $decisions = ComplianceDecision::query()->count();
        $applications = JobApplication::query()->count();

        $this->actingAs($user)
            ->get(route('student.recommendations'))
            ->assertOk()
            ->assertSee('Quiet harbour role')
            ->assertSee($blocked->title);

        $this->actingAs($user)->get(route('student.recommendations'))->assertOk();

        $this->assertSame($decisions, ComplianceDecision::query()->count());
        $this->assertSame($applications, JobApplication::query()->count());
    }

    public function test_class_clash_is_excluded_with_the_schedule_reason(): void
    {
        $user = $this->complianceReadyStudent();
        $listing = $this->complianceReadyListing(['title' => 'Monday clash role']);
        $timetable = StudentTimetable::query()
            ->where('student_profile_id', $user->studentProfile->id)
            ->firstOrFail();
        StudentClassSlot::query()->create([
            'student_timetable_id' => $timetable->id,
            'day' => 'mon',
            'starts_at' => '18:00',
            'ends_at' => '20:00',
            'label' => 'Seminar',
        ]);

        $this->actingAs($user)
            ->get(route('student.recommendations'))
            ->assertOk()
            ->assertSee('Monday clash role')
            ->assertSee('Monday class')
            ->assertDontSee('data-test="recommended-job-'.$listing->id.'"', false)
            ->assertSee('data-test="excluded-job-'.$listing->id.'"', false);
    }

    public function test_jobs_closed_to_students_are_not_recommended(): void
    {
        $user = $this->complianceReadyStudent();
        $open = $this->complianceReadyListing(['title' => 'Open student role']);
        $closed = $this->complianceReadyListing([
            'title' => 'Closed student role',
            'is_student_eligible' => false,
        ]);

        $result = app(JobRecommendationScorer::class)->forUser($user);
        $recommended = $result['recommended']->map(fn (array $row): int => (int) $row['listing']->id)->all();
        $excluded = $result['excluded']->first(fn (array $row): bool => (int) $row['listing']->id === $closed->id);

        $this->assertContains($open->id, $recommended);
        $this->assertNotContains($closed->id, $recommended);
        $this->assertNotNull($excluded);
        $this->assertSame('This role isn’t open for student applications right now.', $excluded['reason']);
    }

    public function test_jobs_the_student_already_applied_to_are_not_recommended(): void
    {
        $user = $this->complianceReadyStudent();
        $open = $this->complianceReadyListing(['title' => 'Still open role']);
        $applied = $this->complianceReadyListing(['title' => 'Already applied role']);
        JobApplication::query()->create([
            'student_profile_id' => $user->studentProfile->id,
            'job_listing_id' => $applied->id,
            'status' => 'submitted',
        ]);

        $result = app(JobRecommendationScorer::class)->forUser($user);
        $recommended = $result['recommended']->map(fn (array $row): int => (int) $row['listing']->id)->all();
        $excluded = $result['excluded']->first(fn (array $row): bool => (int) $row['listing']->id === $applied->id);

        $this->assertContains($open->id, $recommended);
        $this->assertNotContains($applied->id, $recommended);
        $this->assertNotNull($excluded);
        $this->assertSame('You have already applied to this listing.', $excluded['reason']);
    }

    public function test_preferred_job_type_counts_toward_the_preference_score(): void
    {
        $user = $this->complianceReadyStudent();
        $user->studentProfile->preferredEmploymentTypes()->create([
            'employment_type' => EmploymentType::Internship->value,
        ]);
        $listing = $this->complianceReadyListing([
            'title' => 'Internship match role',
            'employment_type' => EmploymentType::Internship->value,
        ]);

        $score = app(JobRecommendationScorer::class)->score(
            $user->studentProfile->fresh(),
            $listing,
        );

        $this->assertSame(100.0, $score['preferences_score']);
        $this->assertTrue($score['preferred_type']);
    }
}
