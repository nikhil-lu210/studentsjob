<?php

namespace Tests\Feature\Student;

use App\Actions\Student\EvaluateListingCompliance;
use App\Actions\Student\SaveStudentAvailability;
use App\Actions\Student\SaveStudentTimetable;
use App\Enums\ComplianceDecisionContext;
use App\Enums\ComplianceOutcome;
use App\Enums\Role;
use App\Livewire\Student\Availability;
use App\Models\AcademicSession;
use App\Models\AcademicTerm;
use App\Models\DegreeType;
use App\Models\Employer;
use App\Models\Institution;
use App\Models\InstitutionClassRoutine;
use App\Models\InstitutionRoutineSlot;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\Program;
use App\Models\StudentAvailabilityPeriod;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Academic\SuggestAvailabilityFromRoutine;
use App\Support\BusinessClock;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\Concerns\CreatesComplianceReadyStudent;
use Tests\TestCase;

class AvailabilityTest extends TestCase
{
    use CreatesComplianceReadyStudent;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([Role::Student, Role::Alumni, Role::Institute, Role::Superadmin, Role::Employer] as $role) {
            RoleModel::findOrCreate($role->value);
        }

        Carbon::setTestNow(Carbon::parse('2026-12-21 12:00:00', BusinessClock::timezone()));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_student_can_add_change_and_remove_availability_periods(): void
    {
        $user = $this->studentUser();

        app(SaveStudentAvailability::class)->handle($user->studentProfile, [
            ['day' => 'mon', 'starts_at' => '14:00', 'ends_at' => '18:00'],
            ['day' => 'wed', 'starts_at' => '09:00', 'ends_at' => '12:00'],
        ]);

        $this->assertDatabaseHas('student_availability_periods', [
            'student_profile_id' => $user->studentProfile->id,
            'day' => 'mon',
            'starts_at' => '14:00',
            'ends_at' => '18:00',
        ]);

        app(SaveStudentAvailability::class)->handle($user->studentProfile, [
            ['day' => 'mon', 'starts_at' => '15:00', 'ends_at' => '19:00'],
        ]);

        $this->assertDatabaseMissing('student_availability_periods', [
            'student_profile_id' => $user->studentProfile->id,
            'day' => 'wed',
        ]);
        $this->assertDatabaseHas('student_availability_periods', [
            'student_profile_id' => $user->studentProfile->id,
            'day' => 'mon',
            'starts_at' => '15:00',
            'ends_at' => '19:00',
        ]);
        $this->assertSame(1, StudentAvailabilityPeriod::query()->where('student_profile_id', $user->studentProfile->id)->count());

        app(SaveStudentAvailability::class)->handle($user->studentProfile, []);

        $this->assertSame(0, StudentAvailabilityPeriod::query()->where('student_profile_id', $user->studentProfile->id)->count());
    }

