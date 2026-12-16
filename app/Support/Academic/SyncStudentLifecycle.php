<?php

namespace App\Support\Academic;

use App\Enums\Role;
use App\Models\StudentProfile;

class SyncStudentLifecycle
{
    public function __construct(
        protected ResolveStudentSemester $resolver = new ResolveStudentSemester,
    ) {}

    /**
     * A student who is past the last semester of their programme becomes an alumnus.
     */
    public function promoteIfFinished(StudentProfile $profile): bool
    {
        $user = $profile->user;

        if ($user === null || ! $user->hasRole(Role::Student->value)) {
            return false;
        }

        $resolution = $this->resolver->forProfile($profile);

        if (($resolution['reason'] ?? null) !== 'after_program_end') {
            return false;
        }

        $user->syncRoles([Role::Alumni->value]);

        return true;
    }
}
