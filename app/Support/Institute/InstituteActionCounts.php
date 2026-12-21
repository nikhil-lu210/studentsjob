<?php

namespace App\Support\Institute;

use App\Enums\ApplicationStatus;
use App\Enums\DocumentsStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Models\EmployerInstitution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;

class InstituteActionCounts
{
    /**
     * @return array{students: int, employers: int, internships: int, reported: int, applications: int, total: int}
     */
    public static function for(?int $institutionId): array
    {
        if ($institutionId === null) {
            return [
                'students' => 0,
                'employers' => 0,
                'internships' => 0,
                'reported' => 0,
                'applications' => 0,
                'total' => 0,
            ];
        }

        $students = StudentProfile::query()
            ->forInstitution($institutionId)
            ->where('documents_status', DocumentsStatus::Pending)
            ->count();

        $employers = EmployerInstitution::query()
            ->where('institution_id', $institutionId)
            ->where('status', EmployerInstitutionStatus::Pending)
            ->count();

        $internships = JobApplication::query()
            ->where('status', ApplicationStatus::Accepted)
            ->where('internship_awaiting_confirmation', true)
            ->whereHas('studentProfile', fn ($profile) => $profile->where('institution_id', $institutionId))
            ->count();

        $reported = JobListing::query()
            ->whereHas('reports')
            ->whereHas('employer.collaborations', function ($q) use ($institutionId): void {
                $q->where('institution_id', $institutionId)
                    ->where('status', EmployerInstitutionStatus::Accepted);
            })
            ->count();

        $applications = JobApplication::query()
            ->whereIn('status', [
                ApplicationStatus::Submitted,
                ApplicationStatus::Viewed,
                ApplicationStatus::Shortlisted,
            ])
            ->whereHas('studentProfile', function ($profile) use ($institutionId): void {
                $profile->where('institution_id', $institutionId)
                    ->orWhereHas('user', fn ($user) => $user->where('institution_id', $institutionId));
            })
            ->count();

        return [
            'students' => $students,
            'employers' => $employers,
            'internships' => $internships,
            'reported' => $reported,
            'applications' => $applications,
            'total' => $students + $employers + $internships + $reported,
        ];
    }
}
