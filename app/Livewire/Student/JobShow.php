<?php

namespace App\Livewire\Student;

use App\Actions\Student\ApplyToJob;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Support\Demo\DemoCatalog;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Student\StudentCanApply;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class JobShow extends Component
{
    use InteractsWithPortal;

    public string $hash;

    /** @var array<string, mixed> */
    public array $job = [];

    public function mount(string $hash, JobIdEncoder $encoder): void
    {
        $job = $encoder->findJob($hash);

        if ($job === null) {
            abort(404);
        }

        $this->hash = $hash;
        $this->job = $job;
    }

    public function apply(ApplyToJob $applyToJob): void
    {
        $applyToJob->apply(Auth::user(), (string) $this->job['id']);
        $this->toast(__('Application submitted.'));
    }

    public function render()
    {
        $applications = collect(DemoCatalog::applications());
        $hasApplied = $applications->contains(fn ($app) => $app['role'] === ($this->job['title'] ?? null));

        return $this->portalView(
            'livewire.student.job-show',
            'jobs',
            'Jobs',
            (string) ($this->job['title'] ?? 'Job detail'),
            [
                'hasApplied' => $hasApplied,
                'studentProfile' => Auth::user()?->studentProfile,
                'canApply' => StudentCanApply::check(Auth::user()),
                'jobHash' => $this->hash,
            ],
            'Student Portal',
        );
    }
}
