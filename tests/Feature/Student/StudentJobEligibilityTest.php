<?php

namespace Tests\Feature\Student;

use App\Enums\EmploymentType;
use App\Enums\Role;
use App\Enums\StudentStatus;
use App\Livewire\Student\Jobs;
use App\Models\JobListing;
use App\Models\User;
use App\Support\Student\StudentCanApply;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\Concerns\CreatesComplianceReadyStudent;
use Tests\TestCase;

class StudentJobEligibilityTest extends TestCase
{
    use CreatesComplianceReadyStudent;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RoleModel::findOrCreate(Role::Student->value);
        RoleModel::findOrCreate(Role::Alumni->value);
    }

    public function test_alumni_with_approved_documents_can_apply_and_sees_every_hour_level(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::Alumni->value);
        $user->studentProfile()->create([
            'max_weekly_hours' => 20,
            'profile_completed_at' => now(),
            'documents_status' => 'approved',
            'documents_reviewed_at' => now(),
        ]);

        JobListing::factory()->published()->create([
            'title' => 'Twenty hour shop role',
            'employment_type' => EmploymentType::PartTime,
            'scheduled_hours_per_week' => 20,
        ]);
        JobListing::factory()->published()->create([
            'title' => 'Full time office role',
            'employment_type' => EmploymentType::FullTime,
            'scheduled_hours_per_week' => 40,
        ]);

        $this->assertTrue(StudentCanApply::check($user->fresh()));

        Livewire::actingAs($user)
            ->test(Jobs::class)
            ->assertSee('Twenty hour shop role')
            ->assertSee('Full time office role')
            ->assertDontSee(StudentCanApply::APPLY_BLOCKED_MESSAGE);
    }

    public function test_student_only_sees_jobs_within_the_hour_permission(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::Student->value);
        $user->studentProfile()->create([
            'max_weekly_hours' => 20,
            'profile_completed_at' => now(),
            'documents_status' => 'approved',
        ]);

        JobListing::factory()->published()->create([
            'title' => 'Twenty hour cafe role',
            'scheduled_hours_per_week' => 20,
        ]);
        JobListing::factory()->published()->create([
            'title' => 'Thirty hour kitchen role',
            'scheduled_hours_per_week' => 30,
        ]);

        Livewire::actingAs($user)
            ->test(Jobs::class)
            ->assertSee('Twenty hour cafe role')
            ->assertDontSee('Thirty hour kitchen role');
    }

    public function test_higher_hour_permission_includes_shorter_jobs(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::Student->value);
        $user->studentProfile()->create([
            'max_weekly_hours' => 38,
            'profile_completed_at' => now(),
            'documents_status' => 'approved',
        ]);

        JobListing::factory()->published()->create([
            'title' => 'Twenty hour library role',
            'scheduled_hours_per_week' => 20,
        ]);
        JobListing::factory()->published()->create([
            'title' => 'Thirty hour studio role',
            'scheduled_hours_per_week' => 30,
        ]);

        Livewire::actingAs($user)
            ->test(Jobs::class)
            ->assertSee('Twenty hour library role')
            ->assertSee('Thirty hour studio role');
    }

    public function test_teaching_period_legal_cap_hides_longer_jobs_even_when_the_profile_cap_is_higher(): void
    {
        $user = $this->complianceReadyStudent([
            'student_status' => StudentStatus::ThirdCountry,
            'max_weekly_hours' => 40,
        ]);

        JobListing::factory()->published()->create([
            'title' => 'Fits the twenty hour cap',
            'employment_type' => EmploymentType::PartTime,
            'scheduled_hours_per_week' => 20,
        ]);
        JobListing::factory()->published()->create([
            'title' => 'Over the teaching cap',
            'employment_type' => EmploymentType::PartTime,
            'scheduled_hours_per_week' => 30,
        ]);
        JobListing::factory()->published()->create([
            'title' => 'Full time blocked for this group',
            'employment_type' => EmploymentType::FullTime,
            'scheduled_hours_per_week' => 15,
        ]);

        Livewire::actingAs($user)
            ->test(Jobs::class)
            ->assertSee('Fits the twenty hour cap')
            ->assertDontSee('Over the teaching cap')
            ->assertDontSee('Full time blocked for this group');
    }
}
