<?php

namespace App\Livewire\Student;

use App\Actions\Student\ApplyToJob;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\JobListing;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Student\StudentCanApply;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Locked;
use Livewire\Component;

class JobShow extends Component
{
    use InteractsWithPortal;

    #[Locked]
    public string $hash;

    public function mount(string $hash, JobIdEncoder $encoder): void
    {
        if ($encoder->findPublished($hash) === null) {
            abort(404);
        }

        $this->hash = $hash;
    }

    public function apply(ApplyToJob $applyToJob, JobIdEncoder $encoder): void
    {
        $applyToJob->apply(Auth::user(), $this->resolveOpenListing($encoder));
    }

    public function render(JobIdEncoder $encoder)
    {
        $listing = $this->resolveOpenListing($encoder);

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

    protected function resolveOpenListing(JobIdEncoder $encoder): JobListing
    {
        $listing = $encoder->findPublished($this->hash);

        if ($listing === null) {
            abort(404);
        }

        return $listing;
    }
}
