<?php

namespace App\Livewire\Institute;

use App\Actions\Employer\UnpublishJobListing;
use App\Enums\EmployerInstitutionStatus;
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

        $listing = JobListing::query()->with('employer')->findOrFail($id);

        $institutionId = Auth::user()?->institution_id;

        if ($institutionId === null) {
            abort(403);
        }

        if ($listing->employer === null) {
            abort(403);
        }

        $hasAcceptedCollaboration = $listing->employer
            ->collaborations()
            ->where('institution_id', $institutionId)
            ->where('status', EmployerInstitutionStatus::Accepted)
            ->exists();

        if (! $hasAcceptedCollaboration) {
            abort(403);
        }

        $action->handle($listing, Auth::user(), JobListingLifecycleStatus::Paused->value);
        $this->toast(__('Listing unpublished.'));
    }

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;

        if ($institutionId === null) {
            return $this->portalView(
                'livewire.institute.jobs',
                'jobs',
                'Jobs',
                'Jobs Workspace',
                [
                    'listings' => collect(),
                    'encoder' => app(JobIdEncoder::class),
                ],
                'Institute Admin',
            );
        }

        $query = JobListing::query()
            ->with(['employer', 'sector', 'reports'])
            ->whereHas('employer.collaborations', function ($q) use ($institutionId): void {
                $q->where('institution_id', $institutionId)
                    ->where('status', EmployerInstitutionStatus::Accepted);
            })
            ->latest();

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
