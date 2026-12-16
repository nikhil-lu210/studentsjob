<?php

namespace App\Support\Applications;

use App\Enums\ApplicationStatus;
use App\Models\JobApplication;
use App\Models\StudentProfile;

class ActivePlatformHours
{
    /**
     * Hours already counting toward the weekly cap (accepted and active).
     */
    public function forProfile(StudentProfile $profile, ?int $excludeApplicationId = null): int
    {
        $query = JobApplication::query()
            ->with('jobListing')
            ->where('student_profile_id', $profile->id)
            ->activeForHours();

        if ($excludeApplicationId !== null) {
            $query->where('id', '!=', $excludeApplicationId);
        }

        return (int) $query->get()->sum(fn (JobApplication $application): int => $application->hoursTowardCap());
    }

    /**
     * Active hours plus open offers — used when making or accepting an offer so two
     * simultaneous offers cannot both clear a shared remaining capacity.
     */
    public function reservedForProfile(StudentProfile $profile, ?int $excludeApplicationId = null): int
    {
        $query = JobApplication::query()
            ->with('jobListing')
            ->where('student_profile_id', $profile->id)
            ->where(function ($inner): void {
                $inner->where(function ($active): void {
                    $active->where('status', ApplicationStatus::Accepted)
                        ->where('internship_awaiting_confirmation', false);
                })->orWhere('status', ApplicationStatus::Offered);
            });

        if ($excludeApplicationId !== null) {
            $query->where('id', '!=', $excludeApplicationId);
        }

        return (int) $query->get()->sum(fn (JobApplication $application): int => $application->hoursTowardCap());
    }
}