    public function test_period_must_end_after_it_starts_on_the_same_day(): void
    {
        $user = $this->studentUser();

        try {
            app(SaveStudentAvailability::class)->handle($user->studentProfile, [
                ['day' => 'tue', 'starts_at' => '16:00', 'ends_at' => '16:00'],
            ]);
            $this->fail('Expected a period that does not end after it starts to be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('periods.0.ends_at', $exception->errors());
        }

        $this->assertSame(0, StudentAvailabilityPeriod::query()->count());
    }

    public function test_periods_on_the_same_day_must_not_overlap(): void
    {
        $user = $this->studentUser();

        try {
            app(SaveStudentAvailability::class)->handle($user->studentProfile, [
                ['day' => 'thu', 'starts_at' => '10:00', 'ends_at' => '13:00'],
                ['day' => 'thu', 'starts_at' => '12:00', 'ends_at' => '15:00'],
            ]);
            $this->fail('Expected overlapping periods on the same day to be rejected.');
        } catch (ValidationException $exception) {
            $this->assertNotEmpty($exception->errors());
            $this->assertStringContainsString('Thursday', collect($exception->errors())->flatten()->implode(' '));
        }

        $this->assertSame(0, StudentAvailabilityPeriod::query()->count());
    }

    public function test_adjacent_periods_on_the_same_day_are_allowed(): void
    {
        $user = $this->studentUser();

        app(SaveStudentAvailability::class)->handle($user->studentProfile, [
            ['day' => 'fri', 'starts_at' => '10:00', 'ends_at' => '12:00'],
            ['day' => 'fri', 'starts_at' => '12:00', 'ends_at' => '14:00'],
        ]);

        $this->assertSame(2, StudentAvailabilityPeriod::query()->where('student_profile_id', $user->studentProfile->id)->count());
    }

    public function test_suggested_free_periods_are_not_saved_until_the_student_confirms(): void
    {
        $user = $this->studentWithPublishedRoutine([
            ['day' => 'Tue', 'start_time' => '10:00', 'end_time' => '12:00'],
        ]);

        $suggestion = app(SuggestAvailabilityFromRoutine::class)->forProfile($user->studentProfile);

        $this->assertTrue($suggestion['available']);
        $tuesday = collect($suggestion['periods'])->where('day', 'tue')->values();
        $this->assertSame([
            ['day' => 'tue', 'starts_at' => '08:00', 'ends_at' => '10:00'],
            ['day' => 'tue', 'starts_at' => '12:00', 'ends_at' => '20:00'],
        ], $tuesday->all());
        $this->assertSame(0, StudentAvailabilityPeriod::query()->count());

        Livewire::actingAs($user)
            ->test(Availability::class)
            ->call('suggest')
            ->assertSee('08:00')
            ->assertSee('Confirm suggested periods');

        $this->assertSame(0, StudentAvailabilityPeriod::query()->count());

        Livewire::actingAs($user)
            ->test(Availability::class)
            ->call('suggest')
            ->call('confirmSuggestion')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('student_availability_periods', [
            'student_profile_id' => $user->studentProfile->id,
            'day' => 'tue',
            'starts_at' => '12:00',
            'ends_at' => '20:00',
        ]);
    }

    public function test_suggestion_is_unavailable_when_the_teaching_routine_is_not_published(): void
    {
        $user = $this->studentWithAcademicSetup();

        $suggestion = app(SuggestAvailabilityFromRoutine::class)->forProfile($user->studentProfile);

        $this->assertFalse($suggestion['available']);
        $this->assertSame([], $suggestion['periods']);
        $this->assertStringContainsString('published', strtolower($suggestion['reason']));
    }

    public function test_availability_page_uses_the_shared_form_controls(): void
    {
        $user = $this->studentUser();
        app(SaveStudentAvailability::class)->handle($user->studentProfile, [
            ['day' => 'mon', 'starts_at' => '09:00', 'ends_at' => '11:00'],
        ]);

        $this->actingAs($user)
            ->get(route('student.availability'))
            ->assertOk()
            ->assertSee('js-form-nice-select', false)
            ->assertSee('js-form-timepicker', false)
            ->assertDontSee('type="time"', false);
    }

    public function test_student_page_saves_periods_and_rejects_a_conflict(): void
    {
        $user = $this->studentUser();

        Livewire::actingAs($user)
            ->test(Availability::class)
            ->set('periods', [
                ['day' => 'mon', 'starts_at' => '09:00', 'ends_at' => '11:00'],
                ['day' => 'mon', 'starts_at' => '10:30', 'ends_at' => '12:00'],
            ])
            ->call('save')
            ->assertHasErrors();

        $this->assertSame(0, StudentAvailabilityPeriod::query()->count());

        Livewire::actingAs($user)
            ->test(Availability::class)
            ->set('periods', [
                ['day' => 'mon', 'starts_at' => '09:00', 'ends_at' => '11:00'],
            ])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('student_availability_periods', [
            'student_profile_id' => $user->studentProfile->id,
            'day' => 'mon',
            'starts_at' => '09:00',
            'ends_at' => '11:00',
        ]);
    }

    public function test_only_the_student_and_appropriate_staff_can_see_availability(): void
    {
        $institution = Institution::factory()->create(['is_active' => true]);
        $student = $this->studentUser($institution);
        app(SaveStudentAvailability::class)->handle($student->studentProfile, [
            ['day' => 'sat', 'starts_at' => '10:00', 'ends_at' => '14:00'],
        ]);

        $this->actingAs($student)
            ->get(route('student.availability'))
            ->assertOk()
            ->assertSee('10:00')
            ->assertSee('14:00');

        $otherStudent = $this->studentUser($institution);
        $this->actingAs($otherStudent)
            ->get(route('student.availability'))
            ->assertOk()
            ->assertDontSee('10:00');

        $employerUser = User::factory()->create(['email_verified_at' => now()]);
        $employerUser->assignRole(Role::Employer->value);
        Employer::factory()->approved()->create(['user_id' => $employerUser->id]);

        $this->actingAs($employerUser)
            ->get(route('student.availability'))
            ->assertForbidden();

        $officer = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $officer->assignRole(Role::Institute->value);

        $this->actingAs($officer)
            ->get(route('institute.students.show', $student->studentProfile))
            ->assertOk()
            ->assertSee('10:00')
            ->assertSee('14:00');

        $otherInstitution = Institution::factory()->create(['is_active' => true]);
        $outsider = User::factory()->create([
            'institution_id' => $otherInstitution->id,
            'email_verified_at' => now(),
        ]);
        $outsider->assignRole(Role::Institute->value);

        $this->actingAs($outsider)
            ->get(route('institute.students.show', $student->studentProfile))
            ->assertNotFound();

        $admin = User::factory()->create(['email_verified_at' => now()]);
        $admin->assignRole(Role::Superadmin->value);

        $this->actingAs($admin)
            ->get(route('admin.students.show', $student->studentProfile))
            ->assertOk()
            ->assertSee('10:00')
            ->assertSee('14:00');
    }

    public function test_employer_candidate_page_does_not_show_availability(): void
    {
        $institution = Institution::factory()->create(['is_active' => true]);
        $student = $this->studentUser($institution);
        app(SaveStudentAvailability::class)->handle($student->studentProfile, [
            ['day' => 'sun', 'starts_at' => '11:15', 'ends_at' => '13:45'],
        ]);

        $employerUser = User::factory()->create(['email_verified_at' => now()]);
        $employerUser->assignRole(Role::Employer->value);
        $employer = Employer::factory()->approved()->create(['user_id' => $employerUser->id]);
        $listing = JobListing::factory()->published()->create([
            'employer_id' => $employer->id,
            'company_name' => $employer->company_name,
        ]);
        JobApplication::factory()->create([
            'student_profile_id' => $student->studentProfile->id,
            'job_listing_id' => $listing->id,
        ]);

        $this->actingAs($employerUser)
            ->get(route('employer.candidates.show', $student->studentProfile))
            ->assertOk()
            ->assertDontSee('11:15')
            ->assertDontSee('Work availability');
    }

    public function test_availability_does_not_change_class_clash_eligibility(): void
    {
        [$user, $listing, $term] = $this->studentWithTuesdayClass();

        app(SaveStudentTimetable::class)->handle($user->studentProfile, [
            'academic_term_id' => $term->id,
            'outside_hours_per_week' => 0,
        ], [
            ['day' => 'tue', 'starts_at' => '10:00', 'ends_at' => '12:00', 'label' => 'Seminar'],
        ]);

        app(SaveStudentAvailability::class)->handle($user->studentProfile, [
            ['day' => 'tue', 'starts_at' => '09:00', 'ends_at' => '17:00'],
        ]);

        $result = app(EvaluateListingCompliance::class)->handle(
            $user->fresh(['studentProfile']),
            $listing,
            ComplianceDecisionContext::View,
            persist: false,
        );

        $this->assertSame(ComplianceOutcome::Block, $result->outcome);
        $this->assertStringContainsString('Tuesday class 10:00 to 12:00', $result->primaryReason());
    }

    protected function studentUser(?Institution $institution = null): User
    {
        $institution ??= Institution::factory()->create(['is_active' => true]);
        $user = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $user->assignRole(Role::Student->value);
        StudentProfile::factory()->documentsApproved()->for($user)->create([
            'institution_id' => $institution->id,
        ]);

        return $user->fresh(['studentProfile']);
    }

    /**
     * @param  list<array{day: string, start_time: string, end_time: string}>  $slots
     */
    protected function studentWithPublishedRoutine(array $slots): User
    {
        $user = $this->studentWithAcademicSetup();
        $profile = $user->studentProfile;

        $routine = InstitutionClassRoutine::query()->create([
            'institution_id' => $profile->institution_id,
            'academic_session_id' => $profile->academic_session_id,
            'session_year' => 2026,
            'window_starts_on' => '2026-10-01',
            'window_ends_on' => '2027-01-31',
            'uploaded_at' => now(),
            'original_filename' => 'routine.csv',
        ]);

        foreach ($slots as $slot) {
            InstitutionRoutineSlot::query()->create([
                'institution_class_routine_id' => $routine->id,
                'degree_type_id' => $profile->degree_type_id,
                'program_id' => $profile->program_id,
                'semester_number' => 1,
                'day' => $slot['day'],
                'start_time' => $slot['start_time'],
                'end_time' => $slot['end_time'],
                'subject' => 'Seminar',
            ]);
        }

        return $user->fresh(['studentProfile']);
    }

    protected function studentWithAcademicSetup(): User
    {
        $institution = Institution::factory()->create(['is_active' => true]);
        $session = AcademicSession::factory()->winter()->create([
            'institution_id' => $institution->id,
        ]);
        AcademicSession::factory()->spring()->create([
            'institution_id' => $institution->id,
        ]);
        $degree = DegreeType::factory()->create([
            'institution_id' => $institution->id,
        ]);
        $program = Program::factory()->create([
            'institution_id' => $institution->id,
            'degree_type_id' => $degree->id,
            'teaching_semester_count' => 3,
        ]);

        $user = User::factory()->create([
            'institution_id' => $institution->id,
            'email_verified_at' => now(),
        ]);
        $user->assignRole(Role::Student->value);
        StudentProfile::factory()->documentsApproved()->for($user)->create([
            'institution_id' => $institution->id,
            'degree_type_id' => $degree->id,
            'program_id' => $program->id,
            'academic_session_id' => $session->id,
            'start_year' => 2026,
        ]);

        return $user->fresh(['studentProfile']);
    }

    /**
     * @return array{0: User, 1: JobListing, 2: AcademicTerm}
     */
    protected function studentWithTuesdayClass(): array
    {
        $user = $this->complianceReadyStudent();
        $listing = $this->complianceReadyListing([
            'work_days' => ['tue'],
            'work_starts_at' => '09:00',
            'work_ends_at' => '13:00',
            'scheduled_hours_per_week' => 10,
        ]);
        $term = $user->studentProfile->timetables()->first()?->academicTerm
            ?? AcademicTerm::query()->where('institution_id', $user->studentProfile->institution_id)->first();

        return [$user, $listing, $term];
    }
}
