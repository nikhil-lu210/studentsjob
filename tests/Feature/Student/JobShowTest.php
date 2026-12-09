<?php

namespace Tests\Feature\Student;

use App\Actions\Student\ApplyToJob;
use App\Enums\Role;
use App\Livewire\Student\JobShow;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Student\StudentCanApply;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class JobShowTest extends TestCase
{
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
        config(['student_applications.live' => true]);

        $user = $this->studentWithProfile(fn ($factory) => $factory->completed()->create());
        $this->assertFalse(StudentCanApply::check($user));

        $listing = JobListing::factory()->published()->create();
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        Livewire::actingAs($user)
            ->test(JobShow::class, ['hash' => $hash])
            ->call('apply')
            ->assertForbidden();
    }

    public function test_apply_on_show_page_forbidden_when_applications_not_live(): void
    {
        config(['student_applications.live' => false]);

        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        $listing = JobListing::factory()->published()->create();
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        Livewire::actingAs($user)
            ->test(JobShow::class, ['hash' => $hash])
            ->assertSee(ApplyToJob::NOT_LIVE_MESSAGE, false)
            ->call('apply')
            ->assertForbidden();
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

    public function test_eligible_with_approved_docs_sees_not_live_message(): void
    {
        config(['student_applications.live' => false]);

        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        $this->assertTrue(StudentCanApply::check($user));

        $listing = JobListing::factory()->published()->create();
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        $this->actingAs($user)
            ->get(route('student.jobs.show', ['hash' => $hash]))
            ->assertOk()
            ->assertSee(ApplyToJob::NOT_LIVE_MESSAGE, false)
            ->assertDontSee('data-test="apply-job"', false);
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

    public function test_live_switch_shows_not_persisted_message_not_success(): void
    {
        config(['student_applications.live' => true]);

        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        $listing = JobListing::factory()->published()->create();
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        $this->actingAs($user)
            ->get(route('student.jobs.show', ['hash' => $hash]))
            ->assertOk()
            ->assertSee(ApplyToJob::NOT_PERSISTED_MESSAGE, false)
            ->assertDontSee('Application submitted', false);
    }
}
