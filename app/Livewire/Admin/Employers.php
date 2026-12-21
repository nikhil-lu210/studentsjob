<?php

namespace App\Livewire\Admin;

use App\Actions\Employer\ApproveEmployer;
use App\Actions\Employer\RejectEmployer;
use App\Actions\Employer\SuspendEmployer;
use App\Enums\ApplicationStatus;
use App\Enums\EmployerApprovalStatus;
use App\Enums\JobListingLifecycleStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\Employer;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Support\Admin\ApplicationBreakdown;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Employers extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public string $filter = 'pending';

    public bool $drawerOpen = false;

    public ?int $selectedId = null;

    public string $rejectionReason = '';

    public bool $statsOpen = false;

    public bool $listOpen = false;

    public ?int $statsEmployerId = null;

    public ?string $statsKind = null;

    public ?string $listFilter = null;

    public function mount(): void
    {
        $this->filter = (string) request()->query('filter', 'pending');
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function openDrawer(?int $id = null): void
    {
        $this->selectedId = $id;
        $this->rejectionReason = '';
        $this->drawerOpen = true;
    }

    public function approve(int $id, ApproveEmployer $action): void
    {
        $employer = Employer::query()->findOrFail($id);
        $action->handle($employer, Auth::user());
        $this->drawerOpen = false;
        $this->toast(__('Employer approved.'));
    }

    public function reject(int $id, RejectEmployer $action): void
    {
        $employer = Employer::query()->findOrFail($id);
        $action->handle($employer, Auth::user(), $this->rejectionReason);
        $this->drawerOpen = false;
        $this->rejectionReason = '';
        $this->toast(__('Employer rejected.'));
    }

    public function suspend(int $id, SuspendEmployer $action): void
    {
        $employer = Employer::query()->findOrFail($id);
        $action->handle($employer, Auth::user(), $this->rejectionReason);
        $this->drawerOpen = false;
        $this->rejectionReason = '';
        $this->toast(__('Employer suspended. Live listings unpublished.'));
    }

    public function updatedStatsOpen(bool $open): void
    {
        if (! $open) {
            $this->statsEmployerId = null;
            $this->statsKind = null;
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

    public function openActiveVacancies(int $employerId): void
    {
        $this->employer($employerId);
        $this->statsEmployerId = $employerId;
        $this->statsKind = 'vacancies';
        $this->listOpen = false;
        $this->listFilter = null;
        $this->statsOpen = true;
    }

    public function openTotalApplications(int $employerId): void
    {
        $this->employer($employerId);
        $this->statsEmployerId = $employerId;
        $this->statsKind = 'applications';
        $this->listOpen = false;
        $this->listFilter = null;
        $this->statsOpen = true;
    }

    public function openApplicationList(string $filter): void
    {
        if ($this->statsEmployerId === null || $this->statsKind === null) {
            abort(404);
        }

        $allowed = $this->statsKind === 'vacancies'
            ? ['published', 'paused', 'closed', 'draft']
            : array_keys(app(ApplicationBreakdown::class)->filters());

        if (! in_array($filter, $allowed, true)) {
            abort(404);
        }

        $this->listFilter = $filter;
        $this->listOpen = true;
    }

    public function render()
    {
        $employers = Employer::query()
            ->with(['user', 'reviewer'])
            ->withCount([
                'jobListings as active_vacancies_count' => fn ($listings) => $listings->where(
                    'lifecycle_status',
                    JobListingLifecycleStatus::Published,
                ),
                'jobApplications as applications_count',
            ])
            ->when($this->filter !== 'all', function ($q): void {
                $status = EmployerApprovalStatus::tryFrom($this->filter);
                if ($status !== null) {
                    $q->where('approval_status', $status);
                }
            })
            ->when(trim($this->search) !== '', function ($q): void {
                $like = '%'.trim($this->search).'%';
                $q->where(function ($inner) use ($like): void {
                    $inner->where('company_name', 'like', $like)
                        ->orWhere('registration_id', 'like', $like)
                        ->orWhere('phone', 'like', $like)
                        ->orWhereHas('user', function ($user) use ($like): void {
                            $user->where('email', 'like', $like)
                                ->orWhere('name', 'like', $like);
                        });
                });
            })
            ->latest()
            ->paginate($this->perPage);

        $selected = $this->selectedId
            ? Employer::query()->with(['user', 'reviewer'])->find($this->selectedId)
            : null;

        return $this->portalView(
            'livewire.admin.employers',
            $this->navKey(),
            'Employers',
            'Employers',
            [
                'employers' => $employers,
                'selected' => $selected,
                'vacancyStats' => $this->vacancyStats(),
                'vacancyList' => $this->vacancyList(),
                'applicationStats' => $this->applicationStats(),
                'applicationList' => $this->applicationList(),
            ],
            'Super Admin',
        );
    }

    protected function employer(int $employerId): Employer
    {
        return Employer::query()->whereKey($employerId)->firstOrFail();
    }

    /**
     * @return array{name: string, counts: list<array{key: string, label: string, value: int}>}|null
     */
    protected function vacancyStats(): ?array
    {
        if (! $this->statsOpen || $this->statsKind !== 'vacancies' || $this->statsEmployerId === null) {
            return null;
        }

        $employer = $this->employer($this->statsEmployerId);
        $counts = JobListing::query()
            ->where('employer_id', $employer->id)
            ->selectRaw('lifecycle_status, COUNT(*) as total')
            ->groupBy('lifecycle_status')
            ->pluck('total', 'lifecycle_status');

        return [
            'name' => $employer->company_name,
            'counts' => [
                ['key' => 'published', 'label' => __('Active'), 'value' => (int) ($counts['published'] ?? 0)],
                ['key' => 'paused', 'label' => __('Paused'), 'value' => (int) ($counts['paused'] ?? 0)],
                ['key' => 'closed', 'label' => __('Closed'), 'value' => (int) ($counts['closed'] ?? 0)],
                ['key' => 'draft', 'label' => __('Draft'), 'value' => (int) ($counts['draft'] ?? 0)],
            ],
        ];
    }

    /**
     * @return array{title: string, rows: list<array<string, mixed>>}|null
     */
    protected function vacancyList(): ?array
    {
        if (! $this->listOpen || $this->statsKind !== 'vacancies' || $this->listFilter === null || $this->statsEmployerId === null) {
            return null;
        }

        $status = JobListingLifecycleStatus::tryFrom($this->listFilter);

        if ($status === null) {
            return null;
        }

        $encoder = app(JobIdEncoder::class);
        $rows = JobListing::query()
            ->where('employer_id', $this->statsEmployerId)
            ->where('lifecycle_status', $status)
            ->withCount([
                'applications',
                'applications as hired_count' => fn ($applications) => $applications->where('status', ApplicationStatus::Accepted->value),
            ])
            ->orderBy('title')
            ->orderBy('id')
            ->get()
            ->map(fn (JobListing $listing): array => [
                'title' => $listing->title,
                'url' => route('admin.jobs.show', $encoder->encode($listing->id)),
                'positions' => (int) $listing->positions_to_fill,
                'applications' => (int) $listing->applications_count,
                'hired' => (int) $listing->hired_count,
                'ends' => $listing->ends_on?->timezone(config('app.business_timezone'))->format('j M Y') ?? __('Open ended'),
            ])
            ->all();

        return [
            'title' => match ($status) {
                JobListingLifecycleStatus::Published => __('Active'),
                JobListingLifecycleStatus::Paused => __('Paused'),
                JobListingLifecycleStatus::Closed => __('Closed'),
                JobListingLifecycleStatus::Draft => __('Draft'),
            },
            'rows' => $rows,
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function applicationStats(): ?array
    {
        if (! $this->statsOpen || $this->statsKind !== 'applications' || $this->statsEmployerId === null) {
            return null;
        }

        $employer = $this->employer($this->statsEmployerId);

        return app(ApplicationBreakdown::class)->stats(
            JobApplication::query()->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employer->id)),
            $employer->company_name,
            false,
        );
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function applicationList(): ?array
    {
        if (! $this->listOpen || $this->statsKind !== 'applications' || $this->listFilter === null || $this->statsEmployerId === null) {
            return null;
        }

        $employer = $this->employer($this->statsEmployerId);

        return app(ApplicationBreakdown::class)->list(
            JobApplication::query()->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employer->id)),
            $this->listFilter,
        );
    }

    protected function navKey(): string
    {
        return match ($this->filter) {
            'pending' => 'employers-pending',
            'approved' => 'employers-approved',
            'rejected' => 'employers-rejected',
            'suspended' => 'employers-suspended',
            default => 'employers',
        };
    }
}
