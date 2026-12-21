<?php

namespace Tests\Feature\Student;

use App\Enums\ApplicationStatus;
use App\Enums\Role;
use App\Livewire\Student\JobShow;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Student\StudentCanApply;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\Concerns\CreatesComplianceReadyStudent;
use Tests\TestCase;

class JobShowTest extends TestCase
{
    use CreatesComplianceReadyStudent;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RoleModel::findOrCreate(Role::Student->value);
        RoleModel::findOrCreate(Role::Institute->value);
    }

    protected function studentWithProfile(callable $profileState): User
    {
        $user = User::factory()->create();
        $user->assignRole(Role::Student->value);
        $profileState(StudentProfile::factory()->for($user));

        return $user;
    }

    public function test_eligible_job_hash_resolves_to_detail_page(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        $listing = JobListing::factory()->published()->create([
            'title' => 'Harbour cafe attendant',
            'description' => 'Serve guests on evening shifts by the harbour.',
        ]);
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        $this->actingAs($user)
            ->get(route('student.jobs.show', ['hash' => $hash]))
            ->assertOk()
            ->assertSee('Harbour cafe attendant', false)
            ->assertSee('Serve guests on evening shifts by the harbour.', false)
            ->assertSee('Role overview', false);
    }

    public function test_invalid_hash_and_unpublished_return_same_not_found(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        $unpublished = JobListing::factory()->unpublished()->create();
        $unpublishedHash = app(JobIdEncoder::class)->encode($unpublished->id);
        $ended = JobListing::factory()->published()->ended()->create();
        $endedHash = app(JobIdEncoder::class)->encode($ended->id);

        $this->actingAs($user)
            ->get(route('student.jobs.show', ['hash' => 'not-a-valid-hash']))
            ->assertNotFound();

        $this->actingAs($user)
            ->get(route('student.jobs.show', ['hash' => $unpublishedHash]))
            ->assertNotFound();

        $this->actingAs($user)
            ->get(route('student.jobs.show', ['hash' => $endedHash]))
            ->assertNotFound();
    }

    public function test_encoder_round_trips_listing_id(): void
    {
        $listing = JobListing::factory()->published()->create();
        $encoder = app(JobIdEncoder::class);

        $hash = $encoder->encode($listing->id);

        $this->assertSame($listing->id, $encoder->decode($hash));
        $this->assertTrue($encoder->findPublished($hash)?->is($listing));
    }

    public function test_job_show_hash_is_locked_against_client_tampering(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        $listing = JobListing::factory()->published()->create();
        $other = JobListing::factory()->published()->create();
        $hash = app(JobIdEncoder::class)->encode($listing->id);
        $otherHash = app(JobIdEncoder::class)->encode($other->id);

        try {
            Livewire::actingAs($user)
                ->test(JobShow::class, ['hash' => $hash])
                ->set('hash', $otherHash);

            $this->fail('Expected CannotUpdateLockedPropertyException when tampering with locked hash.');
        } catch (CannotUpdateLockedPropertyException $exception) {
            $this->assertSame('hash', $exception->property);
            $this->assertStringContainsString('hash', strtolower($exception->getMessage()));
        }
    }

    public function test_job_show_does_not_expose_numeric_listing_id_as_public_property(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        $listing = JobListing::factory()->published()->create();
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        $component = Livewire::actingAs($user)
            ->test(JobShow::class, ['hash' => $hash]);

        $this->assertArrayNotHasKey('jobListingId', $component->instance()->all());
    }

    public function test_apply_on_show_page_is_forbidden_when_documents_pending(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->completed()->create());
        $this->assertFalse(StudentCanApply::check($user));

        $listing = JobListing::factory()->published()->create();
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        Livewire::actingAs($user)
            ->test(JobShow::class, ['hash' => $hash])
            ->set('note', 'I can cover weekend harbour shifts.')
            ->call('apply')
            ->assertForbidden();
    }

    public function test_eligible_student_can_apply_from_show_page(): void
    {
        $user = $this->complianceReadyStudent();
        $listing = $this->complianceReadyListing();
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        Livewire::actingAs($user)
            ->test(JobShow::class, ['hash' => $hash])
            ->assertSee('data-test="apply-job"', false)
            ->set('note', 'I can cover weekend harbour shifts.')
            ->call('apply')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('job_applications', [
            'student_profile_id' => $user->studentProfile->id,
            'job_listing_id' => $listing->id,
        ]);
    }

    public function test_apply_succeeds_without_a_note(): void
    {
        $user = $this->complianceReadyStudent();
        $listing = $this->complianceReadyListing();
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        Livewire::actingAs($user)
            ->test(JobShow::class, ['hash' => $hash])
            ->set('note', '')
            ->call('apply')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('job_applications', [
            'student_profile_id' => $user->studentProfile->id,
            'job_listing_id' => $listing->id,
            'note' => null,
        ]);
    }

    public function test_published_ineligible_opens_with_locked_text_and_no_button(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        $listing = JobListing::factory()->published()->ineligible()->create([
            'title' => 'Locked detail role',
        ]);
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        $html = $this->actingAs($user)
            ->get(route('student.jobs.show', ['hash' => $hash]))
            ->assertOk()
            ->assertSee('Locked detail role', false)
            ->assertSee('This role isn’t open for student applications right now.', false)
            ->getContent();

        $this->assertStringNotContainsString('data-test="apply-job"', $html);
        $this->assertStringNotContainsString('wire:click="apply"', $html);
    }

    public function test_eligible_with_approved_docs_sees_apply_form(): void
    {
        $user = $this->complianceReadyStudent();
        $this->assertTrue(StudentCanApply::check($user));

        $listing = $this->complianceReadyListing();
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        $this->actingAs($user)
            ->get(route('student.jobs.show', ['hash' => $hash]))
            ->assertOk()
            ->assertSee('data-test="apply-job"', false)
            ->assertSee('Not applied', false);
    }

    public function test_job_page_shows_applied_status_and_the_matching_action(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        $listing = JobListing::factory()->published()->create(['title' => 'Applied harbour role']);
        JobApplication::factory()->create([
            'student_profile_id' => $user->studentProfile->id,
            'job_listing_id' => $listing->id,
            'status' => ApplicationStatus::Submitted,
        ]);
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        $this->actingAs($user)
            ->get(route('student.jobs.show', ['hash' => $hash]))
            ->assertOk()
            ->assertSee('Already applied · Submitted', false)
            ->assertSee('Withdraw application', false)
            ->assertSee('My applications', false)
            ->assertDontSee('data-test="apply-job"', false);

        $hired = JobListing::factory()->published()->create(['title' => 'Hired harbour role']);
        JobApplication::factory()->accepted(10)->create([
            'student_profile_id' => $user->studentProfile->id,
            'job_listing_id' => $hired->id,
        ]);
        $hiredHash = app(JobIdEncoder::class)->encode($hired->id);

        $this->actingAs($user)
            ->get(route('student.jobs.show', ['hash' => $hiredHash]))
            ->assertOk()
            ->assertSee('Already applied · Accepted', false)
            ->assertSee('Leave this job', false);
    }

    public function test_eligible_with_pending_docs_sees_documents_message(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->completed()->create());
        $listing = JobListing::factory()->published()->create();
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        $this->actingAs($user)
            ->get(route('student.jobs.show', ['hash' => $hash]))
            ->assertOk()
            ->assertSee(StudentCanApply::APPLY_BLOCKED_MESSAGE, false);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }
}
