<?php

namespace App\Livewire\Employer;

use App\Actions\Employer\PublishJobListing;
use App\Actions\Employer\UnpublishJobListing;
use App\Enums\ApplicationStatus;
use App\Enums\JobListingLifecycleStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Support\BusinessClock;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Student\StudentStudySummary;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class Jobs extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public string $filter = 'all';

    public bool $statsOpen = false;

    public ?int $statsListingId = null;

    public bool $listOpen = false;

    public ?string $listFilter = null;

    public function mount(): void
    {
        $filter = (string) request()->query('filter', 'all');
        $this->filter = $filter === 'live' ? 'published' : $filter;
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function updatedStatsOpen(bool $open): void
    {
        if (! $open) {
            $this->statsListingId = null;
            $this->listOpen = false;
            $this->listFilter = null;
        }
    }

    public function updatedListOpen(bool $open): void
    {
        if (! $open) {
            $this->listFilter = null;
        }
    }

    public function openApplicationStats(int $listingId): void
    {
        $this->ownedListingById($listingId);
        $this->statsListingId = $listingId;
        $this->listOpen = false;
        $this->statsOpen = true;
    }

    public function openApplicationList(string $filter): void
    {
        if ($this->statsListingId === null || ! array_key_exists($filter, $this->listFilters())) {
            abort(404);
        }

        $this->listFilter = $filter;
        $this->listOpen = true;
    }

    public function publish(string $hash, JobIdEncoder $encoder, PublishJobListing $action): void
    {
        $listing = $this->ownedListing($hash, $encoder);
        $action->handle($listing, Auth::user());
        $this->toast(__('Listing published.'));
    }

    public function pause(string $hash, JobIdEncoder $encoder, UnpublishJobListing $action): void
    {
        $listing = $this->ownedListing($hash, $encoder);
        $action->handle($listing, Auth::user(), JobListingLifecycleStatus::Paused->value);
        $this->toast(__('Listing paused.'));
    }

    public function close(string $hash, JobIdEncoder $encoder, UnpublishJobListing $action): void
    {
        $listing = $this->ownedListing($hash, $encoder);
        $action->handle($listing, Auth::user(), JobListingLifecycleStatus::Closed->value);
        $this->toast(__('Listing closed.'));
    }

    public function render()
    {
        $employer = Auth::user()?->employer;
        $encoder = app(JobIdEncoder::class);

        $listings = JobListing::query()
            ->withHiredCount()
            ->withCount('applications')
            ->with(['sector'])
            ->when($employer === null, fn ($q) => $q->whereRaw('1 = 0'))
            ->when($employer !== null, fn ($q) => $q->where('employer_id', $employer->id))
            ->when($this->filter !== 'all', function ($q): void {
                $status = JobListingLifecycleStatus::tryFrom($this->filter);
                if ($status !== null) {
                    $q->where('lifecycle_status', $status);
                }
            })
            ->when(trim($this->search) !== '', function ($q): void {
                $like = '%'.trim($this->search).'%';
                $q->where(function ($inner) use ($like): void {
                    $inner->where('title', 'like', $like)
                        ->orWhere('location', 'like', $like)
                        ->orWhere('company_name', 'like', $like);
                });
            })
            ->latest()
            ->paginate($this->perPage);

        return $this->portalView(
            'livewire.employer.jobs',
            'jobs',
            'Vacancies',
            'All Openings',
            [
                'employer' => $employer,
                'listings' => $listings,
                'encoder' => $encoder,
                'applicationStats' => $this->applicationStats(),
                'applicationList' => $this->applicationList(),
            ],
            'Employer Portal',
        );
    }

    protected function ownedListing(string $hash, JobIdEncoder $encoder): JobListing
    {
        $id = $encoder->decode($hash);

        if ($id === null) {
            abort(404);
        }

        $listing = JobListing::query()->findOrFail($id);
        Gate::authorize('update', $listing);

        return $listing;
    }

    protected function ownedListingById(int $id): JobListing
    {
        $employerId = Auth::user()?->employer?->id;
        $listing = JobListing::query()->where('employer_id', $employerId)->find($id);

        if ($listing === null) {
            abort(404);
        }

        return $listing;
    }

    /**
     * @return array<string, list<ApplicationStatus>|null>
     */
    protected function listFilters(): array
    {
        return [
            'applied' => null,
            'pending' => [ApplicationStatus::Submitted, ApplicationStatus::Viewed],
            'shortlisted' => [ApplicationStatus::Shortlisted],
            'offered' => [ApplicationStatus::Offered],
            'accepted' => [ApplicationStatus::Accepted],
            'rejected' => [ApplicationStatus::Rejected],
            'declined' => [ApplicationStatus::Declined],
            'withdrawn' => [ApplicationStatus::Withdrawn],
            'left' => [ApplicationStatus::Left],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function applicationStats(): ?array
    {
        if ($this->statsListingId === null) {
            return null;
        }

        $listing = $this->ownedListingById($this->statsListingId);
        $raw = JobApplication::query()
            ->where('job_listing_id', $listing->id)
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');
        $count = fn (ApplicationStatus $status): int => (int) ($raw[$status->value] ?? 0);
        $today = BusinessClock::todayDateString();

        $placements = JobApplication::query()
            ->where('job_listing_id', $listing->id)
            ->where('status', ApplicationStatus::Accepted)
            ->whereHas('jobListing', function ($query) use ($today): void {
                $query->where(function ($inner) use ($today): void {
                    $inner->whereNull('ends_on')->orWhereDate('ends_on', '>=', $today);
                });
            })
            ->with(['studentProfile.user', 'jobListing'])
            ->orderBy('offer_starts_on')
            ->get()
            ->map(function (JobApplication $application) use ($today): array {
                $startsOn = $application->offer_starts_on?->toDateString();

                return [
                    'upcoming' => $startsOn !== null && $startsOn > $today,
                    'name' => $application->studentProfile?->user?->name ?? __('Student'),
                    'profileUrl' => $application->studentProfile
                        ? route('employer.candidates.show', $application->studentProfile)
                        : null,
                    'detail' => trim(implode(' · ', array_filter([
                        $application->jobListing?->roleKindLabel(),
                        __(':hours hrs/wk', ['hours' => $application->jobListing?->scheduled_hours_per_week ?? 0]),
                    ]))),
                    'when' => $application->offer_starts_on?->format('j M Y'),
                ];
            });

        return [
            'name' => $listing->title,
            'intro' => __('Applications to this role.'),
            'counts' => [
                ['key' => 'applied', 'label' => __('Applied'), 'value' => (int) $raw->sum()],
                ['key' => 'pending', 'label' => __('Pending'), 'value' => $count(ApplicationStatus::Submitted) + $count(ApplicationStatus::Viewed)],
                ['key' => 'shortlisted', 'label' => __('Shortlisted'), 'value' => $count(ApplicationStatus::Shortlisted)],
                ['key' => 'offered', 'label' => __('Offered'), 'value' => $count(ApplicationStatus::Offered)],
                ['key' => 'accepted', 'label' => __('Accepted'), 'value' => $count(ApplicationStatus::Accepted)],
                ['key' => 'rejected', 'label' => __('Rejected'), 'value' => $count(ApplicationStatus::Rejected)],
                ['key' => 'declined', 'label' => __('Declined'), 'value' => $count(ApplicationStatus::Declined)],
                ['key' => 'withdrawn', 'label' => __('Withdrawn'), 'value' => $count(ApplicationStatus::Withdrawn)],
                ['key' => 'left', 'label' => __('Left'), 'value' => $count(ApplicationStatus::Left)],
            ],
            'current' => $placements->where('upcoming', false)->map(fn (array $row) => array_diff_key($row, ['upcoming' => true]))->values()->all(),
            'upcoming' => $placements->where('upcoming', true)->map(fn (array $row) => array_diff_key($row, ['upcoming' => true]))->values()->all(),
        ];
    }

    /**
     * @return array{title: string, rows: list<array<string, mixed>>}|null
     */
    protected function applicationList(): ?array
    {
        if (! $this->listOpen || $this->listFilter === null || $this->statsListingId === null) {
            return null;
        }

        $filters = $this->listFilters();
        if (! array_key_exists($this->listFilter, $filters)) {
            return null;
        }

        $listing = $this->ownedListingById($this->statsListingId);
        $statuses = $filters[$this->listFilter];

        $summary = app(StudentStudySummary::class);
        $rows = JobApplication::query()
            ->where('job_listing_id', $listing->id)
            ->when($statuses !== null, fn ($query) => $query->whereIn('status', $statuses))
            ->with(['studentProfile.user.roles', 'studentProfile.program', 'studentProfile.institution', 'studentProfile.academicSession'])
            ->orderBy('created_at')
            ->orderBy('id')
            ->get()
            ->map(function (JobApplication $application) use ($summary): array {
                $user = $application->studentProfile?->user;
                $study = $summary->forProfile($application->studentProfile);

                return [
                    'name' => $user?->name ?? __('Student'),
                    'initials' => $user?->initials() ?? '?',
                    'profileUrl' => $application->studentProfile
                        ? route('employer.candidates.show', $application->studentProfile)
                        : null,
                    'institution' => $study['institution'],
                    'institutionUrl' => $study['institutionUrl'],
                    'programme' => $study['programme'],
                    'semester' => $study['semester'],
                    'hours' => $study['hours'],
                    'appliedAt' => $application->created_at?->timezone(config('app.business_timezone'))->format('j M Y, H:i') ?? '—',
                ];
            })
            ->all();

        $title = match ($this->listFilter) {
            'pending' => __('Pending'),
            'shortlisted' => __('Shortlisted'),
            'offered' => __('Offered'),
            'accepted' => __('Accepted'),
            'rejected' => __('Rejected'),
            'declined' => __('Declined'),
            'withdrawn' => __('Withdrawn'),
            'left' => __('Left'),
            default => __('Applied'),
        };

        return ['title' => $title, 'rows' => $rows];
    }
}
