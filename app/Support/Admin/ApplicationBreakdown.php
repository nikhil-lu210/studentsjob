<?php

namespace App\Support\Admin;

use App\Enums\ApplicationStatus;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Support\BusinessClock;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Database\Eloquent\Builder;

class ApplicationBreakdown
{
    /**
     * @param  Builder<JobApplication>  $applications
     * @return array{name: string, counts: list<array{key: string, label: string, value: int}>, current: list<array<string, mixed>>, upcoming: list<array<string, mixed>>}
     */
    public function stats(Builder $applications, string $name, bool $nameIsStudent, bool $includeInstitute = true, bool $includeJob = true): array
    {
        $raw = (clone $applications)
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $count = fn (ApplicationStatus $status): int => (int) ($raw[$status->value] ?? 0);

        return [
            'name' => $name,
            'counts' => [
                ['key' => 'applied', 'label' => __('Applied'), 'value' => (int) $raw->sum()],
                ['key' => 'pending', 'label' => __('Pending'), 'value' => $count(ApplicationStatus::Submitted) + $count(ApplicationStatus::Viewed)],
                ['key' => 'shortlisted', 'label' => __('Shortlisted'), 'value' => $count(ApplicationStatus::Shortlisted)],
                ['key' => 'offered', 'label' => __('Offered'), 'value' => $count(ApplicationStatus::Offered)],
                ['key' => 'accepted', 'label' => __('Accepted'), 'value' => $count(ApplicationStatus::Accepted)],
                ['key' => 'rejected', 'label' => __('Rejected'), 'value' => $count(ApplicationStatus::Rejected)],
                ['key' => 'declined', 'label' => __('Declined'), 'value' => $count(ApplicationStatus::Declined)],
                ['key' => 'withdrawn', 'label' => __('Withdrawn'), 'value' => $count(ApplicationStatus::Withdrawn)],
                ['key' => 'left', 'label' => __('Left'), 'value' => $count(ApplicationStatus::Left)],
            ],
            'current' => $this->placements(clone $applications, false, $nameIsStudent, $includeInstitute, $includeJob),
            'upcoming' => $this->placements(clone $applications, true, $nameIsStudent, $includeInstitute, $includeJob),
        ];
    }

    /**
     * @param  Builder<JobApplication>  $applications
     * @return array{title: string, rows: list<array<string, mixed>>}
     */
    public function list(Builder $applications, string $filter, bool $includeInstitute = true, bool $includeJob = true): array
    {
        $statuses = $this->filters()[$filter] ?? null;

        $rows = (clone $applications)
            ->with(['jobListing.employer', 'studentProfile.institution', 'studentProfile.user.institution'])
            ->when($statuses !== null, fn ($query) => $query->whereIn('status', $statuses))
            ->orderBy('created_at')
            ->orderBy('id')
            ->get()
            ->map(function (JobApplication $application) use ($includeInstitute, $includeJob): array {
                $listing = $application->jobListing;
                $student = $application->studentProfile;
                $institution = $includeInstitute ? ($student?->institution ?? $student?->user?->institution) : null;
                $when = $application->created_at?->timezone(config('app.business_timezone'));

                return [
                    'title' => $listing?->title ?? __('Job post'),
                    'jobUrl' => $this->jobUrl($listing),
                    'company' => $listing?->company_name ?: ($listing?->employer?->company_name ?: '—'),
                    'employerUrl' => $listing?->employer ? route('admin.employers.show', $listing->employer) : null,
                    'who' => $student?->user?->name,
                    'whoUrl' => $student ? route('admin.students.show', $student) : null,
                    'institute' => $institution?->name,
                    'instituteUrl' => $institution ? route('admin.institutes.show', $institution) : null,
                    'showJob' => $includeJob,
                    'appliedAt' => $when?->format('j M Y, H:i') ?? '—',
                ];
            })
            ->all();

        return [
            'title' => match ($filter) {
                'applied' => __('Applied'),
                'pending' => __('Pending'),
                'shortlisted' => __('Shortlisted'),
                'offered' => __('Offered'),
                'accepted' => __('Accepted'),
                'rejected' => __('Rejected'),
                'declined' => __('Declined'),
                'withdrawn' => __('Withdrawn'),
                'left' => __('Left'),
                default => __('Applications'),
            },
            'rows' => $rows,
        ];
    }

