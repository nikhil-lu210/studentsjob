<?php

namespace App\Livewire\Student;

use App\Enums\ApplicationStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Support\Admin\InstitutionCohortStats;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Jobs\JobSkills;
use App\Support\Student\StudentCanApply;
use App\Support\Student\StudentWorkAllowance;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Overview extends Component
{
    use InteractsWithPortal;

    public function render(JobIdEncoder $encoder, StudentWorkAllowance $allowance, InstitutionCohortStats $stats)
    {
        $user = Auth::user();
        $profile = $user?->studentProfile;
        $applications = $profile === null
            ? collect()
            : $profile->jobApplications()->with('jobListing')->latest()->get();

        $chart = $stats->forApplications($applications);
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

        $hours = $allowance->resolve($user);
        $openOffers = $applications->filter(fn (JobApplication $application): bool => $application->status === ApplicationStatus::Offered)->count();
        $active = $applications->filter(fn (JobApplication $application): bool => $application->status !== null && ! $application->status->isTerminal())->count();

        $jobs = JobSkills::rankByPreferred(
            JobListing::query()
                ->openToStudents()
                ->visibleToStudentInstitution($user?->campusId())
                ->withinWorkAllowance($user)
                ->with('sector')
                ->where('is_recommended', true)
                ->where('is_student_eligible', true),
            $profile,
        )
            ->limit(3)
            ->get()
            ->map(function (JobListing $job) use ($encoder) {
                $job->setAttribute('hash', $encoder->encode($job->id));

                return $job;
            });

        $eligibleCount = JobListing::query()
            ->openToStudents()
            ->visibleToStudentInstitution($user?->campusId())
            ->withinWorkAllowance($user)
            ->count();

        return $this->portalView(
            'livewire.student.overview',
            'overview',
            'Dashboard',
            'Dashboard',
            [
                'jobs' => $jobs,
                'recentApplications' => $applications->take(5)->map(function (JobApplication $application) use ($encoder): array {
                    $listing = $application->jobListing;

                    return [
                        'title' => $listing?->title ?? __('Job'),
                        'company' => $listing?->company_name ?? $listing?->employer?->company_name,
                        'status' => $application->status?->label() ?? '',
                        'updated' => $application->updated_at?->timezone(config('app.business_timezone'))->format('j M Y, H:i'),
                        'url' => $listing === null ? route('student.applications') : route('student.jobs.show', ['hash' => $encoder->encode($listing->id)]),
                    ];
                })->all(),
                'applicationStats' => $chart,
                'activeApplicationCount' => $active,
                'openOfferCount' => $openOffers,
                'eligibleCount' => $eligibleCount,
                'hoursLabel' => $hours['unlimited'] ? __('No weekly cap') : __(':hours h/wk', ['hours' => $hours['max_hours']]),
                'hoursHint' => $hours['unlimited'] ? __('Alumni') : __('Your weekly hour limit'),
                'studentProfile' => $profile,
                'canApply' => StudentCanApply::check($user),
                'campusName' => $profile?->institution?->name ?? $user?->institution?->name,
            ],
            'Student Portal',
        );
    }
}
