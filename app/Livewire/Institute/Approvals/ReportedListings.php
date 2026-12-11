<?php

namespace App\Livewire\Institute\Approvals;

use App\Actions\Employer\UnpublishJobListing;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\JobListingLifecycleStatus;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\JobListing;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class ReportedListings extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;
    use WithSearchableTable;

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

        $listings = JobListing::query()
            ->with(['employer', 'sector', 'reports'])
            ->when($institutionId === null, fn ($q) => $q->whereRaw('1 = 0'))
            ->when($institutionId !== null, function ($q) use ($institutionId): void {
                $q->whereHas('reports')
                    ->whereHas('employer.collaborations', function ($collab) use ($institutionId): void {
                        $collab->where('institution_id', $institutionId)
                            ->where('status', EmployerInstitutionStatus::Accepted);
                    });
            })
            ->when(trim($this->search) !== '', function ($q): void {
                $like = '%'.trim($this->search).'%';
                $q->where(function ($inner) use ($like): void {
                    $inner->where('title', 'like', $like)
                        ->orWhere('company_name', 'like', $like)
                        ->orWhereHas('employer', fn ($employer) => $employer->where('company_name', 'like', $like))
                        ->orWhereHas('reports', fn ($report) => $report->where('reason', 'like', $like));
                });
            })
            ->latest()
            ->paginate($this->perPage);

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