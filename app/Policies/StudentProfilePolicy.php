<?php

namespace App\Policies;

use App\Models\StudentProfile;
use App\Models\User;

class StudentProfilePolicy
{
    public function viewOwnDocument(User $user, StudentProfile $studentProfile, string $kind): bool
    {
        return $user->id === $studentProfile->user_id;
    }
}
