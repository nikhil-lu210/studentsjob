<?php

namespace App\Livewire\Institute;

use App\Enums\ApplicationStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Applications extends Component
{
    use InteractsWithPortal;

    public string $filter = 'all';

    public function mount(): void
    {
        $this->filter = (string) request()->query('filter', 'all');
    }

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;

        $applications = collect();

        if ($institutionId !== null) {
            $query = JobApplication::query()
                ->with(['studentProfile.user', 'jobListing'])
                ->whereHas('studentProfile', function ($profile) use ($institutionId): void {
                    $profile->where('institution_id', $institutionId)
                        ->orWhereHas('user', fn ($user) => $user->where('institution_id', $institutionId));
                })
                ->latest();

            if ($this->filter !== 'all') {
                $status = ApplicationStatus::tryFrom($this->filter);
                if ($status !== null) {
                    $query->where('status', $status);
                }
            }

            $applications = $query->limit(200)->get();
        }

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