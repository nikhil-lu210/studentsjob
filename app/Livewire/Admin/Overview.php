<?php

namespace App\Livewire\Admin;

use App\Enums\EmployerApprovalStatus;
use App\Enums\JobListingLifecycleStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\Employer;
use App\Models\Institution;
use App\Models\JobListing;
use App\Models\StudentProfile;
use Livewire\Component;

class Overview extends Component
{
    use InteractsWithPortal;

    public function render()
    {
        $pendingEmployers = Employer::query()
            ->with('user')
            ->where('approval_status', EmployerApprovalStatus::Pending)
            ->latest()
            ->limit(5)
            ->get();

        return $this->portalView(
            'livewire.admin.overview',
            'overview',
            'Dashboard',
            'Dashboard',
            [
                'institutionCount' => Institution::query()->count(),
                'activeInstitutionCount' => Institution::query()->where('is_active', true)->count(),
                'studentCount' => StudentProfile::query()->count(),
                'pendingEmployerCount' => Employer::query()->where('approval_status', EmployerApprovalStatus::Pending)->count(),
                'liveJobCount' => JobListing::query()->where('lifecycle_status', JobListingLifecycleStatus::Published)->count(),
                'pendingEmployers' => $pendingEmployers,
            ],
            'Super Admin',
        );
    }
}
