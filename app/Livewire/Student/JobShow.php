<?php

namespace App\Livewire\Student;

use App\Actions\Student\AcceptOffer;
use App\Actions\Student\ApplyToJob;
use App\Actions\Student\DeclineOffer;
use App\Actions\Student\EvaluateListingCompliance;
use App\Actions\Student\LeaveJob;
use App\Actions\Student\ReportJobListing;
use App\Actions\Student\WithdrawApplication;
use App\Enums\ComplianceDecisionContext;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\JobApplication;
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

    public string $note = '';

    public string $reportReason = '';

    public bool $reportOpen = false;

    public bool $progressOpen = false;

    public bool $leaving = false;

    public string $leaveReason = '';

    public function mount(string $hash, JobIdEncoder $encoder): void
    {
        if ($this->listingForVisitor($encoder, $hash) === null) {
            abort(404);
        }

        $this->hash = $hash;
    }

    public function accept(int $id, AcceptOffer $action): void
    {
        $application = $this->ownApplication($id);
        $action->handle(Auth::user(), $application);
        $this->toast(__('Offer accepted. You are hired for this role.'));
    }

    public function decline(int $id, DeclineOffer $action): void
    {
        $application = $this->ownApplication($id);
        $action->handle(Auth::user(), $application);
        $this->toast(__('Offer declined.'));
    }

    public function withdraw(int $id, WithdrawApplication $action): void
    {
        $application = $this->ownApplication($id);
        $action->handle(Auth::user(), $application);
        $this->toast(__('Application withdrawn.'));
    }

    public function startLeaving(): void
    {
        $this->leaving = true;
        $this->leaveReason = '';
        $this->resetValidation();
    }

    public function cancelLeaving(): void
    {
        $this->leaving = false;
        $this->leaveReason = '';
        $this->resetValidation();
    }

    public function leave(int $id, LeaveJob $action): void
    {
        $application = $this->ownApplication($id);
        $action->handle(Auth::user(), $application, $this->leaveReason);
        $this->leaving = false;
        $this->leaveReason = '';
        $this->toast(__('You left this job. Those hours no longer count toward your weekly cap.'));
    }

    public function apply(ApplyToJob $applyToJob, JobIdEncoder $encoder): void
    {
        $applyToJob->apply(Auth::user(), $this->resolveOpenListing($encoder), $this->note);
        $this->note = '';
        $this->toast(__('Application submitted.'));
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
        $listing = $this->listingForVisitor($encoder);
        $listing?->loadMissing(['skills.skill']);
        $profile = Auth::user()?->studentProfile;
        $existing = null;
        if ($profile !== null) {
            $existing = JobApplication::query()
                ->where('student_profile_id', $profile->id)
                ->where('job_listing_id', $listing->id)
                ->first();
        }

        $alreadyReported = Auth::user()
            ? JobListingReport::query()
                ->where('job_listing_id', $listing->id)
                ->where('user_id', Auth::id())
                ->exists()
            : false;

        $compliance = null;
        if ($profile !== null) {
            $compliance = $evaluate->handle(
                Auth::user(),
                $listing,
                ComplianceDecisionContext::View,
                persist: false,
            );
        }

        return $this->portalView(
            'livewire.student.job-show',
            'jobs',
            'Jobs',
            (string) $listing->title,
            [
                'job' => $listing,
                'studentProfile' => $profile,
                'canApply' => StudentCanApply::check(Auth::user()),
                'existingApplication' => $existing,
                'jobHash' => $this->hash,
                'alreadyReported' => $alreadyReported,
                'compliance' => $compliance,
            ],
            'Student Portal',
        );
    }

    protected function ownApplication(int $id): JobApplication
    {
        $profileId = Auth::user()?->studentProfile?->id;

        return JobApplication::query()
            ->whereKey($id)
            ->where('student_profile_id', $profileId ?? 0)
            ->firstOrFail();
    }

    protected function listingForVisitor(JobIdEncoder $encoder, ?string $hash = null): ?JobListing
    {
        $hash = $hash ?? $this->hash;
        $open = $encoder->findForStudentVisit($hash);

        if ($open !== null) {
            return $open;
        }

        $listing = $encoder->findAny($hash);
        $profileId = Auth::user()?->studentProfile?->id;

        if ($listing === null || $profileId === null) {
            return null;
        }

        $applied = JobApplication::query()
            ->where('student_profile_id', $profileId)
            ->where('job_listing_id', $listing->id)
            ->exists();

        return $applied ? $listing->loadMissing('sector') : null;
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
