<?php

namespace Tests\Feature\Portal;

use App\Actions\Employer\PublishJobListing;
use App\Actions\Employer\UnpublishJobListing;
use App\Actions\Student\ReportJobListing;
use App\Enums\ApplicationStatus;
use App\Enums\DocumentsStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Livewire\Institute\Settings\Staff;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\Student\StudentDocumentReviewer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class AuditFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_publishing_and_pausing_a_job_notifies_the_people_involved(): void
    {
        RoleModel::findOrCreate(Role::Student->value);
        RoleModel::findOrCreate(Role::Institute->value);

        $institution = Institution::factory()->create(['is_active' => true]);
        $employer = Employer::factory()->approved()->create(['company_name' => 'Harbour View Cafe']);
        EmployerInstitution::factory()->create([
            'employer_id' => $employer->id,
            'institution_id' => $institution->id,
            'status' => EmployerInstitutionStatus::Accepted,
        ]);

        $student = User::factory()->create(['institution_id' => $institution->id]);
        $student->assignRole(Role::Student->value);
        $profile = StudentProfile::factory()->documentsApproved()->for($student)->create([
            'institution_id' => $institution->id,
        ]);

        $listing = JobListing::factory()->create([
            'employer_id' => $employer->id,
            'company_name' => 'Harbour View Cafe',
            'title' => 'Weekend cafe shift',
            'is_student_eligible' => true,
            'posted_by_institution_id' => null,
        ]);

        app(PublishJobListing::class)->handle($listing, $employer->user);

        $this->assertTrue(
            $student->fresh()->notifications->contains(fn ($notice) => ($notice->data['title'] ?? '') === 'New vacancy'),
        );

        $officer = User::factory()->create(['institution_id' => $institution->id]);
        $officer->assignRole(Role::Institute->value);

        app(ReportJobListing::class)->handle($listing->fresh(), $student, 'The hours do not match the advert.');

        $this->assertTrue(
            $officer->fresh()->notifications->contains(fn ($notice) => ($notice->data['title'] ?? '') === 'Vacancy reported'),
        );

        JobApplication::factory()->create([
            'student_profile_id' => $profile->id,
            'job_listing_id' => $listing->id,
            'status' => ApplicationStatus::Submitted,
        ]);

        app(UnpublishJobListing::class)->handle($listing->fresh(), $employer->user, 'paused');

        $this->assertTrue(
            $student->fresh()->notifications->contains(fn ($notice) => ($notice->data['title'] ?? '') === 'Vacancy paused'),
        );
    }

    public function test_editing_document_status_notifies_the_student(): void
    {
        $student = User::factory()->create();
        $profile = StudentProfile::factory()->for($student)->create([
            'documents_status' => DocumentsStatus::Pending,
        ]);

        app(StudentDocumentReviewer::class)->notifyIfChanged(
            $profile,
            DocumentsStatus::Pending->value,
            DocumentsStatus::Approved->value,
        );

        $this->assertTrue(
            $student->fresh()->notifications->contains(fn ($notice) => ($notice->data['title'] ?? '') === 'Documents approved'),
        );
    }

    public function test_new_career_office_staff_can_sign_in_with_the_typed_password(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);
        $institution = Institution::factory()->create(['is_active' => true, 'name' => 'Casa College']);
        $officer = User::factory()->create(['institution_id' => $institution->id]);
        $officer->assignRole(Role::Institute->value);

        Livewire::actingAs($officer)
            ->test(Staff::class)
            ->set('inviteName', 'New Officer')
            ->set('inviteEmail', 'new.officer@casa.test')
            ->set('invitePassword', 'correct-horse')
            ->call('addStaff');

        $created = User::query()->where('email', 'new.officer@casa.test')->first();
        $this->assertNotNull($created);
        $this->assertTrue(Hash::check('correct-horse', $created->password));
        $this->assertTrue(
            $created->notifications->contains(fn ($notice) => str_contains($notice->data['title'] ?? '', 'account is ready')),
        );
    }

    public function test_employer_sidebar_uses_the_company_name(): void
    {
        $employer = Employer::factory()->approved()->create([
            'company_name' => 'Harbour View Cafe',
        ]);

        $this->actingAs($employer->user)
            ->get(route('employer.overview'))
            ->assertOk()
            ->assertSee('Harbour View Cafe')
            ->assertDontSee('KYB');
    }
}
