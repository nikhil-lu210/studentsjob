<?php

namespace App\Actions\Applications;

use App\Enums\Role;
use App\Models\JobApplication;
use App\Models\User;
use App\Actions\Institute\NotifyCareerOfficeOfApplication;
use App\Notifications\PortalNotice;
use App\Support\Notifications\PortalNotifier;

class NotifyApplicationParties
{
    public function __construct(protected PortalNotifier $notifier) {}

    public function submitted(JobApplication $application): void
    {
        $application->loadMissing(['studentProfile.user', 'jobListing.employer.user']);
        $job = $this->jobTitle($application);
        $company = $this->company($application);
        $student = $this->studentName($application);

        $this->notifier->send($application->studentProfile?->user, new PortalNotice(
            __('Application sent'),
            __('You applied for :job at :company.', ['job' => $job, 'company' => $company]),
            route('student.applications', absolute: false),
            __('View your applications'),
        ));

        $this->notifier->send($application->jobListing?->employer?->user, new PortalNotice(
            __('New application'),
            __(':student applied for :job.', ['student' => $student, 'job' => $job]),
            route('employer.applications', absolute: false),
            __('Review applications'),
        ));

        app(NotifyCareerOfficeOfApplication::class)->handle($application);
    }

    public function shortlisted(JobApplication $application): void
    {
        $this->tellStudent(
            $application,
            __('You were shortlisted'),
            __('You were shortlisted for :job at :company.', [
                'job' => $this->jobTitle($application),
                'company' => $this->company($application),
            ]),
        );
    }

    public function offered(JobApplication $application): void
    {
        $application->loadMissing('jobListing');
        $this->tellStudent(
            $application,
            __('You have an offer'),
            __('You have an offer for :job at :company: :hours hours a week, starting :date. Accept or decline it from your applications.', [
                'job' => $this->jobTitle($application),
                'company' => $this->company($application),
                'hours' => (int) ($application->offered_hours_per_week ?? $application->jobListing?->scheduled_hours_per_week),
                'date' => $application->offer_starts_on?->format('j M Y') ?? __('the agreed date'),
            ]),
        );
    }

    public function rejected(JobApplication $application, bool $endedHire = false): void
    {
        $job = $this->jobTitle($application);
        $reason = $application->rejection_reason;

        $body = $endedHire
            ? __('Your hire for :job has ended.', ['job' => $job])
            : __('Your application for :job was not successful.', ['job' => $job]);

        if (is_string($reason) && $reason !== '') {
            $body .= ' '.$reason;
        }

        $this->tellStudent($application, $endedHire ? __('Hire ended') : __('Application update'), $body);
    }

    public function accepted(JobApplication $application): void
    {
        $application->loadMissing(['studentProfile.user', 'studentProfile.institution', 'jobListing.employer.user']);
        $student = $this->studentName($application);
        $job = $this->jobTitle($application);

        $this->notifier->send($application->jobListing?->employer?->user, new PortalNotice(
            __('Offer accepted'),
            __(':student accepted the offer for :job.', ['student' => $student, 'job' => $job]),
            route('employer.applications', absolute: false),
            __('Open applications'),
        ));

        if ($application->internship_awaiting_confirmation) {
            $institutionId = $application->studentProfile?->institution_id
                ?? $application->jobListing?->posted_by_institution_id;
            $officers = $institutionId === null
                ? collect()
                : User::query()->role(Role::Institute->value)->where('institution_id', $institutionId)->get();

            $this->notifier->send($officers, new PortalNotice(
                __('Internship needs confirmation'),
                __(':student accepted an internship for :job. Confirm the match before the hours count.', [
                    'student' => $student,
                    'job' => $job,
                ]),
                route('institute.approvals.internships', absolute: false),
                __('Review internships'),
            ));
        }
    }

    public function declined(JobApplication $application): void
    {
        $this->tellEmployer(
            $application,
            __('Offer declined'),
            __(':student declined the offer for :job.', [
                'student' => $this->studentName($application),
                'job' => $this->jobTitle($application),
            ]),
        );
    }

