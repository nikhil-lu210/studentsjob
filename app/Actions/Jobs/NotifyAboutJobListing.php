<?php

namespace App\Actions\Jobs;

use App\Enums\ApplicationStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\JobListingLifecycleStatus;
use App\Enums\Role;
use App\Models\EmployerInstitution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\User;
use App\Notifications\PortalNotice;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Notifications\PortalNotifier;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Role as RoleModel;

class NotifyAboutJobListing
{
    public function __construct(
        protected PortalNotifier $notifier,
        protected JobIdEncoder $encoder,
    ) {}

    public function published(JobListing $listing): void
    {
        if (! $listing->is_student_eligible) {
            return;
        }

        $listing->loadMissing('employer');
        $company = $listing->company_name ?: $listing->employer?->company_name ?: __('An employer');
        $hash = $this->encoder->encode($listing->id);

        $this->notifier->send($this->audience($listing), new PortalNotice(
            __('New vacancy'),
            __(':company posted :job (:hours hours a week).', [
                'company' => $company,
                'job' => $listing->title,
                'hours' => (int) $listing->scheduled_hours_per_week,
            ]),
            route('student.jobs.show', ['hash' => $hash], absolute: false),
            __('View the role'),
        ));
    }

    public function stopped(JobListing $listing, JobListingLifecycleStatus $status): void
    {
        $title = $status === JobListingLifecycleStatus::Closed
            ? __('Vacancy closed')
            : __('Vacancy paused');
        $body = $status === JobListingLifecycleStatus::Closed
            ? __(':job is closed and no longer taking applications.', ['job' => $listing->title])
            : __(':job is paused. The employer is not taking applications right now.', ['job' => $listing->title]);

        $students = JobApplication::query()
            ->with('studentProfile.user')
            ->where('job_listing_id', $listing->id)
            ->whereNotIn('status', [ApplicationStatus::Withdrawn, ApplicationStatus::Left])
            ->get()
            ->map(fn (JobApplication $application) => $application->studentProfile?->user)
            ->filter();

        $this->notifier->send($students, new PortalNotice(
            $title,
            $body,
            route('student.applications', absolute: false),
            __('View your applications'),
        ));
    }

    public function reported(JobListing $listing, User $reporter, string $reason): void
    {
        $listing->loadMissing('employer');
        $institutionIds = collect();

        if ($listing->posted_by_institution_id !== null) {
            $institutionIds->push((int) $listing->posted_by_institution_id);
        }

        if ($listing->employer_id !== null) {
            $institutionIds = $institutionIds->merge(
                EmployerInstitution::query()
                    ->where('employer_id', $listing->employer_id)
                    ->where('status', EmployerInstitutionStatus::Accepted)
                    ->pluck('institution_id'),
            );
        }

        $campusId = $reporter->campusId();
        if ($campusId !== null) {
            $institutionIds->push($campusId);
        }

        $ids = $institutionIds->filter()->unique()->values();
        if ($ids->isEmpty() || ! $this->roleExists(Role::Institute->value)) {
            return;
        }

        $officers = User::query()
            ->role(Role::Institute->value)
            ->whereIn('institution_id', $ids)
            ->get();

        $this->notifier->send($officers, new PortalNotice(
            __('Vacancy reported'),
            __(':student reported :job. :reason', [
                'student' => $reporter->name,
                'job' => $listing->title,
                'reason' => $reason,
            ]),
            route('institute.approvals.reported', absolute: false),
            __('Review reported vacancies'),
        ));
    }

    /**
     * @return Collection<int, User>
     */
    protected function audience(JobListing $listing)
    {
        $roles = collect([Role::Student->value, Role::Alumni->value])
            ->filter(fn (string $role): bool => $this->roleExists($role))
            ->values()
            ->all();

        if ($roles === []) {
            return collect();
        }

        $query = User::query()
            ->role($roles)
            ->whereHas('studentProfile');

        if ($listing->posted_by_institution_id !== null) {
            $query->whereHas('studentProfile', fn ($profile) => $profile->where('institution_id', $listing->posted_by_institution_id));
        } elseif ($listing->employer_id !== null) {
            $institutionIds = EmployerInstitution::query()
                ->where('employer_id', $listing->employer_id)
                ->where('status', EmployerInstitutionStatus::Accepted)
                ->pluck('institution_id');

            if ($institutionIds->isEmpty()) {
                return collect();
            }

            $query->whereHas('studentProfile', fn ($profile) => $profile->whereIn('institution_id', $institutionIds));
        }

        return $query->get();
    }

    protected function roleExists(string $role): bool
    {
        return RoleModel::query()->where('name', $role)->where('guard_name', 'web')->exists();
    }
}
