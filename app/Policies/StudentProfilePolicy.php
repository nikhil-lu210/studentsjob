<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\StudentProfile;
use App\Models\User;

class StudentProfilePolicy
{
    /** @var list<string> */
    private const ALLOWED_DOCUMENT_KINDS = ['passport', 'residence', 'cv', 'certificate', 'transcript'];

    public function viewAny(User $user): bool
    {
        return $user->hasRole(Role::Superadmin->value)
            || ($user->hasRole(Role::Institute->value) && $user->institution_id !== null);
    }

    public function view(User $user, StudentProfile $studentProfile): bool
    {
        if ($user->hasRole(Role::Superadmin->value)) {
            return true;
        }

        return $user->hasRole(Role::Institute->value)
            && $this->belongsToUserInstitution($user, $studentProfile);
    }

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

        if ($user->hasRole(Role::Superadmin->value)) {
            return true;
        }

        if ($user->hasRole(Role::Institute->value)) {
            return $this->belongsToUserInstitution($user, $studentProfile);
        }

        if ($user->hasRole(Role::Employer->value)) {
            return $this->appliedToEmployer($user, $studentProfile);
        }

        return false;
    }

    public function reviewDocuments(User $user, StudentProfile $studentProfile): bool
    {
        if ($user->hasRole(Role::Superadmin->value)) {
            return true;
        }

        return $user->hasRole(Role::Institute->value)
            && $this->belongsToUserInstitution($user, $studentProfile);
    }

    protected function belongsToUserInstitution(User $user, StudentProfile $studentProfile): bool
    {
        $institutionId = $user->institution_id;

        if ($institutionId === null) {
            return false;
        }

        return (int) $studentProfile->institution_id === (int) $institutionId
            || (int) $studentProfile->user?->institution_id === (int) $institutionId;
    }

    protected function appliedToEmployer(User $user, StudentProfile $studentProfile): bool
    {
        $employerId = $user->employer?->id;

        if ($employerId === null) {
            return false;
        }

        return $studentProfile->jobApplications()
            ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employerId))
            ->exists();
    }
}
