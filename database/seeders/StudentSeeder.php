<?php

namespace Database\Seeders;

use App\Enums\DocumentsStatus;
use App\Enums\Role;
use App\Enums\StudentStatus;
use App\Models\AcademicSession;
use App\Models\Institution;
use App\Models\Program;
use App\Models\Skill;
use App\Models\StudentEducation;
use App\Models\StudentExperience;
use App\Models\StudentProfile;
use App\Models\StudentSkill;
use App\Models\User;
use App\Services\Student\StudentDocumentRequirements;
use App\Support\Academic\ResolveStudentSemester;
use App\Support\Academic\SyncStudentLifecycle;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public const PASSWORD = '12345678';

    public const PER_INSTITUTION = 4;

    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Refusing to seed students in production.');

            return;
        }

        $skills = Skill::query()->where('active', true)->get();
        $requirements = app(StudentDocumentRequirements::class);

        Institution::query()->where('is_active', true)->orderBy('id')->each(function (Institution $institution) use ($skills, $requirements): void {
            $this->seedInstitution($institution, self::PER_INSTITUTION, $skills, $requirements);
        });
    }

    protected function seedInstitution(Institution $institution, int $count, $skills, StudentDocumentRequirements $requirements): void
    {
        $programs = Program::query()->where('institution_id', $institution->id)->with('degreeType')->get();
        $sessions = AcademicSession::query()
            ->where('institution_id', $institution->id)
            ->where('is_teaching', true)
            ->orderBy('sort_order')
            ->get();

        if ($programs->isEmpty() || $sessions->isEmpty() || $institution->domain === null) {
            return;
        }

        $reviewerId = User::query()
            ->where('institution_id', $institution->id)
            ->whereHas('roles', fn ($query) => $query->where('name', Role::Institute->value))
            ->value('id');

        $prefix = strtoupper(substr(preg_replace('/[^a-z0-9]/i', '', $institution->slug) ?: 'STU', 0, 3));

        for ($i = 1; $i <= $count; $i++) {
            $isKurmi = $institution->slug === 'nup' && $i === 1;
            $email = $isKurmi
                ? 'n.kurmi@nup.ac.cy'
                : sprintf('student%03d@%s', $i, $institution->domain);
            $name = $isKurmi ? 'NIKHIL KURMI' : fake()->name();
            $program = $isKurmi
                ? ($programs->first(fn (Program $program) => $program->name === 'Accounting & Finance' && $program->degreeType?->name === 'BSc') ?? $programs->first())
                : $programs[($i - 1) % $programs->count()];
            $session = $isKurmi
                ? ($sessions->firstWhere('name', 'Winter') ?? $sessions->first())
                : $sessions[($i - 1) % $sessions->count()];
            $status = $isKurmi
                ? StudentStatus::ThirdCountry
                : [StudentStatus::Cypriot, StudentStatus::Eu, StudentStatus::ThirdCountry][$i % 3];

            $documents = match (true) {
                $isKurmi => DocumentsStatus::Approved,
                $institution->slug === 'nup' && $i === 3 => DocumentsStatus::Pending,
                $institution->slug === 'nup' && $i === 4 => DocumentsStatus::Rejected,
                default => DocumentsStatus::Approved,
            };

            $needsResidence = $requirements->requiresResidenceDocument($status);
            $serial = ($institution->id * 1000) + $i;

            $user = User::query()->updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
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
                    'degree_type_id' => $program->degree_type_id,
                    'program_id' => $program->id,
                    'academic_session_id' => $session->id,
                    'start_year' => $isKurmi ? 2025 : [2023, 2024, 2025][$i % 3],
                    'student_status' => $status,
                    'is_first_semester' => false,
                    'max_weekly_hours' => 20,
                    'student_id' => $isKurmi ? '1251114979' : sprintf('%s%05d', $prefix, 10000 + $i),
                    'house_address' => $isKurmi ? 'Ekalis 5, Geroskipou 8200, Paphos, Cyprus' : fake()->streetAddress().', Paphos',
                    'phone' => $isKurmi ? '+357 99 000001' : '+357 99 '.str_pad((string) $serial, 6, '0', STR_PAD_LEFT),
                    'secondary_phone' => $isKurmi ? '+357 99 000002' : '+357 98 '.str_pad((string) $serial, 6, '0', STR_PAD_LEFT),
                    'emergency_contact_name' => $isKurmi ? 'Trevion Ortiz' : fake()->name(),
                    'emergency_contact_phone' => $isKurmi ? '+357 96 200001' : '+357 96 '.str_pad((string) $serial, 6, '0', STR_PAD_LEFT),
                    'preferred_contact_method' => $isKurmi ? 'whatsapp' : ['email', 'phone', 'whatsapp'][$i % 3],
                    'passport_no' => 'P'.str_pad((string) $serial, 8, '0', STR_PAD_LEFT),
                    'residence_doc_no' => $needsResidence ? 'R'.str_pad((string) $serial, 8, '0', STR_PAD_LEFT) : null,
                    'residence_doc_type' => $needsResidence ? $requirements->residenceDocumentType($status) : null,
                    'has_no_job_experience' => $isKurmi ? false : $i % 7 === 0,
                    'onboarding_step' => 6,
                    'profile_completed_at' => now()->subDays($i % 40),
                    'documents_status' => DocumentsStatus::Pending,
                    'documents_reviewed_at' => null,
                    'documents_reviewed_by' => null,
                    'documents_rejection_reason' => null,
                ],
            );

            // A new passport number reopens review. Apply the seeded decision after the numbers are stored.
            if ($profile->documents_status !== $documents) {
                $profile->documents_status = $documents;
                $profile->documents_reviewed_at = $documents === DocumentsStatus::Pending ? null : now()->subDays(2);
                $profile->documents_reviewed_by = $documents === DocumentsStatus::Pending ? null : $reviewerId;
                $profile->documents_rejection_reason = $documents === DocumentsStatus::Rejected
                    ? 'The residence document photo was unreadable.'
                    : null;
                $profile->save();
            }

            StudentEducation::query()->updateOrCreate(
                [
                    'student_profile_id' => $profile->id,
                    'is_current_nup_enrolment' => true,
                ],
                [
                    'institution' => $institution->name,
                    'programme' => $program->name,
                    'level' => $program->degreeType?->name,
                    'field_of_study' => $program->name,
                    'start_year' => $profile->start_year,
                    'end_year' => null,
                    'is_current' => true,
                ],
            );

            if (! $profile->has_no_job_experience) {
                StudentExperience::query()->updateOrCreate(
                    [
                        'student_profile_id' => $profile->id,
                        'employer_name' => 'Paphos Cafe',
                    ],
                    [
                        'title' => 'Weekend server',
                        'start_date' => '2024-06-01',
                        'end_date' => '2024-09-01',
                        'is_current' => false,
                        'description' => 'Weekend shifts during the summer break.',
                    ],
                );
            }

            $profile->setRelation('user', $user);
            $profile->setRelation('program', $program);
            $profile->setRelation('academicSession', $session);
            $profile->setRelation('institution', $institution);

            $resolution = app(ResolveStudentSemester::class)->forProfile($profile);
            $inFirstTeachingSemester = ($resolution['semester_number'] ?? null) === 1
                && ($resolution['is_teaching'] ?? false) === true;

            if ((bool) $profile->is_first_semester !== $inFirstTeachingSemester) {
                $profile->is_first_semester = $inFirstTeachingSemester;
                $profile->save();
            }

            app(SyncStudentLifecycle::class)->promoteIfFinished($profile);

            if ($skills->isNotEmpty()) {
                $skill = $skills[$i % $skills->count()];
                StudentSkill::query()->updateOrCreate(
                    [
                        'student_profile_id' => $profile->id,
                        'skill_id' => $skill->id,
                    ],
                    [
                        'name' => $skill->name,
                        'type' => 'skill',
                    ],
                );
            }
        }
    }
}
