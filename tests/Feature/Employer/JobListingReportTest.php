<?php

namespace Tests\Feature\Employer;

use App\Enums\Role;
use App\Livewire\Student\JobShow;
use App\Models\JobListing;
use App\Models\JobListingReport;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class JobListingReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_report_an_open_listing(): void
    {
        RoleModel::findOrCreate(Role::Student->value);

        $student = User::factory()->create();
        $student->assignRole(Role::Student->value);
        StudentProfile::factory()->documentsApproved()->for($student)->create();

        $listing = JobListing::factory()->published()->create();
        $hash = app(JobIdEncoder::class)->encode($listing->id);

        Livewire::actingAs($student)
            ->test(JobShow::class, ['hash' => $hash])
            ->set('reportReason', 'This listing looks fake or misleading for students.')
            ->call('submitReport')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('job_listing_reports', [
            'job_listing_id' => $listing->id,
            'user_id' => $student->id,
        ]);
        $this->assertSame(1, JobListingReport::query()->count());

        Livewire::actingAs($student)
            ->test(JobShow::class, ['hash' => $hash])
            ->set('reportReason', 'Trying to report the same listing a second time.')
            ->call('submitReport')
            ->assertHasErrors(['reason']);

        $this->assertSame(1, JobListingReport::query()->count());
    }
}
