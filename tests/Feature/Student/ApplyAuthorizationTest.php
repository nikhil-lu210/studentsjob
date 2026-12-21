<?php

namespace Tests\Feature\Student;

use App\Actions\Student\ApplyToJob;
use App\Enums\ApplicationStatus;
use App\Enums\JobListingLifecycleStatus;
use App\Enums\Role;
use App\Livewire\Student\JobShow;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Student\StudentCanApply;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\Concerns\CreatesComplianceReadyStudent;
use Tests\TestCase;

class ApplyAuthorizationTest extends TestCase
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

    public function test_student_cannot_apply_without_completed_profile(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->incomplete()->create());

        $this->assertFalse(StudentCanApply::check($user));
    }

    public function test_student_cannot_apply_when_documents_are_pending(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->completed()->create());

        $this->assertFalse(StudentCanApply::check($user));
    }

    public function test_student_can_apply_when_documents_are_approved(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());

        $this->assertTrue(StudentCanApply::check($user));
    }

    public function test_apply_action_forbidden_when_documents_pending(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->completed()->create());
        $listing = JobListing::factory()->published()->create();

        $this->expectException(AuthorizationException::class);

        app(ApplyToJob::class)->apply($user, $listing, 'Short note about evenings.');
    }

    public function test_apply_action_rejects_unpublished_listing(): void
    {
        $user = $this->complianceReadyStudent();
        $listing = $this->complianceReadyListing([
            'lifecycle_status' => JobListingLifecycleStatus::Draft,
            'is_published' => false,
            'published_at' => null,
        ]);

        $this->expectException(ModelNotFoundException::class);

        app(ApplyToJob::class)->apply($user, $listing, 'Short note about evenings.');
    }

    public function test_apply_action_rejects_ended_listing(): void
    {
        $user = $this->complianceReadyStudent();
        $listing = $this->complianceReadyListing();
        $listing->forceFill(['ends_on' => now()->subDay()->toDateString()])->save();

        $this->expectException(ModelNotFoundException::class);

        app(ApplyToJob::class)->apply($user, $listing, 'Short note about evenings.');
    }

    public function test_apply_action_rejects_ineligible_listing(): void
    {
        $user = $this->complianceReadyStudent();
        $listing = $this->complianceReadyListing(['is_student_eligible' => false]);

        $this->expectException(AuthorizationException::class);

        app(ApplyToJob::class)->apply($user, $listing, 'Short note about evenings.');
    }

    public function test_apply_persists_application(): void
    {
        $user = $this->complianceReadyStudent();
        $listing = $this->complianceReadyListing();

        $application = app(ApplyToJob::class)->apply($user, $listing, 'I can cover weekend harbour shifts.');

        $this->assertInstanceOf(JobApplication::class, $application);
        $this->assertSame(ApplicationStatus::Submitted, $application->status);
        $this->assertDatabaseHas('job_applications', [
            'student_profile_id' => $user->studentProfile->id,
            'job_listing_id' => $listing->id,
        ]);
    }

    public function test_livewire_apply_on_detail_is_forbidden_when_documents_pending(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->completed()->create());
        $listing = JobListing::factory()->published()->create();
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        Livewire::actingAs($user)
            ->test(JobShow::class, ['hash' => $hash])
            ->set('note', 'I can cover weekend harbour shifts.')
            ->call('apply')
            ->assertForbidden();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }
}
