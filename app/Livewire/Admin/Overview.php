<?php

namespace App\Livewire\Admin;

use App\Enums\EmployerApprovalStatus;
use App\Enums\JobListingLifecycleStatus;
use App\Enums\Role;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\Employer;
use App\Models\Institution;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Admin\InstitutionCohortStats;
use Livewire\Component;
use Spatie\Permission\Models\Role as RoleModel;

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

        $employerCounts = Employer::query()->get(['approval_status'])
            ->countBy(fn (Employer $employer): string => $employer->approval_status?->value ?? '');
        $jobCounts = JobListing::query()->get(['lifecycle_status'])
            ->countBy(fn (JobListing $listing): string => $listing->lifecycle_status?->value ?? '');

        return $this->portalView(
            'livewire.admin.overview',
            'overview',
            'Dashboard',
            'Dashboard',
            [
                'institutionCount' => Institution::query()->count(),
                'activeInstitutionCount' => Institution::query()->where('is_active', true)->count(),
                'studentCount' => StudentProfile::query()->count(),
                'alumniCount' => $this->roleCount(Role::Alumni->value),
                'pendingEmployerCount' => (int) ($employerCounts[EmployerApprovalStatus::Pending->value] ?? 0),
                'employerTotal' => (int) $employerCounts->sum(),
                'employerCounts' => collect(EmployerApprovalStatus::cases())->map(fn (EmployerApprovalStatus $status): array => [
                    'label' => $status->label(),
                    'value' => (int) ($employerCounts[$status->value] ?? 0),
                    'url' => route('admin.employers', ['filter' => $status->value]),
                ])->all(),
                'jobTotal' => (int) $jobCounts->sum(),
                'jobCounts' => collect(JobListingLifecycleStatus::cases())->map(fn (JobListingLifecycleStatus $status): array => [
                    'label' => $status === JobListingLifecycleStatus::Published ? __('Active') : $status->label(),
                    'value' => (int) ($jobCounts[$status->value] ?? 0),
                    'url' => route('admin.jobs', ['filter' => $status->value]),
                ])->all(),
                'pendingEmployers' => $pendingEmployers,
                'applicationStats' => app(InstitutionCohortStats::class)->forPlatform(),
            ],
            'Super Admin',
        );
    }

    protected function roleCount(string $role): int
    {
        if (! RoleModel::query()->where('name', $role)->where('guard_name', 'web')->exists()) {
            return 0;
        }

        return User::role($role)->count();
    }
}
