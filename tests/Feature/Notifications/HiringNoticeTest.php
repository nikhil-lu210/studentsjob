<?php

namespace Tests\Feature\Notifications;

use App\Actions\Applications\NotifyApplicationParties;
use App\Actions\Employer\ApproveEmployer;
use App\Enums\Role;
use App\Models\Employer;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Models\User;
use App\Notifications\CareerOfficeApplicationReceived;
use App\Notifications\PortalNotice;
use App\Services\Student\StudentDocumentReviewer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class HiringNoticeTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_application_emails_the_student_employer_and_career_office(): void
    {
        Notification::fake();
        RoleModel::findOrCreate(Role::Institute->value);
        RoleModel::findOrCreate(Role::Employer->value);
        RoleModel::findOrCreate(Role::Student->value);
        RoleModel::findOrCreate(Role::Superadmin->value);

        $institution = Institution::factory()->create();
        $officer = User::factory()->create(['institution_id' => $institution->id]);
        $officer->assignRole(Role::Institute->value);

        $student = User::factory()->create(['name' => 'Synthetic Student 001', 'institution_id' => $institution->id]);
        $student->assignRole(Role::Student->value);
        $profile = StudentProfile::factory()->documentsApproved()->for($student)->create([
            'institution_id' => $institution->id,
        ]);

        $employerUser = User::factory()->create();
        $employerUser->assignRole(Role::Employer->value);
        $employer = Employer::factory()->approved()->create([
            'user_id' => $employerUser->id,
            'company_name' => 'Cyprus Tech Labs',
        ]);
        $listing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'company_name' => 'Cyprus Tech Labs',
            'posted_by_institution_id' => null,
            'title' => 'Barista',
        ]);
        $application = JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $listing->id,
        ]);

        app(NotifyApplicationParties::class)->submitted($application);

        Notification::assertSentTo($student, PortalNotice::class, fn (PortalNotice $notice): bool => $notice->title === 'Application sent' && str_contains($notice->body, 'Barista'));
        Notification::assertSentTo($employerUser, PortalNotice::class, fn (PortalNotice $notice): bool => $notice->title === 'New application' && str_contains($notice->body, 'Synthetic Student 001'));
        Notification::assertSentTo($officer, CareerOfficeApplicationReceived::class);

        $application->forceFill([
            'status' => 'offered',
            'offered_hours_per_week' => 10,
            'offer_starts_on' => now()->addWeek()->toDateString(),
        ])->save();
        app(NotifyApplicationParties::class)->offered($application->fresh());
        Notification::assertSentTo($student, PortalNotice::class, fn (PortalNotice $notice): bool => $notice->title === 'You have an offer');

        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);
        app(ApproveEmployer::class)->handle($employer, $admin);
        Notification::assertSentTo($employerUser, PortalNotice::class, fn (PortalNotice $notice): bool => $notice->title === 'Company approved');

        app(StudentDocumentReviewer::class)->approve($officer, $profile);
        Notification::assertSentTo($student, PortalNotice::class, fn (PortalNotice $notice): bool => $notice->title === 'Documents approved');
    }
}
