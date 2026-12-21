<?php

namespace Tests\Feature\Jobs;

use App\Actions\Employer\RejectApplication;
use App\Actions\Employer\UnpublishJobListing;
use App\Actions\Student\AcceptOffer;
use App\Actions\Student\ApplyToJob;
use App\Enums\ApplicationStatus;
use App\Enums\Role;
use App\Models\Employer;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class JobPlacesTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_filled_role_disappears_from_the_student_catalogue(): void
    {
        $open = JobListing::factory()->published()->create([
            'title' => 'Still hiring',
            'positions_to_fill' => 2,
        ]);
        $filled = JobListing::factory()->published()->create([
            'title' => 'Kitchen helper filled',
            'positions_to_fill' => 1,
        ]);

        JobApplication::factory()->accepted()->create([
            'job_listing_id' => $filled->id,
        ]);

        $titles = JobListing::query()->openToStudents()->pluck('title');

        $this->assertTrue($titles->contains('Still hiring'));
        $this->assertFalse($titles->contains('Kitchen helper filled'));
        $this->assertFalse($filled->fresh()->isOpenToStudents());
        $this->assertTrue($open->fresh()->isOpenToStudents());
    }

    public function test_rejecting_a_hire_returns_the_role_to_the_student_list_until_it_is_paused(): void
    {
        RoleModel::findOrCreate(Role::Employer->value);

        $employer = Employer::factory()->approved()->create();
        $listing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'title' => 'Opens again',
            'positions_to_fill' => 1,
        ]);
        $hired = JobApplication::factory()->accepted()->create([
            'job_listing_id' => $listing->id,
        ]);

        $this->assertFalse(JobListing::query()->openToStudents()->whereKey($listing->id)->exists());

        app(RejectApplication::class)->handle($employer->user, $hired->fresh(), 'role_filled');

        $this->assertSame(ApplicationStatus::Rejected, $hired->fresh()->status);
        $this->assertTrue(JobListing::query()->openToStudents()->whereKey($listing->id)->exists());

        app(UnpublishJobListing::class)->handle($listing->fresh(), $employer->user, 'paused');

        $this->assertFalse(JobListing::query()->openToStudents()->whereKey($listing->id)->exists());
    }

    public function test_a_filled_role_stays_open_to_read_and_says_what_is_closed(): void
    {
        RoleModel::findOrCreate(Role::Student->value);

        $student = User::factory()->create();
        $student->assignRole(Role::Student->value);
        StudentProfile::factory()->documentsApproved()->for($student)->create();

        $listing = JobListing::factory()->published()->create([
            'title' => 'Kitchen helper filled',
            'positions_to_fill' => 1,
        ]);
        JobApplication::factory()->accepted()->create([
            'job_listing_id' => $listing->id,
        ]);
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        $this->actingAs($student)
            ->get(route('student.jobs.show', ['hash' => $hash]))
            ->assertOk()
            ->assertSee('Kitchen helper filled', false)
            ->assertSee('This role is full', false)
            ->assertSee('You cannot apply', false)
            ->assertDontSee('data-test="apply-job"', false);
    }

    public function test_a_student_cannot_accept_once_every_place_is_taken(): void
    {
        RoleModel::findOrCreate(Role::Student->value);

        $listing = JobListing::factory()->published()->create([
            'positions_to_fill' => 1,
            'is_student_eligible' => true,
        ]);
        JobApplication::factory()->accepted()->create([
            'job_listing_id' => $listing->id,
        ]);

        $student = User::factory()->create();
        $student->assignRole(Role::Student->value);
        $profile = StudentProfile::factory()->documentsApproved()->for($student)->create();
        $offer = JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $listing->id,
            'status' => ApplicationStatus::Offered,
            'offered_hours_per_week' => 10,
            'offer_starts_on' => now()->addWeek()->toDateString(),
        ]);

        $this->expectException(ValidationException::class);

        try {
            app(AcceptOffer::class)->handle($student, $offer);
        } finally {
            $this->assertSame(ApplicationStatus::Offered, $offer->fresh()->status);
        }
    }

    public function test_apply_is_refused_after_the_role_is_filled(): void
    {
        RoleModel::findOrCreate(Role::Student->value);
        RoleModel::findOrCreate(Role::Alumni->value);

        $listing = JobListing::factory()->published()->create([
            'positions_to_fill' => 1,
            'is_student_eligible' => true,
        ]);
        JobApplication::factory()->accepted()->create([
            'job_listing_id' => $listing->id,
        ]);

        $student = User::factory()->create();
        $student->assignRole(Role::Alumni->value);
        StudentProfile::factory()->documentsApproved()->for($student)->create();

        $this->expectException(ModelNotFoundException::class);
        app(ApplyToJob::class)->apply($student, $listing->fresh());
    }
}
