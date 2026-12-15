<?php

namespace App\Livewire\Admin;

use App\Actions\Employer\UnpublishJobListing;
use App\Enums\JobListingLifecycleStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\JobListing;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Jobs extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public string $filter = 'published';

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
            ->with(['employer', 'sector', 'reports'])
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

        return $this->portalView(
            'livewire.admin.jobs',
            $this->navKey(),
            'Jobs',
            'Jobs',
            [
                'listings' => $listings,
                'encoder' => $encoder,
            ],
            'Super Admin',
        );
    }

    protected function navKey(): string
    {
        return match ($this->filter) {
            'published' => 'jobs-published',
            'paused' => 'jobs-paused',
            'reported' => 'jobs-reported',
            default => 'jobs',
        };
    }
}