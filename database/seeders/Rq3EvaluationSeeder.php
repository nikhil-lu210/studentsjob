<?php

namespace Database\Seeders;

use App\Actions\Student\SaveStudentAvailability;
use App\Enums\AcademicPeriodKind;
use App\Enums\ApplicationStatus;
use App\Enums\DocumentsStatus;
use App\Enums\EmployerApprovalStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\EmploymentType;
use App\Enums\JobListingLifecycleStatus;
use App\Enums\PayPeriod;
use App\Enums\Role;
use App\Enums\StudentStatus;
use App\Models\AcademicPeriod;
use App\Models\AcademicTerm;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\Sector;
use App\Models\Skill;
use App\Models\StudentProfile;
use App\Models\StudentTimetable;
use App\Models\User;
use Illuminate\Database\Seeder;

class Rq3EvaluationSeeder extends Seeder
{
    public const PASSWORD = '12345678';

    public const DOMAIN = 'rq3.studentsjob.test';

    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Refusing to seed the RQ3 evaluation set in production.');

            return;
        }

        $this->call(RoleSeeder::class);
        $this->call(SectorSeeder::class);
        $this->call(SkillSeeder::class);
        $this->call(ComplianceRuleSeeder::class);

        $institution = $this->institution();
        $term = $this->calendar($institution);
        $employers = $this->employers($institution);
        $students = $this->students($institution, $term);
        $jobs = $this->jobs($employers);
        $this->applications($students, $jobs);
    }

    protected function institution(): Institution
    {
        $institution = Institution::query()->updateOrCreate(
            ['slug' => 'rq3-evaluation'],
            [
                'name' => 'RQ3 Evaluation Campus',
                'domain' => self::DOMAIN,
                'is_active' => true,
                'support_email' => 'career@'.self::DOMAIN,
                'support_label' => 'the careers office',
            ],
        );

        $officer = User::query()->updateOrCreate(
            ['email' => 'career@'.self::DOMAIN],
            [
                'name' => 'RQ3 Career Office',
                'password' => self::PASSWORD,
                'email_verified_at' => now(),
                'institution_id' => $institution->id,
            ],
        );
        $officer->syncRoles([Role::Institute->value]);

        return $institution;
    }

    protected function calendar(Institution $institution): AcademicTerm
    {
        $term = AcademicTerm::query()->updateOrCreate(
            [
                'institution_id' => $institution->id,
                'name' => 'RQ3 academic year 2026/27',
            ],
            [
                'starts_on' => '2026-09-01',
                'ends_on' => '2027-08-31',
                'is_active' => true,
            ],
        );

        AcademicPeriod::query()->updateOrCreate(
            [
                'academic_term_id' => $term->id,
                'label' => 'RQ3 teaching',
            ],
            [
                'kind' => AcademicPeriodKind::Teaching,
                'starts_on' => '2026-09-01',
                'ends_on' => '2027-05-31',
            ],
        );

        return $term;
    }

    /**
     * @return list<Employer>
     */
    protected function employers(Institution $institution): array
    {
        $employers = [];

        for ($i = 1; $i <= 10; $i++) {
            $label = sprintf('%02d', $i);
            $user = User::query()->updateOrCreate(
                ['email' => 'rq3.employer'.$label.'@'.self::DOMAIN],
                [
                    'name' => 'RQ3 Employer '.$label.' contact',
                    'password' => self::PASSWORD,
                    'email_verified_at' => now(),
                    'institution_id' => null,
                ],
            );
            $user->syncRoles([Role::Employer->value]);

            $employer = Employer::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'company_name' => 'RQ3 Employer '.$label,
                    'registration_id' => 'CY-RQ3-'.$label,
                    'phone' => null,
                    'approval_status' => EmployerApprovalStatus::Approved,
                    'rejection_reason' => null,
                    'reviewed_at' => now()->subDays(2),
                    'reviewed_by' => null,
                ],
            );

            EmployerInstitution::query()->updateOrCreate(
                [
                    'employer_id' => $employer->id,
                    'institution_id' => $institution->id,
                ],
                [
                    'status' => EmployerInstitutionStatus::Accepted,
                    'rejection_reason' => null,
                    'responded_at' => now()->subDay(),
                    'responded_by' => null,
                ],
            );

            $employers[] = $employer;
        }

        return $employers;
    }

    /**
     * @return array<string, User>
     */
    protected function students(Institution $institution, AcademicTerm $term): array
    {
        $students = [];

        foreach ($this->studentSpecs() as $index => $spec) {
            $user = User::query()->updateOrCreate(
                ['email' => $spec['email']],
                [
                    'name' => $spec['name'],
                    'password' => self::PASSWORD,
                    'email_verified_at' => now(),
                    'institution_id' => $institution->id,
                ],
            );
            $user->syncRoles([Role::Student->value]);

            $profile = StudentProfile::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'institution_id' => $institution->id,
                    'student_status' => StudentStatus::Eu,
                    'is_first_semester' => false,
                    'student_id' => sprintf('RQ3%02d', $index + 1),
                    'house_address' => 'Synthetic address '.$spec['name'],
                    'phone' => '0000000000',
                    'preferred_contact_method' => 'email',
                    'max_weekly_hours' => $spec['hours'],
                    'profile_completed_at' => now(),
                    'documents_status' => DocumentsStatus::Approved,
                    'documents_reviewed_at' => now(),
                ],
            );

            StudentTimetable::query()->updateOrCreate(
                [
                    'student_profile_id' => $profile->id,
                    'academic_term_id' => $term->id,
                ],
                ['outside_hours_per_week' => 0],
            );

            $profile->skills()->delete();
            foreach ($spec['skills'] as $skillName) {
                $skill = Skill::query()->where('name', $skillName)->firstOrFail();
                $profile->skills()->create([
                    'skill_id' => $skill->id,
                    'name' => $skill->name,
                    'type' => 'skill',
                ]);
            }

            $sectorIds = Sector::query()->whereIn('slug', $spec['sectors'])->pluck('id')->all();
            $profile->preferredSectors()->sync($sectorIds);
            $profile->preferredEmploymentTypes()->delete();
            foreach ($spec['types'] as $type) {
                $profile->preferredEmploymentTypes()->create(['employment_type' => $type]);
            }

            app(SaveStudentAvailability::class)->handle($profile, $spec['availability']);

            $students[$spec['email']] = $user->fresh(['studentProfile']);
        }

        return $students;
    }

    /**
     * @param  list<Employer>  $employers
     * @return array<string, JobListing>
     */
    protected function jobs(array $employers): array
    {
        $jobs = [];

        foreach ($this->jobSpecs() as $index => $spec) {
            $employer = $employers[$index % count($employers)];
            $sector = Sector::query()->where('slug', $spec['sector'])->firstOrFail();

            $listing = JobListing::query()->updateOrCreate(
                ['scenario_key' => $spec['key']],
                [
                    'employer_id' => $employer->id,
                    'created_by' => $employer->user_id,
                    'lifecycle_status' => JobListingLifecycleStatus::Published,
                    'sector_id' => $sector->id,
                    'title' => $spec['title'],
                    'company_name' => $employer->company_name,
                    'location' => 'Paphos',
                    'employment_type' => EmploymentType::PartTime,
                    'sponsorship_offered' => false,
                    'is_unpaid' => false,
                    'is_student_eligible' => true,
                    'is_recommended' => false,
                    'is_published' => true,
                    'published_at' => $spec['published_at'],
                    'summary' => 'Synthetic RQ3 vacancy.',
                    'description' => 'Synthetic RQ3 vacancy used only for schedule and ranking evaluation.',
                    'responsibilities' => ['Complete the synthetic shift.'],
                    'requirements' => ['Meet the listed hard constraints.'],
                    'pay_min' => 8,
                    'pay_max' => 10,
                    'currency' => 'EUR',
                    'pay_period' => PayPeriod::Hourly,
                    'scheduled_hours_per_week' => $spec['hours'],
                    'positions_to_fill' => 3,
                    'work_days' => [$spec['day']],
                    'work_starts_at' => $spec['start'],
                    'work_ends_at' => $spec['end'],
                    'starts_on' => '2026-12-01',
                    'ends_on' => '2027-03-31',
                ],
            );

            $listing->skills()->delete();
            foreach ($spec['skills'] as $skill) {
                $listing->skills()->create([
                    'skill_id' => Skill::query()->where('name', $skill['name'])->value('id'),
                    'importance' => $skill['importance'],
                ]);
            }

            $jobs[$spec['key']] = $listing->fresh(['skills']);
        }

        return $jobs;
    }

    /**
     * @param  array<string, User>  $students
     * @param  array<string, JobListing>  $jobs
     */
    protected function applications(array $students, array $jobs): void
    {
        $listing = $jobs['rq3-employer-rank'];

        foreach ([
            'rq3.student18@'.self::DOMAIN,
            'rq3.student19@'.self::DOMAIN,
            'rq3.student20@'.self::DOMAIN,
        ] as $email) {
            JobApplication::query()->updateOrCreate(
                [
                    'student_profile_id' => $students[$email]->studentProfile->id,
                    'job_listing_id' => $listing->id,
                ],
                [
                    'status' => ApplicationStatus::Submitted,
                    'note' => 'Synthetic RQ3 application.',
                ],
            );
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    protected function studentSpecs(): array
    {
        $specs = [
            $this->student(1, 20, ['Microsoft Excel', 'Barista skills'], ['hospitality'], ['part_time'], [['mon', '16:00', '22:00']]),
            $this->student(2, 20, [], [], [], [['tue', '18:00', '21:00']]),
            $this->student(3, 20, [], [], [], [['fri', '08:00', '10:00']]),
            $this->student(4, 10, [], [], [], [['thu', '16:00', '22:00']]),
            $this->student(5, 20, ['Microsoft Excel'], ['retail'], ['part_time'], [['fri', '16:00', '22:00']]),
            $this->student(6, 20, [], [], [], []),
            $this->student(7, 20, [], [], [], [['sat', '16:00', '22:00']]),
            $this->student(8, 20, [], [], [], [['sun', '18:00', '22:00']]),
            $this->student(9, 20, [], [], [], [['mon', '10:00', '12:00'], ['mon', '12:00', '14:00']]),
            $this->student(10, 20, [], [], [], [['wed', '10:00', '14:00']]),
        ];

        for ($i = 11; $i <= 17; $i++) {
            $specs[] = $this->student($i, 20, [], [], [], [['sun', '08:00', '12:00']]);
        }

        $specs[] = $this->student(18, 20, ['Microsoft Excel'], ['hospitality'], ['part_time'], [['wed', '16:00', '20:00']]);
        $specs[] = $this->student(19, 20, [], [], [], [['wed', '16:00', '20:00']]);
        $specs[] = $this->student(20, 20, ['Microsoft Excel'], ['hospitality'], ['part_time'], []);

        return $specs;
    }

    /**
     * @param  list<string>  $skills
     * @param  list<string>  $sectors
     * @param  list<string>  $types
     * @param  list<array{0: string, 1: string, 2: string}>  $availability
     * @return array<string, mixed>
     */
    protected function student(int $number, int $hours, array $skills, array $sectors, array $types, array $availability): array
    {
        $label = sprintf('%02d', $number);

        return [
            'email' => 'rq3.student'.$label.'@'.self::DOMAIN,
            'name' => 'RQ3 Student '.$label,
            'hours' => $hours,
            'skills' => $skills,
            'sectors' => $sectors,
            'types' => $types,
            'availability' => array_map(
                fn (array $period): array => ['day' => $period[0], 'starts_at' => $period[1], 'ends_at' => $period[2]],
                $availability,
            ),
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    protected function jobSpecs(): array
    {
        $jobs = [
            $this->job('rq3-within-high', 'RQ3 within availability high', 'hospitality', 'mon', '18:00', '22:00', 8, '2026-12-08 09:00:00', [['name' => 'Microsoft Excel', 'importance' => 'preferred']]),
            $this->job('rq3-within-low', 'RQ3 within availability low', 'retail', 'mon', '18:00', '21:00', 8, '2026-12-07 09:00:00', [['name' => 'Cash handling', 'importance' => 'preferred']]),
            $this->job('rq3-extends-beyond', 'RQ3 shift beyond availability', 'hospitality', 'tue', '18:00', '22:00', 8, '2026-12-06 09:00:00'),
            $this->job('rq3-unavailable-day', 'RQ3 unavailable day', 'hospitality', 'wed', '18:00', '22:00', 8, '2026-12-06 09:00:00'),
            $this->job('rq3-hour-limit', 'RQ3 weekly hour limit', 'hospitality', 'thu', '18:00', '22:00', 12, '2026-12-06 09:00:00'),
            $this->job('rq3-score-skills', 'RQ3 higher skill score', 'hospitality', 'fri', '18:00', '22:00', 8, '2026-12-08 09:00:00', [['name' => 'Microsoft Excel', 'importance' => 'preferred']]),
            $this->job('rq3-score-preferences', 'RQ3 preference only score', 'retail', 'fri', '18:00', '22:00', 8, '2026-12-07 09:00:00', [['name' => 'Cash handling', 'importance' => 'preferred']]),
            $this->job('rq3-empty-skills', 'RQ3 empty skills', 'hospitality', 'sat', '18:00', '22:00', 8, '2026-12-06 09:00:00'),
            $this->job('rq3-tie-newer', 'RQ3 tied score newer', 'hospitality', 'sun', '18:00', '22:00', 8, '2026-12-08 09:00:00'),
            $this->job('rq3-tie-older', 'RQ3 tied score older', 'hospitality', 'sun', '18:00', '22:00', 8, '2026-12-01 09:00:00'),
            $this->job('rq3-touching-shift', 'RQ3 touching availability', 'hospitality', 'mon', '10:00', '14:00', 8, '2026-12-06 09:00:00'),
            $this->job('rq3-required-skill', 'RQ3 missing required skill', 'hospitality', 'wed', '10:00', '14:00', 8, '2026-12-06 09:00:00', [['name' => 'Food hygiene', 'importance' => 'required']]),
            $this->job('rq3-employer-rank', 'RQ3 employer ranking', 'hospitality', 'wed', '16:00', '20:00', 8, '2026-12-06 09:00:00', [['name' => 'Microsoft Excel', 'importance' => 'preferred']]),
        ];

        for ($i = 1; $i <= 17; $i++) {
            $jobs[] = $this->job(
                sprintf('rq3-filler-%02d', $i),
                'RQ3 ordinary filler '.sprintf('%02d', $i),
                'retail',
                'sun',
                '09:00',
                '11:00',
                8,
                '2026-12-05 09:00:00',
            );
        }

        return $jobs;
    }

    /**
     * @param  list<array{name: string, importance: string}>  $skills
     * @return array<string, mixed>
     */
    protected function job(string $key, string $title, string $sector, string $day, string $start, string $end, int $hours, string $publishedAt, array $skills = []): array
    {
        return [
            'key' => $key,
            'title' => $title,
            'sector' => $sector,
            'day' => $day,
            'start' => $start,
            'end' => $end,
            'hours' => $hours,
            'published_at' => $publishedAt,
            'skills' => $skills,
        ];
    }
}
