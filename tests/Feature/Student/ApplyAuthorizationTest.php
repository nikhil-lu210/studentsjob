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
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class ApplyAuthorizationTest extends TestCase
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

        app(ApplyToJob::class)->apply($user, $listing);
    }

    public function test_apply_action_rejects_unpublished_listing(): void
    {
        config(['student_applications.live' => true]);

        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        $listing = JobListing::factory()->unpublished()->create();

        $this->expectException(ModelNotFoundException::class);

        app(ApplyToJob::class)->apply($user, $listing);
    }

    public function test_apply_action_rejects_ended_listing(): void
    {
        config(['student_applications.live' => true]);

        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        $listing = JobListing::factory()->published()->ended()->create();

        $this->expectException(ModelNotFoundException::class);

        app(ApplyToJob::class)->apply($user, $listing);
    }

    public function test_apply_action_rejects_ineligible_listing(): void
    {
        config(['student_applications.live' => true]);

        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        $listing = JobListing::factory()->published()->ineligible()->create();

        $this->expectException(AuthorizationException::class);

        app(ApplyToJob::class)->apply($user, $listing);
    }

    public function test_apply_action_blocked_when_applications_not_live(): void
    {
        config(['student_applications.live' => false]);

        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        $listing = JobListing::factory()->published()->create();

        $this->expectException(AuthorizationException::class);

        app(ApplyToJob::class)->apply($user, $listing);
    }

    public function test_apply_action_fails_clearly_when_live_but_applications_not_persisted(): void
    {
        config(['student_applications.live' => true]);

        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        $listing = JobListing::factory()->published()->create();

        try {
            app(ApplyToJob::class)->apply($user, $listing);
            $this->fail('ApplyToJob should not succeed until applications are persisted.');
        } catch (AuthorizationException $exception) {
            $this->assertSame(ApplyToJob::NOT_PERSISTED_MESSAGE, $exception->getMessage());
        }
    }

    public function test_livewire_apply_on_detail_is_forbidden_when_documents_pending(): void
    {
        config(['student_applications.live' => true]);

        $user = $this->studentWithProfile(fn ($factory) => $factory->completed()->create());
        $listing = JobListing::factory()->published()->create();
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        Livewire::actingAs($user)
            ->test(JobShow::class, ['hash' => $hash])
            ->call('apply')
            ->assertForbidden();
    }

    public function test_livewire_apply_on_detail_forbidden_when_applications_not_live(): void
    {
        config(['student_applications.live' => false]);

        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        $listing = JobListing::factory()->published()->create();
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        Livewire::actingAs($user)
            ->test(JobShow::class, ['hash' => $hash])
            ->call('apply')
            ->assertForbidden();
    }
}
