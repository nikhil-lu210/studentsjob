<?php

namespace App\Support\Institute;

use App\Models\User;

class InstitutePortal
{
    public static function requireInstitutionId(User $user): int
    {
        $id = $user->institution_id;

        if ($id === null) {
            abort(403);
        }

        return $id;
    }
}
