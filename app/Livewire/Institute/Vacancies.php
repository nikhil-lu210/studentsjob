<?php

namespace App\Livewire\Institute;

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

class Vacancies extends Component
{
    use BelongsToInstitution;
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
        Gate::authorize('unpublish', $listing);

        $action->handle($listing, Auth::user(), JobListingLifecycleStatus::Paused->value);
        $this->toast(__('Listing unpublished.'));
    }

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;
        $user = Auth::user();

        if ($institutionId === null) {
            return $this->portalView(
                'livewire.institute.vacancies',
                'vacancies',
                'Vacancies',
                'Listings',
                [
                    'listings' => collect(),
                    'encoder' => app(JobIdEncoder::class),
                    'canManage' => fn (): bool => false,
                ],
                'Career Office',
            );
        }

        $query = JobListing::query()
            ->with(['employer', 'sector'])
            ->whereHas('employer.collaborations', function ($q) use ($institutionId): void {
                $q->where('institution_id', $institutionId)
                    ->where('status', EmployerInstitutionStatus::Accepted);
            })
            ->latest();

        if ($this->filter !== 'all') {
            $status = JobListingLifecycleStatus::tryFrom($this->filter);
            if ($status !== null) {
                $query->where('lifecycle_status', $status);
            }
        }

        return $this->portalView(
            'livewire.institute.vacancies',
            'vacancies',
            'Vacancies',
            'Listings',
            [
                'listings' => $query->get(),
                'encoder' => app(JobIdEncoder::class),
                'canManage' => fn (JobListing $listing): bool => $user !== null && Gate::forUser($user)->allows('unpublish', $listing),
            ],
            'Career Office',
        );
    }
}
