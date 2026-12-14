<?php

namespace App\Livewire\Institute;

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

class Vacancies extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;
    use WithSearchableTable;

    public string $filter = 'published';

    public string $source = 'all';

    public function mount(): void
    {
        $this->filter = (string) request()->query('filter', 'published');
        $this->source = request()->query('source') === 'office' ? 'office' : 'all';
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function updatedSource(): void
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
        Gate::authorize('unpublish', $listing);

        $action->handle($listing, Auth::user(), JobListingLifecycleStatus::Paused->value);
        $this->toast(__('Listing unpublished.'));
    }

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;
        $user = Auth::user();
        $encoder = app(JobIdEncoder::class);

        $listings = JobListing::query()
            ->with(['employer', 'sector', 'creator'])
            ->withHiredCount()
            ->when($institutionId === null, fn ($q) => $q->whereRaw('1 = 0'))
            ->when($institutionId !== null, function ($q) use ($institutionId): void {
                $q->where(function ($inner) use ($institutionId): void {
                    $inner->where('posted_by_institution_id', $institutionId)
                        ->orWhereHas('employer.collaborations', function ($collab) use ($institutionId): void {
                            $collab->where('institution_id', $institutionId)
                                ->where('status', EmployerInstitutionStatus::Accepted);
                        });
                });
            })
            ->when($this->source === 'office' && $institutionId !== null, function ($q) use ($institutionId): void {
                $q->where('posted_by_institution_id', $institutionId);
            })
            ->when($this->filter !== 'all', function ($q): void {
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
            'livewire.institute.vacancies',
            'vacancies',
            'Vacancies',
            'Listings',
            [
                'listings' => $listings,
                'encoder' => $encoder,
                'canManage' => fn (JobListing $listing): bool => $user !== null && Gate::forUser($user)->allows('update', $listing),
                'canUnpublish' => fn (JobListing $listing): bool => $user !== null && Gate::forUser($user)->allows('unpublish', $listing),
                'showUnregistered' => fn (JobListing $listing): bool => $user !== null && Gate::forUser($user)->allows('seeUnregisteredCompany', $listing),
            ],
            'Career Office',
        );
    }
}
