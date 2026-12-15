<?php

namespace App\Support\Student;

use App\Enums\Role;
use App\Models\StudentProfile;
use App\Support\Academic\ResolveStudentSemester;
use App\Support\BusinessClock;

class StudentStudySummary
{
    public function __construct(
        protected ResolveStudentSemester $semesters,
        protected StudentWorkAllowance $allowance,
    ) {}

    /**
     * @return array{
     *   institution: string|null,
     *   institutionUrl: string|null,
     *   programme: string,
     *   semester: string,
     *   hours: string
     * }
     */
    public function forProfile(?StudentProfile $profile): array
    {
        if ($profile === null) {
            return [
                'institution' => null,
                'institutionUrl' => null,
                'programme' => __('Programme not set'),
                'semester' => __('Semester not set'),
                'hours' => __('No weekly cap'),
            ];
        }

        $profile->loadMissing(['user.roles', 'program', 'institution', 'academicSession']);
        $user = $profile->user;
        $alumni = $user?->hasRole(Role::Alumni->value) ?? false;
        $resolution = $this->semesters->forProfile($profile, BusinessClock::now()->startOfDay());
        $resolved = $this->allowance->resolve($user);
        $institution = $profile->institution;

        return [
            'institution' => $institution?->name,
            'institutionUrl' => $institution ? route('employer.institutes.show', $institution) : null,
            'programme' => $profile->program?->name ?? __('Programme not set'),
            'semester' => $this->semesterLabel($alumni, $resolution),
            'hours' => $resolved['unlimited']
                ? __('No weekly cap')
                : __(':hours hrs/wk', ['hours' => $resolved['max_hours']]),
        ];
    }

    /**
     * @param  array<string, mixed>|null  $resolution
     */
    protected function semesterLabel(bool $alumni, ?array $resolution): string
    {
        if ($alumni || ($resolution['reason'] ?? null) === 'after_program_end') {
            return __('Alumni');
        }

        if (($resolution['reason'] ?? null) === 'summer_break') {
            return __('Summer break');
        }

        if (($resolution['semester_number'] ?? null) && ($resolution['is_last_no_classes'] ?? false)) {
            return __('Semester :n · Thesis', ['n' => $resolution['semester_number']]);
        }

        if ($resolution['semester_number'] ?? null) {
            return __('Semester :n', ['n' => $resolution['semester_number']]);
        }

        return __('Semester not set');
    }
}
