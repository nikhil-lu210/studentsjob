<?php

namespace App\Livewire\Student;

use App\Livewire\Concerns\InteractsWithPortal;
use App\Support\Demo\DemoCatalog;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Student\StudentCanApply;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Jobs extends Component
{
    use InteractsWithPortal;

    public string $filter = 'all';

    public function mount(): void
    {
        $this->filter = (string) request()->query('filter', request()->query('section', request()->query('action', 'all')));
    }

    public function render(JobIdEncoder $encoder)
    {
        $jobs = collect(DemoCatalog::jobs())->map(function (array $job) use ($encoder) {
            $job['hash'] = $encoder->encode($job['id']);

            return $job;
        });

        return $this->portalView(
            'livewire.student.jobs',
            'jobs',
            'Jobs',
            'Jobs Workspace',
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
