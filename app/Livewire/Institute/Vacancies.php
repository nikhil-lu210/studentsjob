<?php

namespace App\Livewire\Institute;

use App\Actions\Employer\UnpublishJobListing;
use App\Enums\ApplicationStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\JobListingLifecycleStatus;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Support\BusinessClock;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class Vacancies extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;
    use WithSearchableTable;

    public string $filter = 'published';

    public string $source = 'all';

    public bool $statsOpen = false;

    public ?int $statsListingId = null;

    public bool $listOpen = false;

    public ?string $listFilter = null;

    public function mount(): void
    {
        $this->filter = (string) request()->query('filter', 'published');
        $this->source = request()->query('source') === 'office' ? 'office' : 'all';
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function updatedSource(): void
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
        $listing = $this->visibleListing($listingId);

        if ($listing === null) {
            abort(404);
        }

        $this->statsListingId = $listing->id;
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

    public function unpublish(string $hash, JobIdEncoder $encoder, UnpublishJobListing $action): void
    {
        $id = $encoder->decode($hash);

        if ($id === null) {
            abort(404);
        }

        $listing = JobListing::query()->findOrFail($id);
        Gate::authorize('unpublish', $listing);

        $action->handle($listing, Auth::user(), JobListingLifecycleStatus::Paused->value);
        $this->toast(__('Listing unpublished.'));
    }

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;
        $user = Auth::user();
        $encoder = app(JobIdEncoder::class);

        $listings = JobListing::query()
            ->with(['employer', 'sector', 'creator'])
            ->withHiredCount()
            ->when($institutionId !== null, function ($query) use ($institutionId): void {
                $query->withCount([
                    'applications',
                    'applications as institution_applications_count' => fn ($applications) => $applications->whereHas(
                        'studentProfile',
                        fn ($profile) => $profile->forInstitution($institutionId),
                    ),
                ]);
            })
            ->when($institutionId === null, fn ($q) => $q->whereRaw('1 = 0'))
            ->when($institutionId !== null, function ($q) use ($institutionId): void {
                $q->where(function ($inner) use ($institutionId): void {
                    $inner->where('posted_by_institution_id', $institutionId)
                        ->orWhereHas('employer.collaborations', function ($collab) use ($institutionId): void {
                            $collab->where('institution_id', $institutionId)
                                ->where('status', EmployerInstitutionStatus::Accepted);
                        });
                });
            })
            ->when($this->source === 'office' && $institutionId !== null, function ($q) use ($institutionId): void {
                $q->where('posted_by_institution_id', $institutionId);
            })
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
                        ->orWhere('company_name', 'like', $like)
                        ->orWhere('location', 'like', $like)
                        ->orWhereHas('employer', fn ($employer) => $employer->where('company_name', 'like', $like))
                        ->orWhereHas('sector', fn ($sector) => $sector->where('name', 'like', $like));
                });
            })
            ->latest()
            ->paginate($this->perPage);

        return $this->portalView(
            'livewire.institute.vacancies',
            'vacancies',
            'Vacancies',
            'Listings',
            [
                'listings' => $listings,
                'encoder' => $encoder,
                'canManage' => fn (JobListing $listing): bool => $user !== null && Gate::forUser($user)->allows('update', $listing),
                'canUnpublish' => fn (JobListing $listing): bool => $user !== null && Gate::forUser($user)->allows('unpublish', $listing),
                'showUnregistered' => fn (JobListing $listing): bool => $user !== null && Gate::forUser($user)->allows('seeUnregisteredCompany', $listing),
                'applicationStats' => $this->applicationStats($institutionId),
                'applicationList' => $this->applicationList($institutionId),
            ],
            'Career Office',
        );
    }

    /**
     * @return array{
     *     name: string,
     *     intro: string,
     *     counts: list<array{key: string, label: string, value: int}>,
     *     current: list<array{name: string, profileUrl: string|null, title: string, jobUrl: string|null, detail: string, joined: string|null, note: string|null}>,
     *     upcoming: list<array{name: string, profileUrl: string|null, title: string, jobUrl: string|null, detail: string, joined: string|null, note: string|null}>
     * }|null
     */
    private function applicationStats(?int $institutionId): ?array
    {
        if (! $this->statsOpen || $this->statsListingId === null || $institutionId === null) {
            return null;
        }

        $listing = $this->visibleListing($this->statsListingId, $institutionId);

        if ($listing === null) {
            return null;
        }

        $applications = $this->institutionApplications($listing, $institutionId);
        $raw = (clone $applications)
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $count = function (ApplicationStatus $status) use ($raw): int {
            return (int) ($raw[$status->value] ?? 0);
        };

        $ours = (int) $raw->sum();
        $total = JobApplication::query()->where('job_listing_id', $listing->id)->count();

        $counts = [
            ['key' => 'applied', 'label' => __('Applied'), 'value' => $ours],
            ['key' => 'pending', 'label' => __('Pending'), 'value' => $count(ApplicationStatus::Submitted) + $count(ApplicationStatus::Viewed)],
            ['key' => 'shortlisted', 'label' => __('Shortlisted'), 'value' => $count(ApplicationStatus::Shortlisted)],
            ['key' => 'offered', 'label' => __('Offered'), 'value' => $count(ApplicationStatus::Offered)],
            ['key' => 'accepted', 'label' => __('Accepted'), 'value' => $count(ApplicationStatus::Accepted)],
            ['key' => 'rejected', 'label' => __('Rejected'), 'value' => $count(ApplicationStatus::Rejected)],
            ['key' => 'declined', 'label' => __('Declined'), 'value' => $count(ApplicationStatus::Declined)],
            ['key' => 'withdrawn', 'label' => __('Withdrawn'), 'value' => $count(ApplicationStatus::Withdrawn)],
            ['key' => 'left', 'label' => __('Left'), 'value' => $count(ApplicationStatus::Left)],
        ];

        $today = BusinessClock::todayDateString();
        $encoder = app(JobIdEncoder::class);
        $jobUrl = route('institute.vacancies.show', $encoder->encode($listing->id));

        $placements = $this->hiredApplications($listing, $today)
            ->with(['studentProfile.institution', 'studentProfile.user.institution', 'jobListing'])
            ->orderBy('offer_starts_on')
            ->get()
            ->map(function (JobApplication $application) use ($institutionId, $jobUrl, $today): array {
                $role = $application->jobListing;
                $profile = $application->studentProfile;
                $startsOn = $application->offer_starts_on?->toDateString();
                $upcoming = $startsOn !== null && $startsOn > $today;
                $own = $this->belongsToInstitution($profile, $institutionId);

                return [
                    'upcoming' => $upcoming,
                    'name' => $own
                        ? ($profile?->user?->name ?? __('Student'))
                        : $this->outsideHireLabel($profile),
                    'profileUrl' => $own && $profile !== null ? route('institute.students.show', $profile) : null,
                    'title' => $role?->title ?? __('Placement'),
                    'jobUrl' => $jobUrl,
                    'detail' => trim(implode(' · ', array_filter([
                        $role?->roleKindLabel(),
                        __(':hours hrs/wk', ['hours' => $application->hoursTowardCap()]),
                    ]))),
                    'joined' => $application->offer_starts_on?->format('j M Y'),
                    'note' => $application->internship_awaiting_confirmation
                        ? __('Accepted — awaiting Career Office confirmation')
                        : null,
                ];
            });

        $present = function (array $row): array {
            unset($row['upcoming']);

            return $row;
        };

        return [
            'name' => $listing->title,
            'intro' => __(':ours from your students, :total applications in total.', [
                'ours' => $ours,
                'total' => $total,
            ]),
            'counts' => $counts,
            'current' => $placements->where('upcoming', false)->map($present)->values()->all(),
            'upcoming' => $placements->where('upcoming', true)->map($present)->values()->all(),
        ];
    }

    /**
     * @return array{title: string, rows: list<array{name: string, initials: string, profileUrl: string|null, title: string, appliedAt: string}>}|null
     */
    private function applicationList(?int $institutionId): ?array
    {
        if (! $this->listOpen || $this->listFilter === null || $this->statsListingId === null || $institutionId === null) {
            return null;
        }

        $filters = $this->listFilters();

        if (! array_key_exists($this->listFilter, $filters)) {
            return null;
        }

        $listing = $this->visibleListing($this->statsListingId, $institutionId);

        if ($listing === null) {
            return null;
        }

        $statuses = $filters[$this->listFilter];
        $query = $this->listFilter === 'accepted'
            ? JobApplication::query()->where('job_listing_id', $listing->id)->where('status', ApplicationStatus::Accepted)
            : $this->institutionApplications($listing, $institutionId)
                ->when($statuses !== null, fn ($applications) => $applications->whereIn('status', $statuses));

        $rows = $query
            ->with(['studentProfile.institution', 'studentProfile.user.institution', 'jobListing'])
            ->orderBy('created_at')
            ->orderBy('id')
            ->get()
            ->map(function (JobApplication $application) use ($institutionId): array {
                $profile = $application->studentProfile;
                $user = $profile?->user;
                $own = $this->belongsToInstitution($profile, $institutionId);
                $when = $application->created_at?->timezone(config('app.business_timezone'));
                $institutionName = $this->institutionName($profile);

                return [
                    'name' => $own
                        ? ($user?->name ?? __('Student'))
                        : $this->outsideHireLabel($profile),
                    'initials' => $own
                        ? ($user?->initials() ?? '?')
                        : $this->labelInitials($institutionName),
                    'profileUrl' => $own && $profile !== null ? route('institute.students.show', $profile) : null,
                    'title' => $application->jobListing?->title ?? __('Role'),
                    'appliedAt' => $when?->format('j M Y, H:i') ?? '—',
                ];
            })
            ->all();

        return [
            'title' => $this->listTitle($this->listFilter),
            'rows' => $rows,
        ];
    }

    /**
     * @return Builder<JobApplication>
     */
    private function institutionApplications(JobListing $listing, int $institutionId): Builder
    {
        return JobApplication::query()
            ->where('job_listing_id', $listing->id)
            ->whereHas('studentProfile', fn ($profile) => $profile->forInstitution($institutionId));
    }

    /**
     * @return Builder<JobApplication>
     */
    private function hiredApplications(JobListing $listing, string $today): Builder
    {
        return JobApplication::query()
            ->where('job_listing_id', $listing->id)
            ->where('status', ApplicationStatus::Accepted)
            ->whereHas('jobListing', function ($query) use ($today): void {
                $query->where(function ($inner) use ($today): void {
                    $inner->whereNull('ends_on')->orWhereDate('ends_on', '>=', $today);
                });
            });
    }

    private function belongsToInstitution(?StudentProfile $profile, int $institutionId): bool
    {
        if ($profile === null) {
            return false;
        }

        if ((int) $profile->institution_id === $institutionId) {
            return true;
        }

        return (int) $profile->user?->institution_id === $institutionId;
    }

    private function outsideHireLabel(?StudentProfile $profile): string
    {
        return __('Student from :institution', [
            'institution' => $this->institutionName($profile),
        ]);
    }

    private function institutionName(?StudentProfile $profile): string
    {
        return $profile?->institution?->name
            ?? $profile?->user?->institution?->name
            ?? __('another institution');
    }

    private function labelInitials(string $name): string
    {
        $letters = '';

        foreach (preg_split('/\s+/', trim($name)) ?: [] as $part) {
            if ($part === '') {
                continue;
            }

            $letters .= mb_strtoupper(mb_substr($part, 0, 1));

            if (mb_strlen($letters) >= 2) {
                break;
            }
        }

        return $letters !== '' ? $letters : 'S';
    }

    /**
     * @return array<string, list<ApplicationStatus>|null>
     */
    private function listFilters(): array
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

    private function listTitle(string $filter): string
    {
        return match ($filter) {
            'applied' => __('Applied'),
            'pending' => __('Pending'),
            'shortlisted' => __('Shortlisted'),
            'offered' => __('Offered'),
            'accepted' => __('Accepted'),
            'rejected' => __('Rejected'),
            'declined' => __('Declined'),
            'withdrawn' => __('Withdrawn'),
            'left' => __('Left'),
            default => __('Applications'),
        };
    }

    private function visibleListing(int $listingId, ?int $institutionId = null): ?JobListing
    {
        $institutionId ??= Auth::user()?->institution_id;

        if ($institutionId === null) {
            return null;
        }

        return JobListing::query()
            ->whereKey($listingId)
            ->where(function ($inner) use ($institutionId): void {
                $inner->where('posted_by_institution_id', $institutionId)
                    ->orWhereHas('employer.collaborations', function ($collab) use ($institutionId): void {
                        $collab->where('institution_id', $institutionId)
                            ->where('status', EmployerInstitutionStatus::Accepted);
                    });
            })
            ->first();
    }
}
