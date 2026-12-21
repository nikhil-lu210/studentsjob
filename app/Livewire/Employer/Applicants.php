<?php

namespace App\Livewire\Employer;

use App\Actions\Employer\MakeOffer;
use App\Actions\Employer\MarkApplicationViewed;
use App\Actions\Employer\PublishJobListing;
use App\Actions\Employer\RejectApplication;
use App\Actions\Employer\ShortlistApplication;
use App\Actions\Employer\UnpublishJobListing;
use App\Enums\ApplicationStatus;
use App\Enums\JobListingLifecycleStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Support\Applications\ApplicationDecisionBrief;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Jobs\JobRecommendationScorer;
use App\Support\Jobs\VacancyApplicantRanker;
use App\Support\Student\StudentStudySummary;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Applicants extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    #[Locked]
    public string $hash;

    public string $filter = 'all';

    public bool $drawerOpen = false;

    public ?int $selectedId = null;

    public string $rejectTemplate = 'role_filled';

    public string $rejectNote = '';

    public int $offerHours = 10;

    public string $offerStartsOn = '';

    public function mount(string $hash, JobIdEncoder $encoder): void
    {
        $this->assertOwnedListing($encoder, $hash);
        $this->hash = $hash;
        $this->offerStartsOn = now()->addWeek()->toDateString();
        $this->filter = (string) request()->query('filter', 'all');
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function publish(PublishJobListing $action): void
    {
        $action->handle($this->assertOwnedListing(app(JobIdEncoder::class), $this->hash), Auth::user());
        $this->toast(__('Listing published.'));
    }

    public function pause(UnpublishJobListing $action): void
    {
        $action->handle($this->assertOwnedListing(app(JobIdEncoder::class), $this->hash), Auth::user(), JobListingLifecycleStatus::Paused->value);
        $this->toast(__('Listing paused. Students can no longer open it.'));
    }

    public function close(UnpublishJobListing $action): void
    {
        $action->handle($this->assertOwnedListing(app(JobIdEncoder::class), $this->hash), Auth::user(), JobListingLifecycleStatus::Closed->value);
        $this->toast(__('Listing closed. Students can no longer open it.'));
    }

    public function openSummary(int $id, MarkApplicationViewed $markViewed, JobIdEncoder $encoder): void
    {
        $application = $this->findOwnedApplication($id, $encoder);
        $markViewed->handle(Auth::user(), $application);
        $this->selectedId = $application->id;
        $this->drawerOpen = true;
        $this->offerHours = (int) ($application->jobListing?->scheduled_hours_per_week ?? 10);
    }

    public function shortlist(int $id, ShortlistApplication $action, JobIdEncoder $encoder): void
    {
        $action->handle(Auth::user(), $this->findOwnedApplication($id, $encoder));
        $this->toast(__('Applicant shortlisted.'));
    }

    public function reject(int $id, RejectApplication $action, JobIdEncoder $encoder): void
    {
        $application = $this->findOwnedApplication($id, $encoder);
        $releasingHire = $application->status === ApplicationStatus::Accepted;
        $action->handle(Auth::user(), $application, $this->rejectTemplate, $this->rejectNote);
        $this->drawerOpen = false;
        $this->rejectNote = '';
        $this->toast($releasingHire
            ? __('Hire removed. Students can apply again while this role stays published.')
            : __('Applicant rejected.'));
    }

    public function offer(int $id, MakeOffer $action, JobIdEncoder $encoder): void
    {
        $action->handle(Auth::user(), $this->findOwnedApplication($id, $encoder), $this->offerHours, $this->offerStartsOn);
        $this->drawerOpen = false;
        $this->toast(__('Offer sent.'));
    }

    public function render(JobIdEncoder $encoder)
    {
        $listing = $this->assertOwnedListing($encoder, $this->hash);

        $applications = JobApplication::query()
            ->with([
                'studentProfile.user.roles',
                'studentProfile.program',
                'studentProfile.institution',
                'studentProfile.academicSession',
                'studentProfile.skills',
                'studentProfile.preferredSectors',
                'studentProfile.preferredEmploymentTypes',
                'jobListing',
            ])
            ->where('job_listing_id', $listing->id)
            ->when($this->filter !== 'all', function ($q): void {
                $status = ApplicationStatus::tryFrom($this->filter);
                if ($status !== null) {
                    $q->where('status', $status);
                }
            })
            ->when(trim($this->search) !== '', function ($q): void {
                $like = '%'.trim($this->search).'%';
                $q->whereHas('studentProfile.user', function ($user) use ($like): void {
                    $user->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like);
                });
            })
            ->orderBy('id')
            ->get();

        $ranked = app(VacancyApplicantRanker::class)->rank($listing, $applications);
        $applicants = $this->paginateCollection($ranked['eligible']);
        $ineligibleApplicants = $ranked['ineligible'];

        $summary = app(StudentStudySummary::class);
        $applicants->getCollection()->each(function (JobApplication $application) use ($summary): void {
            $application->setAttribute('study', $summary->forProfile($application->studentProfile));
        });
        $ineligibleApplicants->each(function (JobApplication $application) use ($summary): void {
            $application->setAttribute('study', $summary->forProfile($application->studentProfile));
        });

        $selected = $this->selectedId !== null
            ? JobApplication::query()
                ->with(['studentProfile.user', 'studentProfile.program', 'studentProfile.institution', 'studentProfile.academicSession', 'studentProfile.experiences', 'jobListing'])
                ->where('job_listing_id', $listing->id)
                ->find($this->selectedId)
            : null;

        if ($selected) {
            $selected->setAttribute('study', $summary->forProfile($selected->studentProfile));
        }

        return $this->portalView(
            'livewire.employer.applicants',
            'jobs',
            'Vacancies',
            (string) $listing->title,
            [
                'listing' => $listing->loadMissing(['sector', 'skills.skill']),
                'stats' => $this->stats($listing),
                'applicants' => $applicants,
                'ineligibleApplicants' => $ineligibleApplicants,
                'skillsPercent' => (int) round(app(JobRecommendationScorer::class)->skillsWeight() * 100),
                'preferencesPercent' => (int) round(app(JobRecommendationScorer::class)->preferencesWeight() * 100),
                'selected' => $selected,
                'brief' => $selected ? app(ApplicationDecisionBrief::class)->for($selected, hideRooms: true) : null,
                'rejectTemplates' => (array) config('student_applications.reject_templates', []),
                'statuses' => ApplicationStatus::cases(),
            ],
            'Employer Portal',
        );
    }

    /**
     * @return array{applications: int, shortlisted: int, offered: int, accepted: int}
     */
    protected function stats(JobListing $listing): array
    {
        $raw = JobApplication::query()
            ->where('job_listing_id', $listing->id)
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');
        $count = fn (ApplicationStatus $status): int => (int) ($raw[$status->value] ?? 0);

        return [
            'applications' => (int) $raw->sum(),
            'shortlisted' => $count(ApplicationStatus::Shortlisted),
            'offered' => $count(ApplicationStatus::Offered),
            'accepted' => $count(ApplicationStatus::Accepted),
        ];
    }

    protected function assertOwnedListing(JobIdEncoder $encoder, string $hash): JobListing
    {
        $listing = $encoder->findAny($hash) ?? abort(404);
        $employer = Auth::user()?->employer;
        if ($employer === null || $listing->employer_id !== $employer->id) {
            abort(403);
        }

        return $listing;
    }

    protected function findOwnedApplication(int $id, JobIdEncoder $encoder): JobApplication
    {
        $listing = $this->assertOwnedListing($encoder, $this->hash);
        $application = JobApplication::query()
            ->with(['jobListing', 'studentProfile.user'])
            ->where('job_listing_id', $listing->id)
            ->findOrFail($id);

        return $application;
    }
}
