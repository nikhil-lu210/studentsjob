<?php

namespace App\Livewire\Institute;

use App\Actions\Employer\UnpublishJobListing;
use App\Enums\JobListingLifecycleStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\JobListing;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Jobs extends Component
{
    use InteractsWithPortal;

    public string $filter = 'published';

    public function mount(): void
    {
        $this->filter = (string) request()->query('filter', 'published');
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
        $query = JobListing::query()->with(['employer', 'sector', 'reports'])->latest();

        if ($this->filter === 'reported') {
            $query->whereHas('reports');
        } elseif ($this->filter !== 'all') {
            $status = JobListingLifecycleStatus::tryFrom($this->filter);
            if ($status !== null) {
                $query->where('lifecycle_status', $status);
            }
        }

        return $this->portalView(
            'livewire.institute.jobs',
            'jobs',
            'Jobs',
            'Jobs Workspace',
            [
                'listings' => $query->get(),
                'encoder' => app(JobIdEncoder::class),
            ],
            'Institute Admin',
        );
    }
}
