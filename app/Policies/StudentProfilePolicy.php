<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\StudentProfile;
use App\Models\User;

class StudentProfilePolicy
{
    /** @var list<string> */
    private const ALLOWED_DOCUMENT_KINDS = ['passport', 'residence'];

    public function viewOwnDocument(User $user, StudentProfile $studentProfile, string $kind): bool
    {
        if (! in_array($kind, self::ALLOWED_DOCUMENT_KINDS, true)) {
            return false;
        }

        return $user->id === $studentProfile->user_id;
    }

    public function viewStudentDocument(User $user, StudentProfile $studentProfile, string $kind): bool
    {
        if (! in_array($kind, self::ALLOWED_DOCUMENT_KINDS, true)) {
            return false;
        }

        return $user->hasAnyRole([
            Role::Institute->value,
            Role::Superadmin->value,
        ]);
    }

    public function reviewDocuments(User $user, StudentProfile $studentProfile): bool
    {
        return $user->hasAnyRole([
            Role::Institute->value,
            Role::Superadmin->value,
        ]);
    }
}
