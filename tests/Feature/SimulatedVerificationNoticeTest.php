<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Employer;
use App\Models\Institution;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class SimulatedVerificationNoticeTest extends TestCase
{
    use RefreshDatabase;

    private const NOTICE = 'Institutional verification in this prototype is simulated. It is not a real university identity check or a work-permit check.';

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([Role::Student, Role::Employer, Role::Institute, Role::Superadmin] as $role) {
            RoleModel::findOrCreate($role->value);
        }
    }

    public function test_student_pages_that_show_verification_say_it_is_simulated(): void
    {
        $user = $this->completedStudent();

        $this->actingAs($user)
            ->get(route('student.overview'))
            ->assertOk()
            ->assertSee(self::NOTICE)
            ->assertDontSee('Visa Sponsorship')
            ->assertDontSee('Term-Time Hour Cap');

        $this->actingAs($user)
            ->get(route('student.credentials'))
            ->assertOk()
            ->assertSee(self::NOTICE)
            ->assertDontSee('OFFICIAL WORK-ELIGIBILITY ATTESTATION')
            ->assertDontSee('legal right to work')
            ->assertDontSee('0 / 20 HRS')
            ->assertDontSee('statutory limits')
            ->assertDontSee('Term-Time Hour Cap')
            ->assertSee('0 / 16 HRS')
            ->assertSee('Weekly hour limit');

        $this->actingAs($user)
            ->get(route('student.office'))
            ->assertOk()
            ->assertSee(self::NOTICE)
            ->assertDontSee('work-eligibility attestation have been verified');
    }

    public function test_student_onboarding_says_document_review_is_simulated(): void
    {
        $institution = Institution::factory()->create();
        $user = User::factory()->create(['institution_id' => $institution->id]);
        $user->assignRole(Role::Student->value);
        StudentProfile::factory()->incomplete()->create([
            'user_id' => $user->id,
            'institution_id' => $institution->id,
        ]);

        $this->actingAs($user)
            ->get(route('student.onboarding'))
            ->assertOk()
            ->assertSee(self::NOTICE);
    }

    public function test_employer_pages_that_show_verification_say_it_is_simulated(): void
    {
        $employer = Employer::factory()->approved()->create();

        $this->actingAs($employer->user)
            ->get(route('employer.overview'))
            ->assertOk()
            ->assertSee(self::NOTICE);

        $this->actingAs($employer->user)
            ->get(route('employer.candidates'))
            ->assertOk()
            ->assertSee(self::NOTICE);
    }

    public function test_public_login_and_registration_pages_say_verification_is_simulated(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(self::NOTICE)
            ->assertDontSee('statutory work eligibility')
            ->assertDontSee('verified upfront by the institute')
            ->assertDontSee('legal right to work are pre-verified')
            ->assertDontSee('Licensed Visa Sponsor')
            ->assertDontSee('LEGAL ELIGIBILITY')
            ->assertDontSee('licensed visa-sponsoring employers')
            ->assertDontSee('SPONSOR LICENSED')
            ->assertDontSee('Legal Eligibility')
            ->assertDontSee('Legal Work-Eligibility')
            ->assertDontSee('How Verification Works')
            ->assertDontSee('Campus-Verified Feed');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee(self::NOTICE)
            ->assertDontSee('Institute-Verified Career Network')
            ->assertDontSee('VERIFIED EMPLOYER');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee(self::NOTICE)
            ->assertDontSee('legal work eligibility')
            ->assertDontSee('Create your verified account')
            ->assertDontSee('Verify & Create Student Account');
    }

    public function test_staff_panel_says_verification_is_simulated(): void
    {
        $institution = Institution::factory()->create();
        $officer = User::factory()->create(['institution_id' => $institution->id]);
        $officer->assignRole(Role::Institute->value);

        $this->actingAs($officer)
            ->get('/staff')
            ->assertOk()
            ->assertSee(self::NOTICE);
    }

    public function test_career_office_and_super_admin_pages_say_verification_is_simulated(): void
    {
        $institution = Institution::factory()->create();
        $officer = User::factory()->create(['institution_id' => $institution->id]);
        $officer->assignRole(Role::Institute->value);

        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);

        $this->actingAs($officer)
            ->get(route('institute.approvals.students'))
            ->assertOk()
            ->assertSee(self::NOTICE);

        $this->actingAs($admin)
            ->get(route('admin.overview'))
            ->assertOk()
            ->assertSee(self::NOTICE);
    }

    protected function completedStudent(): User
    {
        $institution = Institution::factory()->create();
        $user = User::factory()->create(['institution_id' => $institution->id]);
        $user->assignRole(Role::Student->value);
        StudentProfile::factory()->documentsApproved()->create([
            'user_id' => $user->id,
            'institution_id' => $institution->id,
            'max_weekly_hours' => 16,
        ]);

        return $user;
    }
}
