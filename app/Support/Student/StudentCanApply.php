<?php

namespace App\Support\Student;

use App\Enums\DocumentsStatus;
use App\Enums\Role;
use App\Models\User;

class StudentCanApply
{
    public const APPLY_BLOCKED_MESSAGE = 'You cannot submit new applications until your documents are re-approved. Current placements are unaffected.';

    /**
     * Gates new job applications only. Active placements and offers do not depend on this check.
     */
    public static function check(?User $user): bool
    {
        if ($user === null || ! $user->hasAnyRole([Role::Student->value, Role::Alumni->value])) {
            return false;
        }

        $profile = $user->studentProfile;

        if ($profile === null || $profile->profile_completed_at === null) {
            return false;
        }

        return $profile->documents_status === DocumentsStatus::Approved;
    }
}
