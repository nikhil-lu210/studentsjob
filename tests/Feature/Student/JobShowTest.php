<?php

namespace Tests\Feature\Student;

use App\Enums\Role;
use App\Livewire\Student\JobShow;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Demo\DemoCatalog;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Student\StudentCanApply;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
        $job = collect(DemoCatalog::jobs())->firstWhere('eligible', true);
        $hash = app(JobIdEncoder::class)->encode($job['id']);

        $this->actingAs($user)
            ->get(route('student.jobs.show', ['hash' => $hash]))
            ->assertOk()
            ->assertSee($job['title'], false)
            ->assertSee($job['description'], false)
            ->assertSee('Role overview', false);
    }

    public function test_invalid_hash_returns_not_found(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());

        $this->actingAs($user)
            ->get(route('student.jobs.show', ['hash' => 'not-a-valid-hash']))
            ->assertNotFound();
    }

    public function test_jobs_list_links_use_opaque_hash_not_catalog_id(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        $job = collect(DemoCatalog::jobs())->firstWhere('eligible', true);
        $hash = app(JobIdEncoder::class)->encode($job['id']);

        $this->actingAs($user)
            ->get(route('student.jobs'))
            ->assertOk()
            ->assertSee(route('student.jobs.show', ['hash' => $hash], absolute: false), false)
            ->assertDontSee('/student/jobs/'.$job['id'], false);
    }

    public function test_apply_on_show_page_is_forbidden_when_documents_pending(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->completed()->create());
        $this->assertFalse(StudentCanApply::check($user));

        $job = collect(DemoCatalog::jobs())->firstWhere('eligible', true);
        $hash = app(JobIdEncoder::class)->encode($job['id']);

        Livewire::actingAs($user)
            ->test(JobShow::class, ['hash' => $hash])
            ->call('apply')
            ->assertForbidden();
    }

    public function test_apply_on_show_page_succeeds_when_documents_approved(): void
    {
        $user = $this->studentWithProfile(fn ($factory) => $factory->documentsApproved()->create());
        $job = collect(DemoCatalog::jobs())->firstWhere('eligible', true);
        $hash = app(JobIdEncoder::class)->encode($job['id']);

        Livewire::actingAs($user)
            ->test(JobShow::class, ['hash' => $hash])
            ->call('apply')
            ->assertHasNoErrors();
    }
}
