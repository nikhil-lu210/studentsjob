<?php

namespace App\Actions\Student;

use App\Models\User;
use Illuminate\Support\Facades\Gate;

class ApplyToJob
{
    public function apply(User $user, string $jobId): void
    {
        Gate::forUser($user)->authorize('student-can-apply');

        // Stub: real placement workflow will be wired in a later task.
    }
}
