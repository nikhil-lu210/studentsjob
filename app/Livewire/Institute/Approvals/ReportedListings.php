<?php

namespace App\Livewire\Institute\Approvals;

use App\Actions\Employer\UnpublishJobListing;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\JobListingLifecycleStatus;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\JobListing;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class ReportedListings extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;

    public function unpublish(string $hash, JobIdEncoder $encoder, UnpublishJobListing $action): void
    {
        $id = $encoder->decode($hash);

        if ($id === null) {
            abort(404);
        }

        $listing = JobListing::query()
            ->whereHas('reports')
            ->findOrFail($id);

        Gate::authorize('unpublish', $listing);

        $action->handle($listing, Auth::user(), JobListingLifecycleStatus::Paused->value);
        $this->toast(__('Listing unpublished.'));
    }

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;
        $user = Auth::user();

        $listings = collect();

        if ($institutionId !== null) {
            $listings = JobListing::query()
                ->with(['employer', 'sector', 'reports'])
                ->whereHas('reports')
                ->whereHas('employer.collaborations', function ($q) use ($institutionId): void {
                    $q->where('institution_id', $institutionId)
                        ->where('status', EmployerInstitutionStatus::Accepted);
                })
                ->latest()
                ->get();
        }

        return $this->portalView(
            'livewire.institute.approvals.reported-listings',
            'approvals-reported',
            'Approvals',
            'Reported listings',
            [
                'listings' => $listings,
                'encoder' => app(JobIdEncoder::class),
                'canManage' => fn (JobListing $listing): bool => $user !== null && Gate::forUser($user)->allows('unpublish', $listing),
            ],
            'Career Office',
        );
    }
}
