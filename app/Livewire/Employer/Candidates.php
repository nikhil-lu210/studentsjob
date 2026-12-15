<?php

namespace App\Livewire\Employer;

use App\Enums\ApplicationStatus;
use App\Enums\Role;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\JobApplication;
use App\Models\StudentProfile;
use App\Support\Academic\ResolveStudentSemester;
use App\Support\BusinessClock;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Student\StudentWorkAllowance;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Candidates extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public string $filter = 'all';

    public bool $drawerOpen = false;

    public ?int $selectedId = null;

    public bool $statsOpen = false;

    public ?int $statsProfileId = null;

    public bool $listOpen = false;

    public string $listFilter = 'applied';

    public function mount(): void
    {
        $filter = request()->query('filter');
        $mapped = [
            'new' => 'submitted',
            'submitted' => 'submitted',
            'shortlisted' => 'shortlisted',
            'interview' => 'offered',
            'offered' => 'offered',
        ];

        if (is_string($filter) && isset($mapped[$filter])) {
            $this->filter = $mapped[$filter];
        }
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function updatedStatsOpen(bool $open): void
    {
        if (! $open) {
            $this->statsProfileId = null;
            $this->listOpen = false;
        }
    }

    public function updatedListOpen(bool $open): void
    {
        if (! $open) {
            $this->listFilter = 'applied';
        }
    }

    public function openDrawer(int $id): void
    {
        $profile = $this->visibleStudents()->whereKey($id)->first();

        if ($profile === null) {
            return;
        }

        $this->selectedId = $profile->id;
        $this->drawerOpen = true;
    }

    public function openApplicationStats(int $profileId): void
    {
        $profile = $this->visibleStudents()->whereKey($profileId)->first();

        if ($profile === null) {
            abort(404);
        }

        $this->statsProfileId = $profile->id;
        $this->listOpen = false;
        $this->statsOpen = true;
    }

    public function openApplicationList(string $filter): void
    {
        if ($this->statsProfileId === null || ! array_key_exists($filter, $this->listFilters())) {
            abort(404);
        }

        $this->listFilter = $filter;
        $this->listOpen = true;
    }

    public function render()
    {
        $employerId = Auth::user()?->employer?->id;
        $term = trim($this->search);
        $today = BusinessClock::todayDateString();

        $students = $this->candidateQuery($employerId, $today)
            ->when($this->filter !== 'all', function ($query) use ($employerId): void {
                $status = ApplicationStatus::tryFrom($this->filter);
                if ($status === null) {
                    return;
                }

                $query->whereHas('jobApplications', function ($application) use ($employerId, $status): void {
                    $application->where('status', $status)
                        ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employerId));
                });
            })
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('student_id', 'like', $like)
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', $like)->orWhere('email', 'like', $like))
                        ->orWhereHas('program', fn ($program) => $program->where('name', 'like', $like));
                });
            })
            ->latest('id')
            ->paginate($this->perPage);

        $this->annotate($students->getCollection());

        $selected = $this->selectedId
            ? $this->candidateQuery($employerId, $today)->whereKey($this->selectedId)->first()
            : null;

        if ($selected) {
            $this->annotate(collect([$selected]));
        }

        $counts = [
            'all' => $this->visibleStudents()->count(),
            'submitted' => $this->countStatus(ApplicationStatus::Submitted, $employerId),
            'shortlisted' => $this->countStatus(ApplicationStatus::Shortlisted, $employerId),
            'offered' => $this->countStatus(ApplicationStatus::Offered, $employerId),
        ];

        return $this->portalView(
            'livewire.employer.candidates',
            'candidates',
            'Candidates',
            'Applicants',
            [
                'students' => $students,
                'selected' => $selected,
                'counts' => $counts,
                'applicationStats' => $this->applicationStats($employerId),
                'applicationList' => $this->applicationList($employerId),
                'statsStudentName' => $this->statsStudent()?->user?->name,
            ],
            'Employer Portal',
        );
    }

    protected function visibleStudents()
    {
        return StudentProfile::query()->appliedToEmployer(Auth::user()?->employer?->id);
    }

    protected function candidateQuery(?int $employerId, string $today)
    {
        return $this->visibleStudents()
            ->with([
                'user.roles',
                'program',
                'academicSession',
                'institution',
                'jobApplications' => fn ($application) => $application
                    ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employerId))
                    ->with('jobListing')
                    ->latest('id'),
            ])
            ->withCount([
                'jobApplications as company_applications_count' => fn ($application) => $application
                    ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employerId)),
            ])
            ->withExists([
                'jobApplications as currently_hired' => fn ($application) => $this->currentHire($application, $employerId, $today, started: true),
                'jobApplications as starting_soon' => fn ($application) => $this->currentHire($application, $employerId, $today, started: false),
            ]);
    }

    protected function countStatus(ApplicationStatus $status, ?int $employerId): int
    {
        return $this->visibleStudents()
            ->whereHas('jobApplications', function ($application) use ($employerId, $status): void {
                $application->where('status', $status)
                    ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employerId));
            })
            ->count();
    }

    /**
     * @param  \Illuminate\Support\Collection<int, StudentProfile>  $profiles
     */
    protected function annotate($profiles): void
    {
        $semesters = app(ResolveStudentSemester::class);
        $allowance = app(StudentWorkAllowance::class);
        $today = BusinessClock::now()->startOfDay();

        foreach ($profiles as $profile) {
            $alumni = $profile->user?->hasRole(Role::Alumni->value) ?? false;
            $profile->setAttribute('semester_label', $this->semesterLabel($alumni, $semesters->forProfile($profile, $today)));
            $resolved = $allowance->resolve($profile->user);
            $profile->setAttribute('hours_label', $resolved['unlimited']
                ? __('No weekly cap')
                : __(':hours hrs/wk', ['hours' => $resolved['max_hours']]));
        }
    }

    /**
     * @param  array<string, mixed>|null  $resolution
     */
    protected function semesterLabel(bool $alumni, ?array $resolution): string
    {
        if ($alumni || ($resolution['reason'] ?? null) === 'after_program_end') {
            return __('Alumni');
        }

        if (($resolution['reason'] ?? null) === 'summer_break') {
            return __('Summer break');
        }

        if (($resolution['semester_number'] ?? null) && ($resolution['is_last_no_classes'] ?? false)) {
            return __('Semester :n · Thesis', ['n' => $resolution['semester_number']]);
        }

        if ($resolution['semester_number'] ?? null) {
            return __('Semester :n', ['n' => $resolution['semester_number']]);
        }

        return __('Semester not set');
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder<JobApplication>  $application
     */
    protected function currentHire($application, ?int $employerId, string $today, bool $started): void
    {
        $application->where('status', ApplicationStatus::Accepted)
            ->whereHas('jobListing', function ($listing) use ($employerId, $today): void {
                $listing->where('employer_id', $employerId)
                    ->where(function ($ends) use ($today): void {
                        $ends->whereNull('ends_on')->orWhereDate('ends_on', '>=', $today);
                    });
            });

        if ($started) {
            $application->where(function ($start) use ($today): void {
                $start->whereNull('offer_starts_on')->orWhereDate('offer_starts_on', '<=', $today);
            });

            return;
        }

        $application->whereDate('offer_starts_on', '>', $today);
    }

    protected function statsStudent(): ?StudentProfile
    {
        if ($this->statsProfileId === null) {
            return null;
        }

        return $this->visibleStudents()->with('user')->whereKey($this->statsProfileId)->first();
    }

    /**
     * @return array{intro: string, counts: list<array{key: string, label: string, value: int}>, working: list<array<string, mixed>>, starting: list<array<string, mixed>>}|null
     */
    protected function applicationStats(?int $employerId): ?array
    {
        $profile = $this->statsStudent();

        if ($profile === null || $employerId === null) {
            return null;
        }

        $applications = $this->companyApplications($profile, $employerId)->get();
        $count = fn (ApplicationStatus ...$statuses): int => $applications
            ->filter(fn (JobApplication $application): bool => in_array($application->status, $statuses, true))
            ->count();

        $today = BusinessClock::todayDateString();
        $active = $applications->filter(function (JobApplication $application) use ($today): bool {
            if ($application->status !== ApplicationStatus::Accepted) {
                return false;
            }

            $ends = $application->jobListing?->ends_on?->toDateString();

            return $ends === null || $ends >= $today;
        });

        $map = fn (JobApplication $application): array => [
            'title' => $application->jobListing?->title ?? '—',
            'url' => $application->jobListing
                ? route('employer.jobs.applicants', app(JobIdEncoder::class)->encode($application->jobListing->id))
                : null,
            'when' => $application->offer_starts_on?->format('j M Y'),
            'hours' => $application->jobListing?->scheduled_hours_per_week,
        ];

        return [
            'intro' => __('Applications this student sent to your company.'),
            'counts' => [
                ['key' => 'applied', 'label' => __('Applied'), 'value' => $applications->count()],
                ['key' => 'pending', 'label' => __('Pending'), 'value' => $count(ApplicationStatus::Submitted, ApplicationStatus::Viewed)],
                ['key' => 'shortlisted', 'label' => __('Shortlisted'), 'value' => $count(ApplicationStatus::Shortlisted)],
                ['key' => 'offered', 'label' => __('Offered'), 'value' => $count(ApplicationStatus::Offered)],
                ['key' => 'accepted', 'label' => __('Accepted'), 'value' => $count(ApplicationStatus::Accepted)],
                ['key' => 'rejected', 'label' => __('Rejected'), 'value' => $count(ApplicationStatus::Rejected)],
                ['key' => 'declined', 'label' => __('Declined'), 'value' => $count(ApplicationStatus::Declined)],
                ['key' => 'withdrawn', 'label' => __('Withdrawn'), 'value' => $count(ApplicationStatus::Withdrawn)],
            ],
            'working' => $active
                ->filter(fn (JobApplication $application): bool => $application->offer_starts_on === null || $application->offer_starts_on->toDateString() <= $today)
                ->map($map)
                ->values()
                ->all(),
            'starting' => $active
                ->filter(fn (JobApplication $application): bool => $application->offer_starts_on !== null && $application->offer_starts_on->toDateString() > $today)
                ->map($map)
                ->values()
                ->all(),
        ];
    }

    /**
     * @return list<array{title: string, url: string|null, applied_at: string}>
     */
    protected function applicationList(?int $employerId): array
    {
        if (! $this->listOpen || $employerId === null) {
            return [];
        }

        $profile = $this->statsStudent();

        if ($profile === null) {
            return [];
        }

        $filters = $this->listFilters();
        $statuses = $filters[$this->listFilter] ?? null;

        if ($statuses === null) {
            return [];
        }

        return $this->companyApplications($profile, $employerId)
            ->when($statuses !== [], fn ($query) => $query->whereIn('status', $statuses))
            ->orderBy('created_at')
            ->orderBy('id')
            ->get()
            ->map(fn (JobApplication $application): array => [
                'title' => $application->jobListing?->title ?? '—',
                'url' => $application->jobListing
                    ? route('employer.jobs.applicants', app(JobIdEncoder::class)->encode($application->jobListing->id))
                    : null,
                'applied_at' => $application->created_at
                    ? $application->created_at->timezone(config('app.business_timezone'))->format('j M Y, H:i')
                    : '—',
            ])
            ->all();
    }

    /**
     * @return array<string, list<ApplicationStatus>>
     */
    protected function listFilters(): array
    {
        return [
            'applied' => [],
            'pending' => [ApplicationStatus::Submitted, ApplicationStatus::Viewed],
            'shortlisted' => [ApplicationStatus::Shortlisted],
            'offered' => [ApplicationStatus::Offered],
            'accepted' => [ApplicationStatus::Accepted],
            'rejected' => [ApplicationStatus::Rejected],
            'declined' => [ApplicationStatus::Declined],
            'withdrawn' => [ApplicationStatus::Withdrawn],
        ];
    }

    public function listTitle(): string
    {
        return match ($this->listFilter) {
            'pending' => __('Pending'),
            'shortlisted' => __('Shortlisted'),
            'offered' => __('Offered'),
            'accepted' => __('Accepted'),
            'rejected' => __('Rejected'),
            'declined' => __('Declined'),
            'withdrawn' => __('Withdrawn'),
            default => __('Applied'),
        };
    }

    protected function companyApplications(StudentProfile $profile, int $employerId)
    {
        return JobApplication::query()
            ->where('student_profile_id', $profile->id)
            ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employerId))
            ->with('jobListing');
    }
}
