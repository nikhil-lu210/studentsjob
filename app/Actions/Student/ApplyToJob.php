<?php

namespace App\Actions\Student;

use App\Actions\Institute\NotifyCareerOfficeOfApplication;
use App\Enums\ApplicationStatus;
use App\Enums\ComplianceDecisionContext;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\User;
use App\Support\Academic\FindValidProgramRoutine;
use App\Support\Student\StudentWorkAllowance;
use App\Support\Text\PlainTextSanitizer;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class ApplyToJob
{
    public function __construct(
        protected EvaluateListingCompliance $evaluateCompliance,
        protected PlainTextSanitizer $sanitizer,
        protected FindValidProgramRoutine $validProgramRoutine,
        protected StudentWorkAllowance $workAllowance,
        protected NotifyCareerOfficeOfApplication $notifyCareerOffice,
    ) {}

    public function apply(User $user, JobListing $listing, string $note = ''): JobApplication
    {
        if (! $listing->isOpenToStudents()) {
            throw (new ModelNotFoundException)->setModel(JobListing::class, [$listing->getKey()]);
        }

        if (! $listing->is_student_eligible) {
            throw new AuthorizationException(__('This role isn’t open for student applications right now.'));
        }

        $institutionId = $user->studentProfile?->institution_id ?? $user->institution_id;
        $visibleToCampus = JobListing::query()
            ->whereKey($listing->id)
            ->visibleToStudentInstitution($institutionId)
            ->exists();

        if (! $visibleToCampus) {
            throw new AuthorizationException(__('This employer is not a partner of your institution.'));
        }

        $allowanceDenial = $this->workAllowance->denialReason($user, $listing);

        if ($allowanceDenial !== null) {
            throw new AuthorizationException($allowanceDenial);
        }

        Gate::forUser($user)->authorize('student-can-apply');

        $profile = $user->studentProfile;
        if ($profile === null) {
            throw ValidationException::withMessages([
                'application' => __('Complete your student profile before applying.'),
            ]);
        }

        $cleanNote = $this->sanitizer->clean($note);
        if (mb_strlen($cleanNote) > 1000) {
            throw ValidationException::withMessages([
                'note' => __('Keep your note under 1000 characters.'),
            ]);
        }

        if (JobApplication::query()
            ->where('student_profile_id', $profile->id)
            ->where('job_listing_id', $listing->id)
            ->exists()) {
            throw ValidationException::withMessages([
                'application' => __('You have already applied to this listing.'),
            ]);
        }

        $on = $listing->starts_on ?? now();
        if ($this->validProgramRoutine->teachingRequiresPublishedRoutine($profile, $on)
            && $this->validProgramRoutine->forProfile($profile, $on) === null) {
            throw ValidationException::withMessages([
                'application' => __('Your routine has not been published yet'),
            ]);
        }

        $compliance = $this->evaluateCompliance->handle(
            $user,
            $listing,
            ComplianceDecisionContext::Apply,
            persist: true,
        );

        if (! $compliance->allowsApply()) {
            throw new AuthorizationException($compliance->primaryReason());
        }

        try {
            $application = DB::transaction(function () use ($profile, $listing, $cleanNote, $user): JobApplication {
                $lockedListing = JobListing::query()->whereKey($listing->id)->lockForUpdate()->first();
                $hired = JobApplication::query()
                    ->where('job_listing_id', $listing->id)
                    ->where('status', ApplicationStatus::Accepted)
                    ->lockForUpdate()
                    ->count();

                if ($lockedListing === null || $hired >= (int) ($lockedListing->positions_to_fill ?: 1)) {
                    throw ValidationException::withMessages([
                        'application' => __('This role has already hired the number of people it asked for.'),
                    ]);
                }

                $application = JobApplication::query()->create([
                    'student_profile_id' => $profile->id,
                    'job_listing_id' => $listing->id,
                    'status' => ApplicationStatus::Submitted,
                    'note' => $cleanNote !== '' ? $cleanNote : null,
                ]);

                activity()
                    ->performedOn($application)
                    ->causedBy($user)
                    ->withProperties(['status' => ApplicationStatus::Submitted->value])
                    ->log('application.submitted');

                return $application;
            });

            $this->notifyCareerOffice->handle($application);

            return $application;
        } catch (QueryException $exception) {
            if ($this->isUniqueViolation($exception)) {
                throw ValidationException::withMessages([
                    'application' => __('You have already applied to this listing.'),
                ]);
            }

            throw $exception;
        }
    }

    protected function isUniqueViolation(QueryException $exception): bool
    {
        $sqlState = $exception->errorInfo[0] ?? '';
        $driverCode = (string) ($exception->errorInfo[1] ?? '');

        return $sqlState === '23000' || $driverCode === '1062' || str_contains(strtolower($exception->getMessage()), 'unique');
    }
}
