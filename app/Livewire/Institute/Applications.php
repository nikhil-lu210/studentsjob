<?php

namespace App\Livewire\Institute;

use App\Enums\ApplicationStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Applications extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public string $filter = 'all';

    public function mount(): void
    {
        $this->filter = (string) request()->query('filter', 'all');
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;
        $term = trim($this->search);

        $applications = JobApplication::query()
            ->with(['studentProfile.user', 'jobListing.employer'])
            ->when($institutionId === null, fn ($q) => $q->whereRaw('1 = 0'))
            ->when($institutionId !== null, function ($query) use ($institutionId): void {
                $query->whereHas('studentProfile', function ($profile) use ($institutionId): void {
                    $profile->where('institution_id', $institutionId)
                        ->orWhereHas('user', fn ($user) => $user->where('institution_id', $institutionId));
                });
            })
            ->when($this->filter !== 'all', function ($query): void {
                $status = ApplicationStatus::tryFrom($this->filter);
                if ($status !== null) {
                    $query->where('status', $status);
                }
            })
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->whereHas('studentProfile.user', function ($user) use ($like): void {
                        $user->where('name', 'like', $like)
                            ->orWhere('email', 'like', $like);
                    })
                        ->orWhereHas('jobListing', function ($listing) use ($like): void {
                            $listing->where('title', 'like', $like)
                                ->orWhere('company_name', 'like', $like)
                                ->orWhereHas('employer', fn ($employer) => $employer->where('company_name', 'like', $like));
                        });
                });
            })
            ->latest()
            ->paginate($this->perPage);

        return $this->portalView(
            'livewire.institute.applications',
            'applications',
            'Applications',
            'Placements',
            compact('applications'),
            'Career Office',
        );
    }
}
