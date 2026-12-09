<?php

namespace App\Livewire\Student;

use App\Actions\Student\ApplyToJob;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\JobListing;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Student\StudentCanApply;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class JobShow extends Component
{
    use InteractsWithPortal;

    public string $hash;

    public int $jobListingId;

    public function mount(string $hash, JobIdEncoder $encoder): void
    {
        $listing = $encoder->findPublished($hash);

        if ($listing === null) {
            abort(404);
        }

        $this->hash = $hash;
        $this->jobListingId = $listing->id;
    }

    public function apply(ApplyToJob $applyToJob): void
    {
        $listing = JobListing::query()->with('sector')->findOrFail($this->jobListingId);

        $applyToJob->apply(Auth::user(), $listing);
    }

    public function render()
    {
        $listing = JobListing::query()
            ->with('sector')
            ->findOrFail($this->jobListingId);

        if (! $listing->isCurrentlyPublished()) {
            abort(404);
        }

        return $this->portalView(
            'livewire.student.job-show',
            'jobs',
            'Jobs',
            (string) $listing->title,
            [
                'job' => $listing,
                'studentProfile' => Auth::user()?->studentProfile,
                'canApply' => StudentCanApply::check(Auth::user()),
                'applicationsLive' => (bool) config('student_applications.live'),
                'jobHash' => $this->hash,
            ],
            'Student Portal',
        );
    }
}