    public function left(JobApplication $application): void
    {
        $application->loadMissing(['studentProfile.user', 'studentProfile.institution', 'jobListing.employer.user']);
        $student = $this->studentName($application);
        $job = $this->jobTitle($application);
        $company = $this->company($application);
        $reason = is_string($application->rejection_reason) ? $application->rejection_reason : '';

        $this->tellStudent(
            $application,
            __('You left a job'),
            __('You left :job at :company. Those hours no longer count toward your weekly cap.', [
                'job' => $job,
                'company' => $company,
            ]),
        );

        $this->tellEmployer(
            $application,
            __('Student left the job'),
            __(':student left :job. :reason', [
                'student' => $student,
                'job' => $job,
                'reason' => $reason,
            ]),
        );

        $institutionId = $application->studentProfile?->institution_id;
        $officers = $institutionId === null || ! \Spatie\Permission\Models\Role::query()->where('name', Role::Institute->value)->exists()
            ? collect()
            : User::query()->role(Role::Institute->value)->where('institution_id', $institutionId)->get();

        $this->notifier->send($officers, new PortalNotice(
            __('Student left a job'),
            __(':student left :job at :company. :reason', [
                'student' => $student,
                'job' => $job,
                'company' => $company,
                'reason' => $reason,
            ]),
            route('institute.applications', absolute: false),
            __('Open applications'),
        ));
    }

    public function withdrawn(JobApplication $application): void
    {
        $this->tellEmployer(
            $application,
            __('Application withdrawn'),
            __(':student withdrew their application for :job.', [
                'student' => $this->studentName($application),
                'job' => $this->jobTitle($application),
            ]),
        );
    }

    public function internshipConfirmed(JobApplication $application): void
    {
        $job = $this->jobTitle($application);
        $company = $this->company($application);
        $student = $this->studentName($application);

        $this->tellStudent(
            $application,
            __('Internship confirmed'),
            __('The career office confirmed your internship for :job at :company.', ['job' => $job, 'company' => $company]),
        );
        $this->tellEmployer(
            $application,
            __('Internship confirmed'),
            __('The career office confirmed :student for :job.', ['student' => $student, 'job' => $job]),
        );
    }

    public function internshipRejected(JobApplication $application): void
    {
        $job = $this->jobTitle($application);
        $reason = is_string($application->rejection_reason) ? $application->rejection_reason : '';
        $student = $this->studentName($application);

        $this->tellStudent(
            $application,
            __('Internship not confirmed'),
            __('The career office did not confirm your internship for :job. :reason', ['job' => $job, 'reason' => $reason]),
        );
        $this->tellEmployer(
            $application,
            __('Internship not confirmed'),
            __('The career office did not confirm :student for :job. :reason', ['student' => $student, 'job' => $job, 'reason' => $reason]),
        );
    }

    protected function tellStudent(JobApplication $application, string $title, string $body): void
    {
        $application->loadMissing('studentProfile.user');
        $this->notifier->send($application->studentProfile?->user, new PortalNotice(
            $title,
            $body,
            route('student.applications', absolute: false),
            __('View your applications'),
        ));
    }

    protected function tellEmployer(JobApplication $application, string $title, string $body): void
    {
        $application->loadMissing('jobListing.employer.user');
        $this->notifier->send($application->jobListing?->employer?->user, new PortalNotice(
            $title,
            $body,
            route('employer.applications', absolute: false),
            __('Open applications'),
        ));
    }

    protected function jobTitle(JobApplication $application): string
    {
        $application->loadMissing('jobListing');

        return $application->jobListing?->title ?? __('a role');
    }

    protected function company(JobApplication $application): string
    {
        $application->loadMissing('jobListing.employer');
        $listing = $application->jobListing;

        return $listing?->company_name
            ?: $listing?->employer?->company_name
            ?: __('the employer');
    }

    protected function studentName(JobApplication $application): string
    {
        $application->loadMissing('studentProfile.user');

        return $application->studentProfile?->user?->name ?? __('A student');
    }

}
