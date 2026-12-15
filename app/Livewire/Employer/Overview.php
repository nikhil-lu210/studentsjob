<?php

namespace App\Livewire\Employer;

use App\Enums\EmployerInstitutionStatus;
use App\Enums\JobListingLifecycleStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Overview extends Component
{
    use InteractsWithPortal;

    public function render()
    {
        $employer = Auth::user()?->employer;
        $listings = $employer
            ? $employer->jobListings()->latest()->get()
            : collect();

        $pendingCollaborationCount = $employer?->isApproved()
            ? $employer->collaborations()->where('status', EmployerInstitutionStatus::Pending)->count()
            : 0;

        return $this->portalView(
            'livewire.employer.overview',
            'overview',
            'Dashboard',
            'Dashboard Summary',
            [
                'employer' => $employer,
                'listings' => $listings,
                'publishedCount' => $listings->where('lifecycle_status', JobListingLifecycleStatus::Published)->count(),
                'draftCount' => $listings->where('lifecycle_status', JobListingLifecycleStatus::Draft)->count(),
                'pendingCollaborationCount' => $pendingCollaborationCount,
            ],
            'Employer Portal',
        );
    }
}
