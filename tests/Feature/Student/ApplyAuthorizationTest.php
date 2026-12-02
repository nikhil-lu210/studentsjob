<?php

namespace Tests\Feature\Student;

use App\Actions\Student\ApplyToJob;
use App\Enums\Role;
use App\Livewire\Student\Applications;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Student\StudentCanApply;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Illuminate\Auth\Access\AuthorizationException;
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

    public function test_apply_action_returns_forbidden_when_not_allowed(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->completed()->create());

        $this->expectException(AuthorizationException::class);

        app(ApplyToJob::class)->apply($user, 'job-demo-1');
    }

    public function test_livewire_apply_is_forbidden_when_documents_pending(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->completed()->create());

        Livewire::actingAs($user)
            ->test(Applications::class)
            ->call('apply', jobId: 'job-demo-1')
            ->assertForbidden();
    }

    public function test_livewire_apply_succeeds_when_documents_approved(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());

        Livewire::actingAs($user)
            ->test(Applications::class)
            ->call('apply', jobId: 'job-demo-1')
            ->assertHasNoErrors();
    }
}
