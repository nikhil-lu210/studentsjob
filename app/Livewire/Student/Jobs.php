<?php

namespace App\Livewire\Student;

use App\Enums\EmploymentType;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\JobListing;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Student\StudentCanApply;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Jobs extends Component
{
    use InteractsWithPortal;
    use WithPagination;

    public string $filter = 'all';

    public function mount(): void
    {
        $this->filter = (string) request()->query('filter', request()->query('section', request()->query('action', 'all')));
    }

    public function updatingFilter(): void
    {
        $this->resetPage();
    }

    public function render(JobIdEncoder $encoder)
    {
        $query = JobListing::query()
            ->openToStudents()
            ->visibleToStudentInstitution(Auth::user()?->institution_id)
            ->withinWorkAllowance(Auth::user())
            ->with('sector')
            ->orderByDesc('published_at');

        $query = match ($this->filter) {
            'part_time', 'part-time' => $query->where('employment_type', EmploymentType::PartTime),
            'full_time', 'full-time' => $query->where('employment_type', EmploymentType::FullTime),
            'internship' => $query->where('employment_type', EmploymentType::Internship),
            'sponsorship', 'visa' => $query->where('sponsorship_offered', true),
            default => $query,
        };

        $jobs = $query->paginate(10)->through(function (JobListing $job) use ($encoder) {
            $job->setAttribute('hash', $encoder->encode($job->id));

            return $job;
        });

        return $this->portalView(
            'livewire.student.jobs',
            'jobs',
            'Jobs',
            'Jobs Workspace',
            [
                'jobs' => $jobs,
                'studentProfile' => Auth::user()?->studentProfile,
                'canApply' => StudentCanApply::check(Auth::user()),
            ],
            'Student Portal',
        );
    }
}
