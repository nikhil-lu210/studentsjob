<?php

namespace Tests\Feature\Institute;

use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Livewire\Institute\Applications;
use App\Livewire\Institute\AssignStudent;
use App\Livewire\Institute\CollaborateEmployer;
use App\Models\Employer;
use App\Models\Institution;
use App\Support\Jobs\JobIdEncoder;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Models\User;
use App\Notifications\AccountCredentials;
use App\Notifications\EmployerCollaborationNotice;
use App\Notifications\StudentPartnerAnnouncement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class InstituteNavTest extends TestCase
{
    use RefreshDatabase;

    public function test_career_office_sidebar_is_grouped(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);
        $institution = Institution::factory()->create();
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        $this->actingAs($officer)
            ->get(route('institute.overview'))
            ->assertOk()
            ->assertSee('All Students')
            ->assertSee('Approval Request')
            ->assertSee('Assign New')
            ->assertSee('Requests')
            ->assertSee('Collaborate New')
            ->assertSee('All Openings')
            ->assertSee('New Job')
            ->assertSee('All Applications')
            ->assertSee('Pending');
    }

    public function test_officer_can_assign_a_student_on_the_institution_domain(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);
        RoleModel::findOrCreate(Role::Student->value);
        $institution = Institution::factory()->create(['domain' => 'nup.ac.cy']);
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);
        Notification::fake();

        Livewire::actingAs($officer)
            ->test(AssignStudent::class)
            ->set('name', 'New Student')
            ->set('emailLocal', 'new.student')
            ->set('studentId', 'STU-100')
            ->set('password', '12345678')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect();

        $user = User::query()->where('email', 'new.student@nup.ac.cy')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole(Role::Student->value));
        $this->assertSame('STU-100', $user->studentProfile?->student_id);
        $this->assertSame($institution->id, $user->studentProfile?->institution_id);
        Notification::assertSentTo($user, AccountCredentials::class, function (AccountCredentials $notice) use ($user): bool {
            return str_contains($notice->toMail($user)->render(), '12345678');
        });
    }

    public function test_officer_can_start_a_collaboration_with_an_approved_employer(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);
        $institution = Institution::factory()->create();
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);
        Notification::fake();
        RoleModel::findOrCreate(Role::Student->value);
        $student = User::factory()->create();
        $student->assignRole(Role::Student->value);
        StudentProfile::factory()->create([
            'user_id' => $student->id,
            'institution_id' => $institution->id,
        ]);
        $employer = Employer::factory()->approved()->create(['company_name' => 'Sunset Wraps']);

        Livewire::actingAs($officer)
            ->test(CollaborateEmployer::class)
            ->assertSee('Sunset Wraps')
            ->call('collaborate', $employer->id)
            ->assertDontSee('Sunset Wraps');

        $this->assertDatabaseHas('employer_institution', [
            'employer_id' => $employer->id,
            'institution_id' => $institution->id,
            'status' => EmployerInstitutionStatus::Accepted->value,
        ]);
        Notification::assertSentTo($employer->user, EmployerCollaborationNotice::class);
        Notification::assertSentTo($student, StudentPartnerAnnouncement::class);
    }

    public function test_pending_applications_filter_hides_decided_rows(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);
        $institution = Institution::factory()->create();
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        $profile = StudentProfile::factory()->documentsApproved()->create([
            'institution_id' => $institution->id,
        ]);
        $open = JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => JobListing::factory()->published()->create(['title' => 'Open kitchen role'])->id,
        ]);
        JobApplication::factory()->accepted()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => JobListing::factory()->published()->create(['title' => 'Placed kitchen role'])->id,
        ]);

        Livewire::actingAs($officer)
            ->withQueryParams(['filter' => 'pending'])
            ->test(Applications::class)
            ->assertSee('Open kitchen role')
            ->assertDontSee('Placed kitchen role');
    }

    public function test_posted_by_us_filter_hides_partner_applications(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);
        $institution = Institution::factory()->create();
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        $profile = StudentProfile::factory()->documentsApproved()->create([
            'institution_id' => $institution->id,
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => JobListing::factory()->published()->create([
                'title' => 'Partner retail shift',
                'posted_by_institution_id' => null,
            ])->id,
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => JobListing::factory()->published()->create([
                'title' => 'Office reception cover',
                'posted_by_institution_id' => $institution->id,
            ])->id,
        ]);

        Livewire::actingAs($officer)
            ->withQueryParams(['source' => 'office'])
            ->test(Applications::class)
            ->assertSee('Office reception cover')
            ->assertDontSee('Partner retail shift');
    }

    public function test_application_row_links_the_student_job_and_employer(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);
        $institution = Institution::factory()->create();
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        $profile = StudentProfile::factory()->documentsApproved()->create([
            'institution_id' => $institution->id,
        ]);
        $employer = Employer::factory()->approved()->create(['company_name' => 'Harbour Mart']);
        $listing = JobListing::factory()->published()->create([
            'title' => 'Linked kitchen role',
            'employer_id' => $employer->id,
            'company_name' => 'Harbour Mart',
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $listing->id,
        ]);
        $stranger = Employer::factory()->approved()->create(['company_name' => 'Unrelated Co']);

        $hash = app(JobIdEncoder::class)->encode($listing->id);

        Livewire::actingAs($officer)
            ->test(Applications::class)
            ->assertSee(route('institute.students.show', $profile), false)
            ->assertSee(route('institute.vacancies.show', $hash), false)
            ->assertSee(route('institute.employers.show', $employer), false);

        $this->actingAs($officer)
            ->get(route('institute.employers.show', $employer))
            ->assertOk()
            ->assertSee('Harbour Mart')
            ->assertSee('Linked kitchen role');

        $this->actingAs($officer)
            ->get(route('institute.employers.show', $stranger))
            ->assertOk()
            ->assertSee('Unrelated Co');
    }

    public function test_review_drawer_shows_hours_semester_classes_and_cv(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);
        RoleModel::findOrCreate(Role::Student->value);

        $institution = Institution::factory()->create();
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        $student = User::factory()->create(['institution_id' => $institution->id]);
        $student->assignRole(Role::Student->value);
        $profile = StudentProfile::factory()->documentsApproved()->for($student)->create([
            'institution_id' => $institution->id,
            'cv_path' => 'student-documents/'.$student->id.'/cv.pdf',
            'max_weekly_hours' => 20,
        ]);
        $application = JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => JobListing::factory()->published()->create([
                'posted_by_institution_id' => $institution->id,
                'title' => 'Delivery coordinator',
                'scheduled_hours_per_week' => 10,
                'work_days' => ['Thu', 'Fri'],
                'work_starts_at' => '10:00',
                'work_ends_at' => '18:00',
            ])->id,
        ]);

        Livewire::actingAs($officer)
            ->test(Applications::class)
            ->call('openApplication', $application->id)
            ->assertSee('This semester')
            ->assertSee('Work permission')
            ->assertSee('Allowed 20 h / week')
            ->assertSee('This role: 10 h')
            ->assertSee('Thu, Fri')
            ->assertSee('10:00–18:00')
            ->assertSee('Classes')
            ->assertSee('CV');
    }
}
