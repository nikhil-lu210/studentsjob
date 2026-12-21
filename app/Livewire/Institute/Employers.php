<?php

namespace App\Livewire\Institute;

use App\Actions\Employer\EndEmployerCollaboration;
use App\Actions\Employer\ReportEmployer;
use App\Enums\ApplicationStatus;
use App\Enums\EmployerApprovalStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\JobApplication;
use App\Support\BusinessClock;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Employers extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;
    use WithSearchableTable;

    public string $filter = 'all';

    public bool $drawerOpen = false;

    public ?int $selectedId = null;

    public string $note = '';

    public bool $statsOpen = false;

    public ?int $statsEmployerId = null;

    public bool $listOpen = false;

    public ?string $listFilter = null;

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function openDrawer(?int $id = null): void
    {
        $this->selectedId = $id;
        $this->note = '';
        $this->resetErrorBag();
        $this->drawerOpen = true;
    }

    public function closeDrawer(): void
    {
        $this->drawerOpen = false;
        $this->selectedId = null;
        $this->note = '';
        $this->resetErrorBag();
    }

    public function updatedStatsOpen(bool $open): void
    {
        if (! $open) {
            $this->statsEmployerId = null;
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

    public function openApplicationList(string $filter): void
    {
        if ($this->statsEmployerId === null || ! array_key_exists($filter, $this->listFilters())) {
            abort(404);
        }

        $this->listFilter = $filter;
        $this->listOpen = true;
    }

    public function openApplicationStats(int $employerId): void
    {
        $employer = $this->partnerEmployer($employerId);

        if ($employer === null) {
            abort(404);
        }

        $this->statsEmployerId = $employer->id;
        $this->statsOpen = true;
    }

    public function endCollaboration(int $collaborationId, EndEmployerCollaboration $action): void
    {
        $collaboration = $this->acceptedCollaboration($collaborationId);

        try {
            $action->handle($collaboration, Auth::user(), $this->note);
        } catch (ValidationException $exception) {
            $first = collect($exception->errors())->flatten()->first();
            $this->addError('reason', $first ?? __('Could not end this collaboration.'));

            return;
        }

        $this->closeDrawer();
        $this->toast(__('Collaboration ended. This employer is no longer a partner.'));
    }

    public function report(int $collaborationId, ReportEmployer $action): void
    {
        $collaboration = $this->acceptedCollaboration($collaborationId);

        try {
            $action->handle($collaboration->employer, Auth::user(), $this->note);
        } catch (ValidationException $exception) {
            $first = collect($exception->errors())->flatten()->first();
            $this->addError('reason', $first ?? __('Could not send this report.'));

            return;
        }

        $this->closeDrawer();
        $this->toast(__('Report sent to the Super Admin.'));
    }

    protected function acceptedCollaboration(int $collaborationId): EmployerInstitution
    {
        return EmployerInstitution::query()
            ->with('employer')
            ->where('institution_id', $this->institutionId())
            ->where('status', EmployerInstitutionStatus::Accepted)
            ->findOrFail($collaborationId);
    }

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;

        $collaborations = EmployerInstitution::query()
            ->with([
                'employer' => function ($query) use ($institutionId): void {
                    $query->with('user')->withCount('jobListings');

                    if ($institutionId === null) {
                        return;
                    }

                    $query->withCount([
                        'jobApplications as institution_applications_count' => fn ($applications) => $applications->whereHas(
                            'studentProfile',
                            fn ($profile) => $profile->forInstitution($institutionId),
                        ),
                    ]);
                },
            ])
            ->when($institutionId === null, fn ($q) => $q->whereRaw('1 = 0'))
            ->when($institutionId !== null, fn ($q) => $q
                ->where('institution_id', $institutionId)
                ->where('status', EmployerInstitutionStatus::Accepted))
            ->when($this->filter === 'approved', function ($q): void {
                $q->whereHas(
                    'employer',
                    fn ($employer) => $employer->where('approval_status', EmployerApprovalStatus::Approved),
                );
            })
            ->when($this->filter === 'suspended', function ($q): void {
                $q->whereHas(
                    'employer',
                    fn ($employer) => $employer->where('approval_status', EmployerApprovalStatus::Suspended),
                );
            })
            ->when(trim($this->search) !== '', function ($q): void {
                $like = '%'.trim($this->search).'%';
                $q->whereHas('employer', function ($employer) use ($like): void {
                    $employer->where(function ($inner) use ($like): void {
                        $inner->where('company_name', 'like', $like)
                            ->orWhere('phone', 'like', $like)
                            ->orWhere('registration_id', 'like', $like)
                            ->orWhereHas('user', function ($user) use ($like): void {
                                $user->where('email', 'like', $like)
                                    ->orWhere('name', 'like', $like);
                            });
                    });
                });
            })
            ->latest()
            ->paginate($this->perPage);

        $selected = null;
        if ($this->selectedId !== null && $institutionId !== null) {
            $selected = EmployerInstitution::query()
                ->with(['employer.user'])
                ->where('institution_id', $institutionId)
                ->where('status', EmployerInstitutionStatus::Accepted)
                ->find($this->selectedId);
        }

        return $this->portalView(
            'livewire.institute.employers-directory',
            'employers',
            'Employers',
            'Partners',
            [
                'collaborations' => $collaborations,
                'selected' => $selected,
                'applicationStats' => $this->applicationStats($institutionId),
                'applicationList' => $this->applicationList($institutionId),
            ],
            'Career Office',
        );
    }

    /**
     * @return array{
     *     name: string,
     *     counts: list<array{label: string, value: int}>,
     *     current: list<array{name: string, profileUrl: string|null, title: string, jobUrl: string|null, detail: string, joined: string|null, note: string|null}>,
     *     upcoming: list<array{name: string, profileUrl: string|null, title: string, jobUrl: string|null, detail: string, joined: string|null, note: string|null}>
     * }|null
     */
    private function applicationStats(?int $institutionId): ?array
    {
        if (! $this->statsOpen || $this->statsEmployerId === null || $institutionId === null) {
            return null;
        }

        $employer = $this->partnerEmployer($this->statsEmployerId, $institutionId);

        if ($employer === null) {
            return null;
        }

        $applications = JobApplication::query()
            ->whereHas('jobListing', fn ($query) => $query->where('employer_id', $employer->id))
            ->whereHas('studentProfile', fn ($profile) => $profile->forInstitution($institutionId));

        $raw = (clone $applications)
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $count = function (ApplicationStatus $status) use ($raw): int {
            return (int) ($raw[$status->value] ?? 0);
        };

        $counts = [
            ['key' => 'applied', 'label' => __('Applied'), 'value' => (int) $raw->sum()],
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

        $placements = (clone $applications)
            ->with(['studentProfile.user', 'jobListing'])
            ->where('status', ApplicationStatus::Accepted)
            ->whereHas('jobListing', function ($query) use ($today): void {
                $query->where(function ($inner) use ($today): void {
                    $inner->whereNull('ends_on')->orWhereDate('ends_on', '>=', $today);
                });
            })
            ->orderBy('offer_starts_on')
            ->get()
            ->map(function (JobApplication $application) use ($encoder, $today): array {
                $listing = $application->jobListing;
                $profile = $application->studentProfile;
                $startsOn = $application->offer_starts_on?->toDateString();
                $upcoming = $startsOn !== null && $startsOn > $today;
                $note = $application->internship_awaiting_confirmation
                    ? __('Accepted — awaiting Career Office confirmation')
                    : null;

                return [
                    'upcoming' => $upcoming,
                    'name' => $profile?->user?->name ?? __('Student'),
                    'profileUrl' => $profile !== null ? route('institute.students.show', $profile) : null,
                    'title' => $listing?->title ?? __('Placement'),
                    'jobUrl' => $listing !== null
                        ? route('institute.vacancies.show', $encoder->encode($listing->id))
                        : null,
                    'detail' => trim(implode(' · ', array_filter([
                        $listing?->roleKindLabel(),
                        __(':hours hrs/wk', ['hours' => $application->hoursTowardCap()]),
                    ]))),
                    'joined' => $application->offer_starts_on?->format('j M Y'),
                    'note' => $note,
                ];
            });

        $present = function (array $row): array {
            unset($row['upcoming']);

            return $row;
        };

        return [
            'name' => $employer->company_name,
            'intro' => __('Applications from your students to this employer, and who is working there now.'),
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
        if (! $this->listOpen || $this->listFilter === null || $this->statsEmployerId === null || $institutionId === null) {
            return null;
        }

        $filters = $this->listFilters();

        if (! array_key_exists($this->listFilter, $filters)) {
            return null;
        }

        $employer = $this->partnerEmployer($this->statsEmployerId, $institutionId);

        if ($employer === null) {
            return null;
        }

        $statuses = $filters[$this->listFilter];

        $rows = JobApplication::query()
            ->with(['studentProfile.user', 'jobListing'])
            ->whereHas('jobListing', fn ($query) => $query->where('employer_id', $employer->id))
            ->whereHas('studentProfile', fn ($profile) => $profile->forInstitution($institutionId))
            ->when($statuses !== null, fn ($query) => $query->whereIn('status', $statuses))
            ->orderBy('created_at')
            ->orderBy('id')
            ->get()
            ->map(function (JobApplication $application): array {
                $profile = $application->studentProfile;
                $user = $profile?->user;
                $when = $application->created_at?->timezone(config('app.business_timezone'));

                return [
                    'name' => $user?->name ?? __('Student'),
                    'initials' => $user?->initials() ?? '?',
                    'profileUrl' => $profile !== null ? route('institute.students.show', $profile) : null,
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

    private function partnerEmployer(int $employerId, ?int $institutionId = null): ?Employer
    {
        $institutionId ??= $this->institutionId();

        if ($institutionId === null) {
            return null;
        }

        $collaboration = EmployerInstitution::query()
            ->where('institution_id', $institutionId)
            ->where('employer_id', $employerId)
            ->where('status', EmployerInstitutionStatus::Accepted)
            ->first();

        if ($collaboration === null) {
            return null;
        }

        return Employer::query()->find($employerId);
    }
}
