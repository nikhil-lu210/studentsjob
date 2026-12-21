<?php

namespace Tests\Feature\Employer;

use App\Actions\Employer\PublishJobListing;
use App\Actions\Employer\SaveJobListing;
use App\Actions\Employer\UnpublishJobListing;
use App\Enums\EmploymentType;
use App\Enums\JobListingLifecycleStatus;
use App\Enums\PayPeriod;
use App\Enums\Role;
use App\Livewire\Employer\JobForm;
use App\Models\Employer;
use App\Models\Institution;
use App\Models\JobListing;
use App\Models\Sector;
use App\Models\User;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class EmployerJobListingTest extends TestCase
{
    use RefreshDatabase;

    public function test_approved_employer_can_create_preview_and_publish(): void
    {
        $employer = Employer::factory()->approved()->create();
        $sector = Sector::factory()->create();

        $this->actingAs($employer->user)
            ->get(route('employer.jobs.create'))
            ->assertOk();

        Livewire::actingAs($employer->user)
            ->test(JobForm::class)
            ->set('title', 'Harbour evening waiter')
            ->set('sector_id', $sector->id)
            ->set('employment_type', EmploymentType::PartTime->value)
            ->set('is_unpaid', false)
            ->set('pay_min', '9.50')
            ->set('pay_period', PayPeriod::Hourly->value)
            ->set('scheduled_hours_per_week', 10)
            ->set('work_days', ['fri', 'sat'])
            ->set('work_starts_at', '18:00')
            ->set('work_ends_at', '23:00')
            ->set('location', 'Paphos harbour')
            ->set('ends_on', now()->addMonth()->toDateString())
            ->set('description', 'Serve guests during busy evening service on the harbour.')
            ->call('publish')
            ->assertHasNoErrors()
            ->assertRedirect(route('employer.jobs'));

        $listing = JobListing::query()->where('employer_id', $employer->id)->first();
        $this->assertNotNull($listing);
        $this->assertSame(JobListingLifecycleStatus::Published, $listing->lifecycle_status);
        $this->assertTrue($listing->isOpenToStudents());
        $this->assertSame(['fri', 'sat'], $listing->work_days);
    }

    public function test_employer_cannot_edit_another_employers_listing(): void
    {
        $owner = Employer::factory()->approved()->create();
        $intruder = Employer::factory()->approved()->create();
        $listing = JobListing::factory()->create([
            'employer_id' => $owner->id,
            'company_name' => $owner->company_name,
        ]);
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        $this->actingAs($intruder->user)
            ->get(route('employer.jobs.edit', $hash))
            ->assertForbidden();
    }

    public function test_pending_employer_cannot_open_job_form(): void
    {
        $employer = Employer::factory()->pending()->create();

        $this->actingAs($employer->user)
            ->get(route('employer.jobs.create'))
            ->assertRedirect(route('employer.overview'));
    }

    public function test_career_office_cannot_unpublish_employer_owned_listing(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);
        $officer = User::factory()->create(['institution_id' => Institution::factory()->create()->id]);
        $officer->assignRole(Role::Institute->value);

        $employer = Employer::factory()->approved()->create();
        $listing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'company_name' => $employer->company_name,
            'posted_by_institution_id' => null,
        ]);

        $this->expectException(AuthorizationException::class);

        app(UnpublishJobListing::class)->handle($listing, $officer);
    }

    public function test_superadmin_can_unpublish_any_listing(): void
    {
        RoleModel::findOrCreate(Role::Superadmin->value);
        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);

        $employer = Employer::factory()->approved()->create();
        $listing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'company_name' => $employer->company_name,
        ]);

        app(UnpublishJobListing::class)->handle($listing, $admin);

        $this->assertSame(JobListingLifecycleStatus::Paused, $listing->refresh()->lifecycle_status);
        $this->assertFalse($listing->isOpenToStudents());
    }

    public function test_description_is_sanitised_on_save(): void
    {
        $employer = Employer::factory()->approved()->create();
        $sector = Sector::factory()->create();

        $listing = app(SaveJobListing::class)->handle($employer->user, [
            'title' => 'Safe role',
            'sector_id' => $sector->id,
            'employment_type' => EmploymentType::Internship->value,
            'is_unpaid' => true,
            'scheduled_hours_per_week' => 4,
            'work_days' => ['mon'],
            'work_starts_at' => '09:00',
            'work_ends_at' => '13:00',
            'location' => 'Campus cafe',
            'ends_on' => now()->addWeeks(2)->toDateString(),
            'description' => '<script>alert(1)</script><a href="javascript:alert(1)">x</a>Friendly front of house help for students. Include research data: notes for the team.',
        ]);

        $this->assertStringNotContainsString('<script>', $listing->description);
        $this->assertStringNotContainsString('javascript:', $listing->description);
        $this->assertStringContainsString('Friendly front of house', $listing->description);
        $this->assertStringContainsString('data:', $listing->description);
    }

    public function test_declared_weekly_hours_cannot_exceed_work_window(): void
    {
        $employer = Employer::factory()->approved()->create();
        $sector = Sector::factory()->create();

        try {
            app(SaveJobListing::class)->handle($employer->user, [
                'title' => 'Too many hours',
                'sector_id' => $sector->id,
                'employment_type' => EmploymentType::Internship->value,
                'is_unpaid' => true,
                'scheduled_hours_per_week' => 20,
                'work_days' => ['mon', 'tue'],
                'work_starts_at' => '09:00',
                'work_ends_at' => '13:00',
                'location' => 'Campus cafe',
                'ends_on' => now()->addWeeks(2)->toDateString(),
                'description' => 'Friendly front of house help for students on campus.',
            ]);
            $this->fail('Expected validation failure for weekly hours over the work window.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('scheduled_hours_per_week', $exception->errors());
        }
    }

    public function test_zero_pay_and_past_deadline_show_friendly_messages(): void
    {
        $employer = Employer::factory()->approved()->create();
        $sector = Sector::factory()->create();

        try {
            app(SaveJobListing::class)->handle($employer->user, [
                'title' => 'Harbour evening waiter',
                'sector_id' => $sector->id,
                'employment_type' => EmploymentType::PartTime->value,
                'is_unpaid' => false,
                'pay_min' => '0',
                'pay_period' => PayPeriod::Hourly->value,
                'scheduled_hours_per_week' => 12,
                'work_days' => ['fri'],
                'work_starts_at' => '18:00',
                'work_ends_at' => '23:00',
                'location' => 'Paphos harbour',
                'ends_on' => now()->addMonth()->toDateString(),
                'description' => 'Serve guests during busy evening service on the harbour.',
            ]);
            $this->fail('Expected validation failure for zero pay.');
        } catch (ValidationException $exception) {
            $this->assertSame(
                'Pay must be greater than zero for a paid role.',
                $exception->errors()['pay_min'][0] ?? null,
            );
        }

        try {
            app(SaveJobListing::class)->handle($employer->user, [
                'title' => 'Harbour evening waiter',
                'sector_id' => $sector->id,
                'employment_type' => EmploymentType::Internship->value,
                'is_unpaid' => true,
                'scheduled_hours_per_week' => 12,
                'work_days' => ['fri'],
                'work_starts_at' => '18:00',
                'work_ends_at' => '23:00',
                'location' => 'Paphos harbour',
                'ends_on' => now()->subDay()->toDateString(),
                'description' => 'Serve guests during busy evening service on the harbour.',
            ]);
            $this->fail('Expected validation failure for past deadline.');
        } catch (ValidationException $exception) {
            $this->assertSame(
                'The application deadline cannot be before today.',
                $exception->errors()['ends_on'][0] ?? null,
            );
        }
    }

    public function test_publish_and_unpublish_are_activity_logged_with_actor(): void
    {
        $employer = Employer::factory()->approved()->create();
        $listing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'company_name' => $employer->company_name,
        ]);

        app(UnpublishJobListing::class)->handle($listing, $employer->user);

        $this->assertDatabaseHas('activity_log', [
            'description' => 'job_listing.unpublished',
            'subject_id' => $listing->id,
            'causer_id' => $employer->user_id,
        ]);

        app(PublishJobListing::class)->handle($listing->refresh(), $employer->user);

        $this->assertDatabaseHas('activity_log', [
            'description' => 'job_listing.published',
            'subject_id' => $listing->id,
            'causer_id' => $employer->user_id,
        ]);
    }

    public function test_approved_verified_employer_can_open_job_create_without_collaboration_accept(): void
    {
        $employer = Employer::factory()->approved()->create();
        $this->assertNotNull($employer->user->email_verified_at);

        $this->actingAs($employer->user)
            ->get(route('employer.jobs.create'))
            ->assertOk();
    }

    public function test_unverified_employer_cannot_open_post_job_pages(): void
    {
        $employer = Employer::factory()->approved()->create();
        $employer->user->forceFill(['email_verified_at' => null])->save();

        $this->actingAs($employer->user)
            ->get(route('employer.jobs.create'))
            ->assertRedirect(route('verification.notice'));
    }
}
