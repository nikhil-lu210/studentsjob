<?php

namespace App\Services\Student;

use App\Enums\DocumentsStatus;
use App\Models\StudentProfile;

class StudentOnboardingCompletion
{
    public function profileMeetsCompletionRequirements(StudentProfile $profile): bool
    {
        return $this->missingCompletionMessages($profile) === [];
    }

    /**
     * @return list<string>
     */
    public function missingCompletionMessages(StudentProfile $profile): array
    {
        $missing = [];

        $requirements = app(StudentDocumentRequirements::class);

        if (! $requirements->profileMeetsIdentityRequirements($profile)) {
            $missing[] = __('Complete your identity details and documents.');
        }

        if (! $profile->degree_type_id || ! $profile->program_id || ! $profile->academic_session_id || ! $profile->start_year) {
            $missing[] = __('Select your degree type, program, session, and start year.');
        }

        $educationCount = $profile->educations()->count();
        $currentNupCount = $profile->educations()->where('is_current_nup_enrolment', true)->count();

        if ($educationCount < 1 || $currentNupCount !== 1) {
            $missing[] = __('Add at least one education and mark exactly one current NUP enrolment.');
        }

        if (! $profile->has_no_job_experience && $profile->experiences()->count() < 1) {
            $missing[] = __('Add work experience or confirm you have no work experience.');
        }

        if ($profile->skills()->count() < 1) {
            $missing[] = __('Add at least one skill or other experience.');
        }

        foreach (['phone', 'secondary_phone', 'emergency_contact_name', 'emergency_contact_phone', 'preferred_contact_method'] as $attribute) {
            $value = $profile->getAttribute($attribute);

            if ($value === null || $value === '') {
                $missing[] = __('Complete your contact details.');
                break;
            }
        }

        return $missing;
    }

    public function markSubmitted(StudentProfile $profile): void
    {
        $profile->update([
            'profile_completed_at' => $profile->profile_completed_at ?? now(),
            'documents_status' => DocumentsStatus::Pending,
            'onboarding_step' => max($profile->onboarding_step, 6),
        ]);
    }
}
