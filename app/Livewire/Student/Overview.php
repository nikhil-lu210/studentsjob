<?php

namespace App\Livewire\Student;

use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\JobListing;
use App\Support\Demo\DemoCatalog;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Student\StudentCanApply;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Overview extends Component
{
    use InteractsWithPortal;

    public function render(JobIdEncoder $encoder)
    {
        $jobs = JobListing::query()
            ->openToStudents()
            ->visibleToStudentInstitution(Auth::user()?->institution_id)
            ->withinWorkAllowance(Auth::user())
            ->with('sector')
            ->where('is_recommended', true)
            ->where('is_student_eligible', true)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get()
            ->map(function (JobListing $job) use ($encoder) {
                $job->setAttribute('hash', $encoder->encode($job->id));

                return $job;
            });

        return $this->portalView(
            'livewire.student.overview',
            'overview',
            'Overview',
            'Dashboard Summary',
            [
                'jobs' => $jobs,
                'applications' => collect(DemoCatalog::applications()),
                'studentProfile' => Auth::user()?->studentProfile,
                'canApply' => StudentCanApply::check(Auth::user()),
            ],
            'Student Portal',
        );
    }
}
