<?php

namespace Tests\Feature\Jobs;

use App\Actions\Student\AcceptOffer;
use App\Actions\Student\ApplyToJob;
use App\Enums\ApplicationStatus;
use App\Enums\Role;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Models\User;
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

        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
        app(ApplyToJob::class)->apply($student, $listing->fresh());
    }
}
