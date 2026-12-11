<?php

namespace Tests\Feature\Institute;

use App\Enums\DocumentsStatus;
use App\Enums\Role;
use App\Livewire\Institute\Approvals\Internships;
use App\Livewire\Institute\Approvals\Students;
use App\Livewire\Institute\Reports;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class InstitutePortalTest extends TestCase
{
    use RefreshDatabase;

    protected function instituteOfficer(): User
    {
        RoleModel::findOrCreate(Role::Institute->value);
        $institution = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        return $officer;
    }

    public function test_key_institute_routes_return_ok_for_officer(): void
    {
        $officer = $this->instituteOfficer();

        $routes = [
            'institute.overview',
            'institute.approvals.students',
            'institute.approvals.employers',
            'institute.approvals.internships',
            'institute.approvals.reported',
            'institute.students',
            'institute.employers',
            'institute.vacancies',
            'institute.applications',
            'institute.reports',
            'institute.compliance',
        ];

        foreach ($routes as $route) {
            $this->actingAs($officer)->get(route($route))->assertOk();
        }
    }

    public function test_registry_url_redirects_to_students(): void
    {
        $officer = $this->instituteOfficer();

        $this->actingAs($officer)
            ->get('/institute/registry')
            ->assertRedirect(route('institute.students', [], false));
    }

    public function test_officer_cannot_approve_other_institution_pending_profile(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);

        $home = Institution::factory()->create(['is_active' => true]);
        $other = Institution::factory()->create(['is_active' => true]);

        $officer = User::factory()->create(['institution_id' => $home->id, 'email_verified_at' => now()]);
        $officer->assignRole(Role::Institute->value);

        $foreignProfile = StudentProfile::factory()->completed()->create([
            'institution_id' => $other->id,
            'documents_status' => DocumentsStatus::Pending,
        ]);

        Livewire::actingAs($officer)
            ->test(Students::class)
            ->call('approve', $foreignProfile->id)
            ->assertNotFound();
    }

    public function test_internship_list_scoped_to_institution_students(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);

        $home = Institution::factory()->create(['is_active' => true]);
        $other = Institution::factory()->create(['is_active' => true]);

        $officer = User::factory()->create(['institution_id' => $home->id, 'email_verified_at' => now()]);
        $officer->assignRole(Role::Institute->value);

        $mine = JobApplication::factory()->accepted(awaitingInternship: true)->create([
            'student_profile_id' => StudentProfile::factory()->documentsApproved()->create([
                'institution_id' => $home->id,
            ])->id,
        ]);

        $theirs = JobApplication::factory()->accepted(awaitingInternship: true)->create([
            'student_profile_id' => StudentProfile::factory()->documentsApproved()->create([
                'institution_id' => $other->id,
            ])->id,
        ]);

        Livewire::actingAs($officer)
            ->test(Internships::class)
            ->assertSee($mine->studentProfile->user->name)
            ->assertDontSee($theirs->studentProfile->user->name);
    }

    public function test_student_export_csv_excludes_passport_columns(): void
    {
        $headers = Reports::studentExportHeaders();

        $this->assertNotContains('passport_no', $headers);
        $this->assertNotContains('residence_no', $headers);
        $this->assertNotContains('passport_document_path', $headers);

        $officer = $this->instituteOfficer();

        Livewire::actingAs($officer)
            ->test(Reports::class)
            ->call('exportStudents')
            ->assertFileDownloaded('institute-students.csv');
    }
}