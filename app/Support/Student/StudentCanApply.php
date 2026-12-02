<?php

namespace App\Support\Student;

use App\Enums\DocumentsStatus;
use App\Enums\Role;
use App\Models\User;

class StudentCanApply
{
    public static function check(?User $user): bool
    {
        if ($user === null || ! $user->hasRole(Role::Student->value)) {
            return false;
        }

        $profile = $user->studentProfile;

        if ($profile === null || $profile->profile_completed_at === null) {
            return false;
        }

        return $profile->documents_status === DocumentsStatus::Approved;
    }
}
