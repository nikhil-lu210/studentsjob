<?php

namespace App\Livewire\Employer;

use App\Enums\ApplicationStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\JobListingLifecycleStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\EmployerInstitution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Support\Admin\InstitutionCohortStats;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Overview extends Component
{
    use InteractsWithPortal;

    public function render()
    {
        $employer = Auth::user()?->employer;
        $listings = $employer
            ? $employer->jobListings()->latest()->get()
            : collect();

        $pendingCollaborationCount = $employer?->isApproved()
            ? $employer->collaborations()->where('status', EmployerInstitutionStatus::Pending)->count()
            : 0;

        $applications = $employer === null
            ? collect()
            : JobApplication::query()
                ->with(['jobListing:id,title,employer_id', 'studentProfile.user:id,name'])
                ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employer->id))
                ->latest()
                ->get();
        $chart = app(InstitutionCohortStats::class)->forApplications($applications);
        foreach ($chart['outcomes'] as $index => $item) {
            if ($item['key'] === ApplicationStatus::Submitted->value) {
                $chart['outcomes'][$index]['label'] = __('Submitted');
            }
        }
        foreach ($chart['lines'] as $index => $line) {
            if ($line['key'] === ApplicationStatus::Submitted->value) {
                $chart['lines'][$index]['label'] = __('Submitted');
            }
        }

        $jobCounts = collect(JobListingLifecycleStatus::cases())->map(fn (JobListingLifecycleStatus $status): array => [
            'label' => $status === JobListingLifecycleStatus::Published ? __('Active') : $status->label(),
            'value' => $listings->filter(fn (JobListing $listing): bool => $listing->lifecycle_status === $status)->count(),
            'url' => route('employer.jobs', ['filter' => $status->value]),
        ])->all();

        $collaborationCounts = $employer === null
            ? collect()
            : $employer->collaborations()->get(['status'])->countBy(fn (EmployerInstitution $row): string => $row->status?->value ?? '');

        return $this->portalView(
            'livewire.employer.overview',
            'overview',
            'Dashboard',
            'Dashboard Summary',
            [
                'employer' => $employer,
                'listings' => $listings,
                'publishedCount' => $listings->where('lifecycle_status', JobListingLifecycleStatus::Published)->count(),
                'draftCount' => $listings->where('lifecycle_status', JobListingLifecycleStatus::Draft)->count(),
                'pendingCollaborationCount' => $pendingCollaborationCount,
                'applicationStats' => $chart,
                'openApplicationCount' => $applications->filter(fn (JobApplication $application): bool => $application->status !== null && ! $application->status->isTerminal())->count(),
                'hiredCount' => $applications->filter(fn (JobApplication $application): bool => $application->status === ApplicationStatus::Accepted)->count(),
                'acceptedCampusCount' => (int) ($collaborationCounts[EmployerInstitutionStatus::Accepted->value] ?? 0),
                'jobCounts' => $jobCounts,
                'campusCounts' => [
                    ['label' => __('Accepted'), 'value' => (int) ($collaborationCounts[EmployerInstitutionStatus::Accepted->value] ?? 0)],
                    ['label' => __('Pending'), 'value' => (int) ($collaborationCounts[EmployerInstitutionStatus::Pending->value] ?? 0)],
                    ['label' => __('Rejected'), 'value' => (int) ($collaborationCounts[EmployerInstitutionStatus::Rejected->value] ?? 0)],
                    ['label' => __('Ended'), 'value' => (int) ($collaborationCounts[EmployerInstitutionStatus::Ended->value] ?? 0)],
                ],
                'recentApplications' => $applications->take(5)->map(fn (JobApplication $application): array => [
                    'student' => $application->studentProfile?->user?->name ?? __('Student'),
                    'job' => $application->jobListing?->title ?? __('Job'),
                    'status' => $application->status?->label() ?? '',
                    'updated' => $application->updated_at?->timezone(config('app.business_timezone'))->format('j M Y, H:i'),
                ])->all(),
            ],
            'Employer Portal',
        );
    }
}
