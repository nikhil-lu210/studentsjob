<?php

namespace Tests\Feature\Employer;

use App\Enums\ApplicationStatus;
use App\Enums\DocumentsStatus;
use App\Enums\Role;
use App\Models\ComplianceDecision;
use App\Models\Employer;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\Skill;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\Concerns\CreatesComplianceReadyStudent;
use Tests\TestCase;

class ApplicantRankingTest extends TestCase
{
    use CreatesComplianceReadyStudent;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RoleModel::findOrCreate(Role::Student->value);
        RoleModel::findOrCreate(Role::Employer->value);
    }

    public function test_employer_applicants_url_ranks_eligible_students_by_the_shared_score(): void
    {
        [$employer, $listing, $hash] = $this->ownedListing();
        $strong = $this->applicant($listing, 'Strong Match', skills: ['Microsoft Excel'], documents: DocumentsStatus::Approved);
        $weak = $this->applicant($listing, 'Weak Match', skills: [], documents: DocumentsStatus::Approved);

        $this->actingAs($employer->user)
            ->get('/employer/jobs/'.$hash.'/applicants')
            ->assertOk()
            ->assertSee('Strong Match')
            ->assertSee('Weak Match')
            ->assertSee('1/1 skills matched')
            ->assertSeeInOrder(['Strong Match', 'Weak Match']);

        $this->assertSame(
            url('/employer/jobs/'.$hash.'/applicants'),
            route('employer.jobs.applicants', ['hash' => $hash]),
        );
        $this->assertNotNull($strong);
        $this->assertNotNull($weak);
    }

    public function test_applicants_who_no_longer_pass_are_separate_and_never_ranked_above_eligible_ones(): void
    {
        [$employer, $listing, $hash] = $this->ownedListing();
        $eligible = $this->applicant($listing, 'Still Eligible', skills: [], documents: DocumentsStatus::Approved);
        $blocked = $this->applicant($listing, 'Now Blocked', skills: [], documents: DocumentsStatus::Approved);
        $blocked->studentProfile->availabilityPeriods()->delete();

        $html = $this->actingAs($employer->user)
            ->get(route('employer.jobs.applicants', ['hash' => $hash]))
            ->assertOk()
            ->assertSee('Still Eligible')
            ->assertSee('Now Blocked')
            ->getContent();

        $this->assertStringContainsString('data-test="ranked-applicant-'.$eligible->id.'"', $html);
        $this->assertStringNotContainsString('data-test="ranked-applicant-'.$blocked->id.'"', $html);
        $this->assertStringContainsString('data-test="ineligible-applicant-'.$blocked->id.'"', $html);
        $this->assertStringContainsString('availability', strtolower($html));
        $this->assertTrue(strpos($html, 'Still Eligible') < strpos($html, 'Now Blocked'));
    }

    public function test_verified_status_is_a_label_and_does_not_override_a_hard_constraint(): void
    {
        [$employer, $listing, $hash] = $this->ownedListing();
        $verifiedBlocked = $this->applicant($listing, 'Verified Blocked', skills: ['Microsoft Excel'], documents: DocumentsStatus::Approved);
        $unverifiedEligible = $this->applicant($listing, 'Unverified Eligible', skills: [], documents: DocumentsStatus::Pending);
        $verifiedBlocked->studentProfile->availabilityPeriods()->delete();

        $html = $this->actingAs($employer->user)
            ->get(route('employer.jobs.show', ['hash' => $hash]))
            ->assertOk()
            ->assertSee('Documents approved')
            ->assertSee('Documents not approved')
            ->getContent();

        $this->assertStringContainsString('data-test="ranked-applicant-'.$unverifiedEligible->id.'"', $html);
        $this->assertStringContainsString('data-test="ineligible-applicant-'.$verifiedBlocked->id.'"', $html);
        $this->assertTrue(strpos($html, 'Unverified Eligible') < strpos($html, 'Verified Blocked'));
    }

    public function test_equal_scores_use_the_same_tie_break_and_then_application_id(): void
    {
        [$employer, $listing, $hash] = $this->ownedListing(['skills' => false]);
        $first = $this->applicant($listing, 'First Applicant', skills: [], documents: DocumentsStatus::Pending);
        $second = $this->applicant($listing, 'Second Applicant', skills: [], documents: DocumentsStatus::Approved);

        $this->assertTrue($first->id < $second->id);

        $this->actingAs($employer->user)
            ->get(route('employer.jobs.applicants', ['hash' => $hash]))
            ->assertOk()
            ->assertSeeInOrder(['First Applicant', 'Second Applicant']);
    }

    public function test_employer_cannot_open_another_companys_applicants(): void
    {
        [, $listing, $hash] = $this->ownedListing();
        $this->applicant($listing, 'Private Applicant', skills: [], documents: DocumentsStatus::Approved);
        $other = Employer::factory()->approved()->create();

        $this->actingAs($other->user)
            ->get(route('employer.jobs.applicants', ['hash' => $hash]))
            ->assertForbidden()
            ->assertDontSee('Private Applicant');
    }

    public function test_an_accepted_applicant_is_not_marked_ineligible_by_counting_this_job_twice(): void
    {
        [$employer, $listing, $hash] = $this->ownedListing(['scheduled_hours_per_week' => 12]);
        $application = $this->applicant($listing, 'Already Hired', skills: [], documents: DocumentsStatus::Approved);
        $application->studentProfile->forceFill(['max_weekly_hours' => 12])->save();
        $application->forceFill([
            'status' => ApplicationStatus::Accepted,
            'offered_hours_per_week' => 12,
            'offer_starts_on' => now()->addWeek()->toDateString(),
            'offered_at' => now()->subDay(),
            'decided_at' => now(),
        ])->save();

        $this->actingAs($employer->user)
            ->get(route('employer.jobs.applicants', ['hash' => $hash]))
            ->assertOk()
            ->assertSee('Already Hired')
            ->assertSee('data-test="ranked-applicant-'.$application->id.'"', false)
            ->assertDontSee('data-test="ineligible-applicant-'.$application->id.'"', false);
    }

    public function test_opening_the_applicant_ranking_does_not_write_compliance_records(): void
    {
        [$employer, $listing, $hash] = $this->ownedListing();
        $this->applicant($listing, 'Quiet Applicant', skills: [], documents: DocumentsStatus::Approved);
        $before = ComplianceDecision::query()->count();

        $this->actingAs($employer->user)
            ->get(route('employer.jobs.applicants', ['hash' => $hash]))
            ->assertOk();

        $this->assertSame($before, ComplianceDecision::query()->count());
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array{0: Employer, 1: JobListing, 2: string}
     */
    protected function ownedListing(array $overrides = []): array
    {
        $employer = Employer::factory()->approved()->create();
        $withSkills = $overrides['skills'] ?? true;
        unset($overrides['skills']);

        $listing = $this->complianceReadyListing(array_merge([
            'employer_id' => $employer->id,
            'company_name' => $employer->company_name,
            'title' => 'Harbour ranking role',
        ], $overrides));

        if ($withSkills) {
            $skill = Skill::query()->firstOrCreate(
                ['slug' => 'microsoft-excel'],
                ['name' => 'Microsoft Excel', 'active' => true],
            );
            $listing->skills()->create([
                'skill_id' => $skill->id,
                'importance' => 'preferred',
            ]);
        }

        return [$employer, $listing, app(JobIdEncoder::class)->encode($listing->id)];
    }

    /**
     * @param  list<string>  $skills
     */
    protected function applicant($listing, string $name, array $skills, DocumentsStatus $documents): JobApplication
    {
        $user = $this->complianceReadyStudent();
        $user->forceFill(['name' => $name])->save();
        $user->studentProfile->forceFill(['documents_status' => $documents])->save();

        foreach ($skills as $skillName) {
            $skill = Skill::query()->firstOrCreate(
                ['slug' => str($skillName)->slug()->toString()],
                ['name' => $skillName, 'active' => true],
            );
            $user->studentProfile->skills()->create([
                'skill_id' => $skill->id,
                'name' => $skill->name,
                'type' => 'skill',
            ]);
        }

        return JobApplication::factory()->create([
            'student_profile_id' => $user->studentProfile->id,
            'job_listing_id' => $listing->id,
            'status' => ApplicationStatus::Submitted,
        ]);
    }
}
