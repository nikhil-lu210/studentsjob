<?php

namespace App\Livewire\Admin;

use App\Actions\Employer\UnpublishJobListing;
use App\Enums\ApplicationStatus;
use App\Enums\JobListingLifecycleStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Support\Admin\ApplicationBreakdown;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Jobs extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public string $filter = 'published';

    public bool $statsOpen = false;

    public bool $listOpen = false;

    public ?string $listFilter = null;

    public ?int $statsListingId = null;

    public function mount(): void
    {
        $filter = (string) request()->query('filter', 'published');
        $allowed = ['all', 'published', 'paused', 'closed', 'draft', 'reported'];
        $this->filter = in_array($filter, $allowed, true) ? $filter : 'published';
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

    public function openListingApplications(int $listingId, bool $hired = false): void
    {
        if (! JobListing::query()->whereKey($listingId)->exists()) {
            abort(404);
        }

        $this->statsListingId = $listingId;
        $this->listFilter = $hired ? 'accepted' : null;
        $this->listOpen = $hired;
        $this->statsOpen = true;
    }

    public function openApplicationList(string $filter): void
    {
        if ($this->statsListingId === null || ! array_key_exists($filter, app(ApplicationBreakdown::class)->filters())) {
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
        $action->handle($listing, Auth::user(), JobListingLifecycleStatus::Paused->value);
        $this->toast(__('Listing unpublished.'));
    }

    public function render()
    {
        $encoder = app(JobIdEncoder::class);

        $listings = JobListing::query()
            ->with(['employer', 'sector', 'reports', 'postedByInstitution'])
            ->withCount([
                'applications',
                'applications as hired_count' => fn ($query) => $query->where('status', ApplicationStatus::Accepted->value),
            ])
            ->when($this->filter === 'reported', fn ($q) => $q->whereHas('reports'))
            ->when($this->filter !== 'all' && $this->filter !== 'reported', function ($q): void {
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

        $applications = $this->statsListingId === null
            ? null
            : JobApplication::query()->where('job_listing_id', $this->statsListingId);
        $listingTitle = $this->statsListingId === null
            ? ''
            : (string) JobListing::query()->whereKey($this->statsListingId)->value('title');

        return $this->portalView(
            'livewire.admin.jobs',
            $this->navKey(),
            'Jobs',
            'Jobs',
            [
                'listings' => $listings,
                'encoder' => $encoder,
                'applicationStats' => $applications !== null && $this->statsOpen
                    ? app(ApplicationBreakdown::class)->stats($applications, $listingTitle, false, true, false)
                    : null,
                'applicationList' => $applications !== null && $this->listOpen && $this->listFilter !== null
                    ? app(ApplicationBreakdown::class)->list($applications, $this->listFilter, true, false)
                    : null,
            ],
            'Super Admin',
        );
    }

    protected function navKey(): string
    {
        return match ($this->filter) {
            'published' => 'jobs-published',
            'paused' => 'jobs-paused',
            'closed' => 'jobs-closed',
            'draft' => 'jobs-draft',
            'reported' => 'jobs-reported',
            default => 'jobs',
        };
    }
}