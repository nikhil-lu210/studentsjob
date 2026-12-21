<?php

namespace Tests\Concerns;

use App\Actions\Student\SaveStudentAvailability;
use App\Enums\Role;
use App\Models\AcademicPeriod;
use App\Models\AcademicTerm;
use App\Models\Institution;
use App\Models\JobListing;
use App\Models\Sector;
use App\Models\StudentProfile;
use App\Models\StudentTimetable;
use App\Models\User;
use App\Support\BusinessClock;
use Carbon\Carbon;
use Database\Seeders\ComplianceRuleSeeder;
use Database\Seeders\SectorSeeder;
use Spatie\Permission\Models\Role as RoleModel;

trait CreatesComplianceReadyStudent
{
    protected function seedComplianceRules(): void
    {
        RoleModel::findOrCreate(Role::Student->value);
        $this->seed(SectorSeeder::class);
        $this->seed(ComplianceRuleSeeder::class);
    }

    /**
     * @param  array<string, mixed>  $profileOverrides
     */
    protected function complianceReadyStudent(array $profileOverrides = []): User
    {
        $this->seedComplianceRules();

        Carbon::setTestNow(Carbon::parse('2026-12-09 12:00:00', BusinessClock::timezone()));

        $institution = Institution::factory()->create();
        $user = User::factory()->create();
        $user->assignRole(Role::Student->value);

        StudentProfile::factory()->documentsApproved()->for($user)->create(array_merge([
            'institution_id' => $institution->id,
            'is_first_semester' => false,
        ], $profileOverrides));

        $term = AcademicTerm::factory()->create([
            'institution_id' => $institution->id,
            'starts_on' => '2026-09-01',
            'ends_on' => '2027-08-31',
            'is_active' => true,
        ]);

        AcademicPeriod::query()->create([
            'academic_term_id' => $term->id,
            'label' => 'Teaching now',
            'kind' => 'teaching',
            'starts_on' => '2026-09-01',
            'ends_on' => '2027-05-31',
        ]);

        StudentTimetable::query()->create([
            'student_profile_id' => $user->studentProfile->id,
            'academic_term_id' => $term->id,
            'outside_hours_per_week' => 0,
        ]);

        $this->seedFullWeekAvailability($user->studentProfile);

        return $user->fresh(['studentProfile']);
    }

    protected function seedFullWeekAvailability(StudentProfile $profile): void
    {
        app(SaveStudentAvailability::class)->handle($profile, array_map(
            fn (string $day): array => ['day' => $day, 'starts_at' => '00:00', 'ends_at' => '23:59'],
            ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'],
        ));
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    protected function complianceReadyListing(array $overrides = []): JobListing
    {
        $sector = Sector::query()->orderBy('id')->first() ?? Sector::factory()->create();

        return JobListing::factory()->published()->create(array_merge([
            'sector_id' => $sector->id,
            'scheduled_hours_per_week' => 10,
            'work_days' => ['mon', 'wed'],
            'work_starts_at' => '18:00',
            'work_ends_at' => '22:00',
        ], $overrides));
    }
}
