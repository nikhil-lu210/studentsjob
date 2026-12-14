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
use App\Models\StudentProfile;
use App\Models\StudentSkill;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public const PASSWORD = '12345678';

    public const COUNT = 160;

    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Refusing to seed students in production.');

            return;
        }

        $institution = Institution::query()->where('slug', 'nup')->first();

        if ($institution === null) {
            return;
        }

        $programs = Program::query()->where('institution_id', $institution->id)->with('degreeType')->get();
        $sessions = AcademicSession::query()
            ->where('institution_id', $institution->id)
            ->where('is_teaching', true)
            ->get();
        $skills = Skill::query()->where('active', true)->get();
        $reviewerId = User::query()->where('email', 'career@nup.ac.cy')->value('id');

        if ($programs->isEmpty() || $sessions->isEmpty()) {
            return;
        }

        for ($i = 1; $i <= self::COUNT; $i++) {
            $isKurmi = $i === 1;
            $email = $isKurmi ? 'n.kurmi@nup.ac.cy' : sprintf('student%03d@nup.ac.cy', $i);
            $name = $isKurmi ? 'N. Kurmi' : fake()->name();
            $program = $programs[($i - 1) % $programs->count()];
            $session = $sessions[($i - 1) % $sessions->count()];

            $documents = match (true) {
                $isKurmi => DocumentsStatus::Approved,
                $i % 20 === 0 => DocumentsStatus::Pending,
                $i % 23 === 0 => DocumentsStatus::Rejected,
                default => DocumentsStatus::Approved,
            };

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
                    'start_year' => [2023, 2024, 2025][$i % 3],
                    'student_status' => [StudentStatus::Cypriot, StudentStatus::Eu, StudentStatus::ThirdCountry][$i % 3],
                    'is_first_semester' => $i % 11 === 0,
                    'max_weekly_hours' => 20,
                    'student_id' => sprintf('NUP%05d', 10000 + $i),
                    'house_address' => fake()->streetAddress().', Paphos',
                    'phone' => '+357 99 '.str_pad((string) $i, 6, '0', STR_PAD_LEFT),
                    'emergency_contact_name' => fake()->name(),
                    'emergency_contact_phone' => '+357 96 '.str_pad((string) (200000 + $i), 6, '0', STR_PAD_LEFT),
                    'preferred_contact_method' => 'email',
                    'has_no_job_experience' => $i % 7 === 0,
                    'onboarding_step' => 6,
                    'profile_completed_at' => now()->subDays($i % 40),
                    'documents_status' => $documents,
                    'documents_reviewed_at' => $documents === DocumentsStatus::Pending ? null : now()->subDays(2),
                    'documents_reviewed_by' => $documents === DocumentsStatus::Pending ? null : $reviewerId,
                    'documents_rejection_reason' => $documents === DocumentsStatus::Rejected
                        ? 'The residence document photo was unreadable.'
                        : null,
                ],
            );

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

            if ($skills->isNotEmpty() && $i <= 40) {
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
