<?php

namespace App\Actions\Student;

use App\Models\User;
use App\Support\Student\StudentCanApply;

class ApplyToJob
{
    public function apply(User $user, string $jobId): void
    {
        if (! StudentCanApply::check($user)) {
            abort(403, __('You cannot apply until your identity documents are approved.'));
        }

        // Stub: real placement workflow will be wired in a later task.
    }
}
