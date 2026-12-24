<?php

namespace Tests\Feature\Student;

use App\Actions\Student\SaveStudentAvailability;
use App\Enums\ApplicationStatus;
use App\Enums\EmploymentType;
use App\Enums\Role;
use App\Livewire\Student\Jobs;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\Sector;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\Concerns\CreatesComplianceReadyStudent;
use Tests\TestCase;

class JobListingsBrowseTest extends TestCase
{
    use CreatesComplianceReadyStudent;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RoleModel::findOrCreate(Role::Student->value);
    }

    protected function studentWithProfile(callable $profileState): User
    {
        $user = User::factory()->create();
        $user->assignRole(Role::Student->value);
        $profileState(StudentProfile::factory()->for($user));

        return $user;
    }

    public function test_empty_jobs_list_explains_why_and_offers_next_step(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());

        $this->actingAs($user)
            ->get(route('student.jobs'))
            ->assertOk()
            ->assertSee('No roles match these filters.', false)
            ->assertSee('Clear filters', false);
    }

    public function test_empty_overview_recommendations_link_to_browse(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());

        $this->actingAs($user)
            ->get(route('student.overview'))
            ->assertOk()
            ->assertSee('No recommended jobs right now.', false)
            ->assertSee('Browse all jobs', false);
    }

    public function test_published_jobs_appear_and_unpublished_do_not(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        $published = JobListing::factory()->published()->create(['title' => 'Visible harbour role']);
        JobListing::factory()->unpublished()->create(['title' => 'Hidden draft role']);

        $hash = app(JobIdEncoder::class)->encode($published->id);

        $this->actingAs($user)
            ->get(route('student.jobs'))
            ->assertOk()
            ->assertSee('Visible harbour role', false)
            ->assertDontSee('Hidden draft role', false)
            ->assertSee(route('student.jobs.show', ['hash' => $hash], absolute: false), false);
    }

    public function test_jobs_list_marks_roles_the_student_already_applied_to(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        $applied = JobListing::factory()->published()->create(['title' => 'Applied harbour role']);
        JobListing::factory()->published()->create(['title' => 'Open harbour role']);
        JobApplication::factory()->create([
            'student_profile_id' => $user->studentProfile->id,
            'job_listing_id' => $applied->id,
            'status' => ApplicationStatus::Shortlisted,
        ]);

        $html = $this->actingAs($user)
            ->get(route('student.jobs'))
            ->assertOk()
            ->assertSee('Already applied · Shortlisted', false)
            ->assertSee('Not applied', false)
            ->assertSee('VIEW APPLICATION', false)
            ->getContent();

        $this->assertStringContainsString('Visa sponsorship only', $html);
        $this->assertStringNotContainsString('rounded-lg border border-hairline px-3.5 py-2.5 text-sm text-ink', $html);
    }

    public function test_locked_list_card_has_no_link(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        $locked = JobListing::factory()->published()->ineligible()->create([
            'title' => 'Locked supervisor role',
        ]);
        $hash = app(JobIdEncoder::class)->encode($locked->id);

        $html = $this->actingAs($user)
            ->get(route('student.jobs'))
            ->assertOk()
            ->assertSee('Locked supervisor role', false)
            ->assertSee('This role isn’t open for student applications right now.', false)
            ->getContent();

        $this->assertStringContainsString('data-test="job-card-locked-'.$locked->id.'"', $html);
        $this->assertTrue(
            (bool) preg_match(
                '/data-test="job-card-locked-'.preg_quote((string) $locked->id, '/').'".*?<\/article>/s',
                $html,
                $matches,
            ),
        );
        $this->assertStringNotContainsString('<a ', $matches[0]);
        $this->assertStringNotContainsString($hash, $matches[0]);
    }

    public function test_filter_internship_and_resets_to_page_one(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());

        JobListing::factory()->published()->count(11)->create([
            'employment_type' => EmploymentType::PartTime,
        ]);
        JobListing::factory()->published()->unpaidInternship()->create([
            'title' => 'Only internship on list',
        ]);

        Livewire::actingAs($user)
            ->test(Jobs::class)
            ->set('filter', 'internship')
            ->assertSee('Only internship on list', false)
            ->assertSet('paginators.page', 1);
    }

    public function test_search_and_hours_filters_can_be_combined(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());

        JobListing::factory()->published()->create([
            'title' => 'Harbour cafe shift',
            'company_name' => 'Sunset Wraps',
            'location' => 'Paphos harbour',
            'scheduled_hours_per_week' => 8,
        ]);
        JobListing::factory()->published()->create([
            'title' => 'Harbour night manager',
            'company_name' => 'Sunset Wraps',
            'location' => 'Paphos harbour',
            'scheduled_hours_per_week' => 30,
        ]);
        JobListing::factory()->published()->create([
            'title' => 'Office assistant',
            'company_name' => 'Kings Avenue Books',
            'location' => 'Nicosia',
            'scheduled_hours_per_week' => 8,
        ]);

        Livewire::actingAs($user)
            ->test(Jobs::class)
            ->set('search', 'Harbour')
            ->set('hours', '10')
            ->assertSee('Harbour cafe shift')
            ->assertDontSee('Harbour night manager')
            ->assertDontSee('Office assistant');
    }

    public function test_html_in_listing_text_fields_is_escaped_in_raw_output(): void
    {
        $user = $this->complianceReadyStudent();
        $listing = $this->complianceReadyListing([
            'title' => 'Cafe <script>alert(1)</script>',
            'company_name' => 'Co <img src=x onerror=alert(2)>',
            'location' => 'Town <b>Centre</b>',
            'summary' => 'Summary <script>alert(3)</script> blurb',
            'description' => 'Desc <script>alert(4)</script> body',
            'responsibilities' => ['Prep <img src=x onerror=alert(5)>'],
            'requirements' => ['Must know <b>HTML</b>'],
            'is_recommended' => true,
        ]);
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        $listHtml = $this->actingAs($user)
            ->get(route('student.jobs'))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('Cafe &lt;script&gt;alert(1)&lt;/script&gt;', $listHtml);
        $this->assertStringContainsString('Co &lt;img src=x onerror=alert(2)&gt;', $listHtml);
        $this->assertStringContainsString('Town &lt;b&gt;Centre&lt;/b&gt;', $listHtml);
        $this->assertStringContainsString('Summary &lt;script&gt;alert(3)&lt;/script&gt;', $listHtml);
        $this->assertStringNotContainsString('<script>alert(1)</script>', $listHtml);
        $this->assertStringNotContainsString('<script>alert(3)</script>', $listHtml);
        // description / responsibilities / requirements are not rendered on the list page
        $this->assertStringNotContainsString('Desc &lt;script&gt;alert(4)&lt;/script&gt;', $listHtml);

        $overviewHtml = $this->actingAs($user)
            ->get(route('student.overview'))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('Cafe &lt;script&gt;alert(1)&lt;/script&gt;', $overviewHtml);
        $this->assertStringContainsString('Co &lt;img src=x onerror=alert(2)&gt;', $overviewHtml);
        $this->assertStringContainsString('Town &lt;b&gt;Centre&lt;/b&gt;', $overviewHtml);
        $this->assertStringNotContainsString('<script>alert(1)</script>', $overviewHtml);

        $detailHtml = $this->actingAs($user)
            ->get(route('student.jobs.show', ['hash' => $hash]))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('Cafe &lt;script&gt;alert(1)&lt;/script&gt;', $detailHtml);
        $this->assertStringContainsString('Co &lt;img src=x onerror=alert(2)&gt;', $detailHtml);
        $this->assertStringContainsString('Town &lt;b&gt;Centre&lt;/b&gt;', $detailHtml);
        $this->assertStringContainsString('Desc &lt;script&gt;alert(4)&lt;/script&gt;', $detailHtml);
        $this->assertStringContainsString('Prep &lt;img src=x onerror=alert(5)&gt;', $detailHtml);
        $this->assertStringContainsString('Must know &lt;b&gt;HTML&lt;/b&gt;', $detailHtml);
        $this->assertStringNotContainsString('<script>alert(4)</script>', $detailHtml);
        $this->assertStringNotContainsString('<img src=x onerror=alert(5)>', $detailHtml);
        // summary is list-card only today; detail does not re-render it
        $this->assertStringNotContainsString('Summary &lt;script&gt;alert(3)&lt;/script&gt;', $detailHtml);
    }

    public function test_ended_listing_is_hidden_from_list_and_overview(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        JobListing::factory()->published()->ended()->create([
            'title' => 'Ended harbour role',
            'is_recommended' => true,
        ]);
        JobListing::factory()->published()->create([
            'title' => 'Still open harbour role',
            'starts_on' => now()->addMonth()->toDateString(),
            'ends_on' => null,
        ]);

        $this->actingAs($user)
            ->get(route('student.jobs'))
            ->assertOk()
            ->assertSee('Still open harbour role', false)
            ->assertDontSee('Ended harbour role', false);

        $this->actingAs($user)
            ->get(route('student.overview'))
            ->assertOk()
            ->assertDontSee('Ended harbour role', false);
    }

    public function test_published_listing_in_inactive_sector_still_appears_with_sector_loaded(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        $sector = Sector::factory()->inactive()->create(['name' => 'Legacy sector']);
        JobListing::factory()->published()->create([
            'sector_id' => $sector->id,
            'title' => 'Legacy sector role',
        ]);

        $this->actingAs($user)
            ->get(route('student.jobs'))
            ->assertOk()
            ->assertSee('Legacy sector role', false)
            ->assertSee('Legacy sector', false);
    }

    public function test_jobs_list_paginates_and_filter_resets_to_page_one(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());

        JobListing::factory()->published()->count(12)->create([
            'employment_type' => EmploymentType::PartTime,
            'title' => 'Part-time page filler',
        ]);

        Livewire::actingAs($user)
            ->test(Jobs::class)
            ->assertSee('Part-time page filler', false)
            ->call('gotoPage', 2)
            ->assertSet('paginators.page', 2)
            ->set('filter', 'internship')
            ->assertSet('paginators.page', 1);
    }

    public function test_jobs_list_keeps_ineligible_jobs_visible_with_the_hard_constraint_reason(): void
    {
        $user = $this->complianceReadyStudent();
        app(SaveStudentAvailability::class)->handle($user->studentProfile, [
            ['day' => 'mon', 'starts_at' => '18:00', 'ends_at' => '21:00'],
        ]);

        $blocked = $this->complianceReadyListing([
            'title' => 'Tuesday evening harbour role',
            'work_days' => ['tue'],
            'work_starts_at' => '18:00',
            'work_ends_at' => '22:00',
        ]);
        $open = $this->complianceReadyListing([
            'title' => 'Monday evening harbour role',
            'work_days' => ['mon'],
            'work_starts_at' => '18:00',
            'work_ends_at' => '21:00',
        ]);

        $this->actingAs($user)
            ->get(route('student.jobs'))
            ->assertOk()
            ->assertSee('Tuesday evening harbour role', false)
            ->assertSee('This job needs you on Tuesday 18:00 to 22:00, and you have not marked yourself available that day.', false)
            ->assertSee('Monday evening harbour role', false)
            ->assertSee('data-test="job-card-'.$blocked->id.'"', false)
            ->assertSee('data-test="job-card-'.$open->id.'"', false);
    }

    public function test_scenario_key_never_appears_on_student_screens(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        $listing = JobListing::factory()->published()->recommended()->create([
            'scenario_key' => 'secret-scenario-key-xyz',
            'title' => 'Public title only',
        ]);
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        $this->actingAs($user)->get(route('student.jobs'))->assertDontSee('secret-scenario-key-xyz', false);
        $this->actingAs($user)->get(route('student.overview'))->assertDontSee('secret-scenario-key-xyz', false);
        $this->actingAs($user)->get(route('student.jobs.show', ['hash' => $hash]))->assertDontSee('secret-scenario-key-xyz', false);
    }
}
