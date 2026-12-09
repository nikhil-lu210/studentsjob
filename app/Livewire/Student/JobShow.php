<?php

namespace App\Livewire\Student;

use App\Actions\Student\ApplyToJob;
use App\Actions\Student\EvaluateListingCompliance;
use App\Actions\Student\ReportJobListing;
use App\Enums\ComplianceDecisionContext;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\JobListing;
use App\Models\JobListingReport;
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

    public string $reportReason = '';

    public bool $reportOpen = false;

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

    public function submitReport(ReportJobListing $report, JobIdEncoder $encoder): void
    {
        $report->handle($this->resolveOpenListing($encoder), Auth::user(), $this->reportReason);
        $this->reportReason = '';
        $this->reportOpen = false;
        $this->toast(__('Thanks — the Career Office can review this listing.'));
    }

    public function render(JobIdEncoder $encoder, EvaluateListingCompliance $evaluate)
    {
        $listing = $this->resolveOpenListing($encoder);
        $alreadyReported = Auth::user()
            ? JobListingReport::query()
                ->where('job_listing_id', $listing->id)
                ->where('user_id', Auth::id())
                ->exists()
            : false;

        $compliance = null;
        if (Auth::user()?->studentProfile !== null) {
            $compliance = $evaluate->handle(
                Auth::user(),
                $listing,
                ComplianceDecisionContext::View,
                persist: true,
            );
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
                'alreadyReported' => $alreadyReported,
                'compliance' => $compliance,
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
