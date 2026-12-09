<?php

namespace App\Livewire\Employer;

use App\Actions\Employer\PublishJobListing;
use App\Actions\Employer\UnpublishJobListing;
use App\Enums\JobListingLifecycleStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\JobListing;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class Jobs extends Component
{
    use InteractsWithPortal;

    public string $filter = 'all';

    public function mount(): void
    {
        $this->filter = (string) request()->query('filter', 'all');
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
        $query = $employer
            ? $employer->jobListings()->latest()
            : JobListing::query()->whereRaw('1 = 0');

        if ($this->filter !== 'all') {
            $status = JobListingLifecycleStatus::tryFrom($this->filter);
            if ($status !== null) {
                $query->where('lifecycle_status', $status);
            }
        }

        return $this->portalView(
            'livewire.employer.jobs',
            'jobs',
            'Jobs',
            'Jobs Workspace',
            [
                'employer' => $employer,
                'listings' => $query->get(),
                'encoder' => app(JobIdEncoder::class),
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
}
