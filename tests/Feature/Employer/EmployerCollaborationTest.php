<?php

namespace Tests\Feature\Employer;

use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Livewire\Institute\Approvals\Employers;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\StudentProfile;
use App\Models\User;
use App\Notifications\EmployerCollaborationNotice;
use App\Notifications\StudentPartnerAnnouncement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class EmployerCollaborationTest extends TestCase
{
    use RefreshDatabase;

    public function test_institute_can_accept_and_reject_own_collaboration_only(): void
    {
        RoleModel::findOrCreate(Role::Institute->value);

        $home = Institution::factory()->create(['is_active' => true]);
        $other = Institution::factory()->create(['is_active' => true]);
        $officer = User::factory()->create(['institution_id' => $home->id]);
        $officer->assignRole(Role::Institute->value);

        Notification::fake();
        RoleModel::findOrCreate(Role::Student->value);

        $student = User::factory()->create(['name' => 'Campus Student']);
        $student->assignRole(Role::Student->value);
        StudentProfile::factory()->create([
            'user_id' => $student->id,
            'institution_id' => $home->id,
        ]);
        $outsider = User::factory()->create();
        $outsider->assignRole(Role::Student->value);
        StudentProfile::factory()->create([
            'user_id' => $outsider->id,
            'institution_id' => $other->id,
        ]);

        $employer = Employer::factory()->approved()->create();
        $employerToReject = Employer::factory()->approved()->create();
        $mine = EmployerInstitution::factory()->create([
            'employer_id' => $employer->id,
            'institution_id' => $home->id,
            'status' => EmployerInstitutionStatus::Pending,
        ]);
        $ownPendingReject = EmployerInstitution::factory()->create([
            'employer_id' => $employerToReject->id,
            'institution_id' => $home->id,
            'status' => EmployerInstitutionStatus::Pending,
        ]);
        $theirs = EmployerInstitution::factory()->create([
            'employer_id' => $employer->id,
            'institution_id' => $other->id,
            'status' => EmployerInstitutionStatus::Pending,
        ]);

        Livewire::actingAs($officer)
            ->test(Employers::class)
            ->call('accept', $mine->id)
            ->assertHasNoErrors();

        $this->assertSame(EmployerInstitutionStatus::Accepted, $mine->refresh()->status);
        Notification::assertSentTo($employer->user, EmployerCollaborationNotice::class);
        Notification::assertSentTo($student, StudentPartnerAnnouncement::class);
        Notification::assertNotSentTo($outsider, StudentPartnerAnnouncement::class);
        $this->assertDatabaseHas('activity_log', [
            'description' => 'employer.collaboration.accepted',
            'subject_id' => $mine->id,
            'causer_id' => $officer->id,
        ]);

        Livewire::actingAs($officer)
            ->test(Employers::class)
            ->set('rejectionReason', 'Not aligned with our campus focus.')
            ->call('reject', $ownPendingReject->id)
            ->assertHasNoErrors();

        $this->assertSame(EmployerInstitutionStatus::Rejected, $ownPendingReject->refresh()->status);
        Notification::assertSentTo($employerToReject->user, EmployerCollaborationNotice::class);
        $this->assertDatabaseHas('activity_log', [
            'description' => 'employer.collaboration.rejected',
            'subject_id' => $ownPendingReject->id,
            'causer_id' => $officer->id,
        ]);

        Livewire::actingAs($officer)
            ->test(Employers::class)
            ->set('rejectionReason', 'Not a fit for our campus.')
            ->call('reject', $theirs->id)
            ->assertNotFound();

        $this->assertSame(EmployerInstitutionStatus::Pending, $theirs->refresh()->status);
    }
}
