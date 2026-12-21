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
use App\Support\Evaluation\LoadAccountExporter;
use Illuminate\Database\Seeder;

class LoadEvaluationSeeder extends Seeder
{
    public const PASSWORD = '12345678';

    public const DOMAIN = 'load.studentsjob.test';

    public const STUDENT_COUNT = 200;

    public const EMPLOYER_COUNT = 20;

    public const JOB_COUNT = 100;

    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Refusing to seed the load evaluation set in production.');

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

        app(LoadAccountExporter::class)->export();
    }

    protected function institution(): Institution
    {
        $institution = Institution::query()->updateOrCreate(
            ['slug' => 'load-evaluation'],
            [
                'name' => 'Load Evaluation Campus',
                'domain' => self::DOMAIN,
                'is_active' => true,
                'support_email' => 'career@'.self::DOMAIN,
                'support_label' => 'the careers office',
            ],
        );

        $officer = User::query()->updateOrCreate(
            ['email' => 'career@'.self::DOMAIN],
            [
                'name' => 'Load Career Office',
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
                'name' => 'Load academic year 2026/27',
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
                'label' => 'Load teaching',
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

        for ($i = 1; $i <= self::EMPLOYER_COUNT; $i++) {
            $label = sprintf('%02d', $i);
            $user = User::query()->updateOrCreate(
                ['email' => 'load.employer'.$label.'@'.self::DOMAIN],
                [
                    'name' => 'Load Employer '.$label.' contact',
                    'password' => self::PASSWORD,
                    'email_verified_at' => now(),
                    'institution_id' => null,
                ],
            );
            $user->syncRoles([Role::Employer->value]);

            $employer = Employer::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'company_name' => 'Load Employer '.$label,
                    'registration_id' => 'CY-LOAD-'.$label,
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
     * @return list<User>
     */
    protected function students(Institution $institution, AcademicTerm $term): array
    {
        $skillNames = Skill::query()->orderBy('id')->pluck('name')->all();
        $sectorSlugs = Sector::query()->orderBy('sort_order')->pluck('slug')->all();
        $days = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];
        $students = [];

        for ($i = 1; $i <= self::STUDENT_COUNT; $i++) {
            $label = sprintf('%03d', $i);
            $user = User::query()->updateOrCreate(
                ['email' => 'load.student'.$label.'@'.self::DOMAIN],
                [
                    'name' => 'Load Student '.$label,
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
                    'student_id' => 'LOAD'.$label,
                    'house_address' => 'Synthetic load address '.$label,
                    'phone' => '0000000000',
                    'preferred_contact_method' => 'email',
                    'max_weekly_hours' => 16 + ($i % 5) * 4,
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
                ['outside_hours_per_week' => $i % 4],
            );

            $profile->skills()->delete();
            if ($i % 11 !== 0) {
                foreach (array_slice($skillNames, $i % max(count($skillNames), 1), 1 + ($i % 3)) as $skillName) {
                    $skill = Skill::query()->where('name', $skillName)->first();
                    if ($skill === null) {
                        continue;
                    }
                    $profile->skills()->create([
                        'skill_id' => $skill->id,
                        'name' => $skill->name,
                        'type' => 'skill',
                    ]);
                }
            }

            $sectorIds = Sector::query()
                ->whereIn('slug', array_slice($sectorSlugs, $i % max(count($sectorSlugs), 1), 1 + ($i % 2)))
                ->pluck('id')
                ->all();
            $profile->preferredSectors()->sync($i % 7 === 0 ? [] : $sectorIds);
            $profile->preferredEmploymentTypes()->delete();
            if ($i % 5 !== 0) {
                $profile->preferredEmploymentTypes()->create([
                    'employment_type' => $i % 2 === 0 ? EmploymentType::PartTime->value : EmploymentType::Internship->value,
                ]);
            }

            $availability = [];
            if ($i % 17 !== 0) {
                foreach (array_slice($days, 0, 5 + ($i % 3)) as $day) {
                    $availability[] = [
                        'day' => $day,
                        'starts_at' => $i % 9 === 0 ? '12:00' : '08:00',
                        'ends_at' => '22:00',
                    ];
                }
            }

            app(SaveStudentAvailability::class)->handle($profile, $availability);

            $students[] = $user->fresh(['studentProfile']);
        }

        return $students;
    }

    /**
     * @param  list<Employer>  $employers
     * @return list<JobListing>
     */
    protected function jobs(array $employers): array
    {
        $sectorSlugs = Sector::query()->orderBy('sort_order')->pluck('slug')->all();
        $skillNames = Skill::query()->orderBy('id')->pluck('name')->all();
        $days = ['mon', 'tue', 'wed', 'thu', 'fri'];
        $jobs = [];

        for ($i = 1; $i <= self::JOB_COUNT; $i++) {
            $label = sprintf('%03d', $i);
            $employer = $employers[($i - 1) % count($employers)];
            $sector = Sector::query()->where('slug', $sectorSlugs[($i - 1) % count($sectorSlugs)])->firstOrFail();
            $day = $days[($i - 1) % count($days)];
            $startHour = 9 + ($i % 6);
            $endHour = $startHour + 4;

            $listing = JobListing::query()->updateOrCreate(
                ['scenario_key' => 'load-job-'.$label],
                [
                    'employer_id' => $employer->id,
                    'created_by' => $employer->user_id,
                    'lifecycle_status' => JobListingLifecycleStatus::Published,
                    'sector_id' => $sector->id,
                    'title' => 'Load vacancy '.$label,
                    'company_name' => $employer->company_name,
                    'location' => 'Paphos',
                    'employment_type' => $i % 5 === 0 ? EmploymentType::Internship : EmploymentType::PartTime,
                    'sponsorship_offered' => false,
                    'is_unpaid' => false,
                    'is_student_eligible' => true,
                    'is_recommended' => false,
                    'is_published' => true,
                    'published_at' => now()->subDays($i % 20)->subMinutes($i),
                    'summary' => 'Synthetic load-test vacancy.',
                    'description' => 'Synthetic vacancy used only for performance measurement.',
                    'responsibilities' => ['Complete the synthetic shift.'],
                    'requirements' => ['Meet the listed hard constraints.'],
                    'pay_min' => 8,
                    'pay_max' => 11,
                    'currency' => 'EUR',
                    'pay_period' => PayPeriod::Hourly,
                    'scheduled_hours_per_week' => 8 + ($i % 5),
                    'positions_to_fill' => 4,
                    'work_days' => [$day],
                    'work_starts_at' => sprintf('%02d:00', $startHour),
                    'work_ends_at' => sprintf('%02d:00', $endHour),
                    'starts_on' => '2026-12-01',
                    'ends_on' => '2027-03-31',
                ],
            );

            $listing->skills()->delete();
            if ($skillNames !== []) {
                $skillName = $skillNames[($i - 1) % count($skillNames)];
                $listing->skills()->create([
                    'skill_id' => Skill::query()->where('name', $skillName)->value('id'),
                    'importance' => $i % 8 === 0 ? 'required' : 'preferred',
                ]);
            }

            $jobs[] = $listing->fresh(['skills']);
        }

        return $jobs;
    }

    /**
     * @param  list<User>  $students
     * @param  list<JobListing>  $jobs
     */
    protected function applications(array $students, array $jobs): void
    {
        foreach ($jobs as $jobIndex => $listing) {
            for ($offset = 0; $offset < 8; $offset++) {
                $student = $students[($jobIndex * 3 + $offset) % count($students)];
                $profile = $student->studentProfile;

                if ($profile === null) {
                    continue;
                }

                JobApplication::query()->updateOrCreate(
                    [
                        'student_profile_id' => $profile->id,
                        'job_listing_id' => $listing->id,
                    ],
                    [
                        'status' => ApplicationStatus::Submitted,
                        'note' => 'Synthetic load-test application.',
                    ],
                );
            }
        }
    }
}
