<?php

namespace App\Livewire\Student;

use App\Actions\Student\ApplyToJob;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Support\Demo\DemoCatalog;
use App\Support\Student\StudentCanApply;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Overview extends Component
{
    use InteractsWithPortal;

    public string $filter = 'all';

    public bool $drawerOpen = false;

    public bool $modalOpen = false;

    public ?string $selectedId = null;

    public function mount(): void
    {
        $this->filter = (string) request()->query('filter', request()->query('section', request()->query('action', 'all')));

        if (in_array($this->filter, ['create', 'onboard'], true)) {
            $this->modalOpen = true;
        }
    }

    public function openDrawer(?string $id = null): void
    {
        $this->selectedId = $id;
        $this->drawerOpen = true;
    }

    public function openModal(): void
    {
        $this->modalOpen = true;
    }

    public function apply(string $jobId, ApplyToJob $applyToJob): void
    {
        $applyToJob->apply(Auth::user(), $jobId);
        $this->toast(__('Application submitted.'));
    }

    public function render()
    {
        return $this->portalView(
            'livewire.student.overview',
            'overview',
            'Overview',
            'Dashboard Summary',
            [
                'jobs' => collect(DemoCatalog::jobs()),
                'applications' => collect(DemoCatalog::applications()),
                'candidates' => collect(DemoCatalog::candidates()),
                'employers' => collect(DemoCatalog::employers()),
                'institutes' => collect(DemoCatalog::institutes()),
                'students' => collect(DemoCatalog::students()),
                'auditLogs' => collect(DemoCatalog::auditLogs()),
                'studentProfile' => Auth::user()?->studentProfile,
                'canApply' => StudentCanApply::check(Auth::user()),
            ],
            'Student Portal',
        );
    }
}