    /**
     * @return array<string, list<ApplicationStatus>|null>
     */
    public function filters(): array
    {
        return [
            'applied' => null,
            'pending' => [ApplicationStatus::Submitted, ApplicationStatus::Viewed],
            'shortlisted' => [ApplicationStatus::Shortlisted],
            'offered' => [ApplicationStatus::Offered],
            'accepted' => [ApplicationStatus::Accepted],
            'rejected' => [ApplicationStatus::Rejected],
            'declined' => [ApplicationStatus::Declined],
            'withdrawn' => [ApplicationStatus::Withdrawn],
            'left' => [ApplicationStatus::Left],
        ];
    }

    /**
     * @param  Builder<JobApplication>  $applications
     * @return list<array<string, mixed>>
     */
    protected function placements(Builder $applications, bool $upcomingOnly, bool $nameIsStudent, bool $includeInstitute = true, bool $includeJob = true): array
    {
        $today = BusinessClock::todayDateString();

        return $applications
            ->with(['jobListing.employer', 'studentProfile.institution', 'studentProfile.user.institution'])
            ->where('status', ApplicationStatus::Accepted)
            ->whereHas('jobListing', function ($query) use ($today): void {
                $query->where(function ($inner) use ($today): void {
                    $inner->whereNull('ends_on')->orWhereDate('ends_on', '>=', $today);
                });
            })
            ->orderBy('offer_starts_on')
            ->get()
            ->map(function (JobApplication $application) use ($today, $upcomingOnly, $nameIsStudent, $includeInstitute, $includeJob): ?array {
                $startsOn = $application->offer_starts_on?->toDateString();
                $upcoming = $startsOn !== null && $startsOn > $today;
                if ($upcoming !== $upcomingOnly) {
                    return null;
                }

                $listing = $application->jobListing;
                $student = $application->studentProfile;
                $institution = ($nameIsStudent || ! $includeInstitute) ? null : ($student?->institution ?? $student?->user?->institution);
                $note = null;

                if ($application->internship_awaiting_confirmation) {
                    $note = __('Accepted — awaiting Career Office confirmation');
                } elseif ($upcoming) {
                    $note = __('Starts :date', ['date' => $application->offer_starts_on->format('j M Y')]);
                } elseif ($startsOn !== null) {
                    $note = __('Since :date', ['date' => $application->offer_starts_on->format('j M Y')]);
                }

                return [
                    'title' => $nameIsStudent ? ($listing?->title ?? __('Placement')) : ($student?->user?->name ?? __('Student')),
                    'url' => $nameIsStudent ? $this->jobUrl($listing) : ($student ? route('admin.students.show', $student) : null),
                    'institute' => $institution?->name,
                    'instituteUrl' => $institution ? route('admin.institutes.show', $institution) : null,
                    'jobTitle' => ($nameIsStudent || ! $includeJob) ? null : $listing?->title,
                    'jobUrl' => ($nameIsStudent || ! $includeJob) ? null : $this->jobUrl($listing),
                    'company' => $listing?->company_name ?: ($listing?->employer?->company_name ?: '—'),
                    'detail' => trim(implode(' · ', array_filter([
                        $listing?->roleKindLabel(),
                        __(':hours hrs/wk', ['hours' => $application->hoursTowardCap()]),
                        $listing?->location,
                    ]))),
                    'note' => $note,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    protected function jobUrl(?JobListing $listing): ?string
    {
        if ($listing === null || ! $listing->exists) {
            return null;
        }

        return route('admin.jobs.show', app(JobIdEncoder::class)->encode($listing->id));
    }
}
