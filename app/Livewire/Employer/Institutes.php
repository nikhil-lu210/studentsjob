<?php

namespace App\Livewire\Employer;

use App\Actions\Employer\RequestEmployerCollaboration;
use App\Enums\ApplicationStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Support\BusinessClock;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Institutes extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public bool $statsOpen = false;

    public ?int $statsInstitutionId = null;

    public bool $listOpen = false;

    public ?string $listFilter = null;

    public function updatedStatsOpen(): void
    {
        if (! $this->statsOpen) {
            $this->statsInstitutionId = null;
            $this->listOpen = false;
            $this->listFilter = null;
        }
    }

    public function updatedListOpen(): void
    {
        if (! $this->listOpen) {
            $this->listFilter = null;
        }
    }

    public function openApplicationStats(int $institutionId): void
    {
        $this->visibleInstitution($institutionId);
        $this->statsInstitutionId = $institutionId;
        $this->listOpen = false;
        $this->listFilter = null;
        $this->statsOpen = true;
    }

    public function openApplicationList(string $filter): void
    {
        if ($this->statsInstitutionId === null || ! array_key_exists($filter, $this->listFilters())) {
            abort(404);
        }

        $this->listFilter = $filter;
        $this->listOpen = true;
    }

    public function request(int $institutionId, RequestEmployerCollaboration $request): void
    {
        $employer = Auth::user()?->employer;

        if ($employer === null) {
            abort(403);
        }

        $institution = Institution::query()->whereKey($institutionId)->where('is_active', true)->firstOrFail();
        $this->toast($request->handle($employer, $institution, Auth::user()));
    }

    public function render()
    {
        $employer = Auth::user()?->employer;
        $employerId = $employer?->id;
        $term = trim($this->search);

        $institutions = Institution::query()
            ->where('is_active', true)
            ->with(['employerCollaborations' => function ($collaboration) use ($employerId): void {
                $collaboration->when($employerId === null, fn ($query) => $query->whereRaw('1 = 0'))
                    ->when($employerId !== null, fn ($query) => $query->where('employer_id', $employerId));
            }])
            ->select('institutions.*')
            ->selectSub(
                JobApplication::query()
                    ->selectRaw('count(*)')
                    ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employerId ?? 0))
                    ->whereHas('studentProfile', function ($profile): void {
                        $profile->whereColumn('student_profiles.institution_id', 'institutions.id')
                            ->orWhereHas('user', fn ($user) => $user->whereColumn('users.institution_id', 'institutions.id'));
                    }),
                'applicant_count',
            )
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('name', 'like', $like)
                        ->orWhere('domain', 'like', $like)
                        ->orWhere('support_email', 'like', $like);
                });
            })
            ->orderBy('name')
            ->paginate($this->perPage);

        return $this->portalView(
            'livewire.employer.institutes',
            'institutes',
            'Institutes',
            'All Institutes',
            [
                'institutions' => $institutions,
                'employerId' => $employerId,
                'applicationStats' => $this->applicationStats($employerId),
                'applicationList' => $this->applicationList($employerId),
            ],
            'Employer Portal',
        );
    }

    public static function partnershipLabel(?EmployerInstitutionStatus $status): string
    {
        return match ($status) {
            EmployerInstitutionStatus::Accepted => __('Partner'),
            EmployerInstitutionStatus::Pending => __('Request sent'),
            EmployerInstitutionStatus::Rejected => __('Declined'),
            EmployerInstitutionStatus::Ended => __('Ended'),
            default => __('Not connected'),
        };
    }

    protected function visibleInstitution(int $institutionId): Institution
    {
        return Institution::query()->whereKey($institutionId)->where('is_active', true)->firstOrFail();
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
     * @return Builder<\App\Models\JobApplication>
     */
    protected function campusApplications(int $employerId, int $institutionId)
    {
        return JobApplication::query()
            ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employerId))
            ->whereHas('studentProfile', fn ($profile) => $profile->forInstitution($institutionId));
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function applicationStats(?int $employerId): ?array
    {
        if (! $this->statsOpen || $this->statsInstitutionId === null || $employerId === null) {
            return null;
        }

        $institution = $this->visibleInstitution($this->statsInstitutionId);
        $applications = $this->campusApplications($employerId, $institution->id);
        $raw = (clone $applications)
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');
        $count = fn (ApplicationStatus $status): int => (int) ($raw[$status->value] ?? 0);
        $today = BusinessClock::todayDateString();
        $encoder = app(JobIdEncoder::class);

        $placements = (clone $applications)
            ->where('status', ApplicationStatus::Accepted)
            ->whereHas('jobListing', function ($listing) use ($today): void {
                $listing->where(function ($ends) use ($today): void {
                    $ends->whereNull('ends_on')->orWhereDate('ends_on', '>=', $today);
                });
            })
            ->with(['studentProfile.user', 'jobListing'])
            ->orderBy('offer_starts_on')
            ->get()
            ->map(function (JobApplication $application) use ($today, $encoder): array {
                $startsOn = $application->offer_starts_on?->toDateString();

                return [
                    'upcoming' => $startsOn !== null && $startsOn > $today,
                    'name' => $application->studentProfile?->user?->name ?? __('Student'),
                    'profileUrl' => $application->studentProfile
                        ? route('employer.candidates.show', $application->studentProfile)
                        : null,
                    'title' => $application->jobListing?->title ?? __('Role'),
                    'jobUrl' => $application->jobListing
                        ? route('employer.jobs.show', $encoder->encode($application->jobListing->id))
                        : null,
                    'when' => $application->offer_starts_on?->format('j M Y'),
                ];
            });

        return [
            'name' => $institution->name,
            'intro' => __('Applications from this institution to your jobs.'),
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
    protected function applicationList(?int $employerId): ?array
    {
        if (! $this->listOpen || $this->listFilter === null || $this->statsInstitutionId === null || $employerId === null) {
            return null;
        }

        $filters = $this->listFilters();
        if (! array_key_exists($this->listFilter, $filters)) {
            return null;
        }

        $institution = $this->visibleInstitution($this->statsInstitutionId);
        $statuses = $filters[$this->listFilter];
        $rows = $this->campusApplications($employerId, $institution->id)
            ->when($statuses !== null, fn ($query) => $query->whereIn('status', $statuses))
            ->with(['studentProfile.user', 'jobListing'])
            ->orderBy('created_at')
            ->orderBy('id')
            ->get()
            ->map(function (JobApplication $application): array {
                $user = $application->studentProfile?->user;

                return [
                    'name' => $user?->name ?? __('Student'),
                    'initials' => $user?->initials() ?? '?',
                    'profileUrl' => $application->studentProfile
                        ? route('employer.candidates.show', $application->studentProfile)
                        : null,
                    'title' => $application->jobListing?->title ?? __('Role'),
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
