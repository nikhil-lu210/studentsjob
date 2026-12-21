<?php

namespace App\Livewire\Institute;

use App\Enums\EmployerInstitutionStatus;
use App\Enums\JobListingLifecycleStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\EmployerInstitution;
use App\Models\JobListing;
use App\Support\Admin\InstitutionCohortStats;
use App\Support\Institute\InstituteActionCounts;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Overview extends Component
{
    use InteractsWithPortal;

    public function render()
    {
        $user = Auth::user();
        $institution = $user?->institution;
        $counts = InstituteActionCounts::for($user?->institution_id);

        $pendingActivation = $institution && ! $institution->is_active;
        $cohort = $institution === null
            ? null
            : app(InstitutionCohortStats::class)->forInstitution($institution);

        return $this->portalView(
            'livewire.institute.overview',
            'overview',
            'Dashboard',
            'Overview',
            [
                'institution' => $institution,
                'pendingActivation' => $pendingActivation,
                'counts' => $counts,
                'cohort' => $cohort,
                'vacancyCounts' => $this->vacancyCounts($user?->institution_id),
                'partnerCounts' => $this->partnerCounts($user?->institution_id),
            ],
            'Career Office',
        );
    }

    /**
     * @return list<array{label: string, value: int, url: string}>
     */
    protected function vacancyCounts(?int $institutionId): array
    {
        $counts = JobListing::query()
            ->when($institutionId === null, fn ($query) => $query->whereRaw('1 = 0'))
            ->when($institutionId !== null, function ($query) use ($institutionId): void {
                $query->where(function ($inner) use ($institutionId): void {
                    $inner->where('posted_by_institution_id', $institutionId)
                        ->orWhereHas('employer.collaborations', function ($collab) use ($institutionId): void {
                            $collab->where('institution_id', $institutionId)
                                ->where('status', EmployerInstitutionStatus::Accepted);
                        });
                });
            })
            ->get(['lifecycle_status'])
            ->countBy(fn (JobListing $listing): string => $listing->lifecycle_status?->value ?? '');

        return collect(JobListingLifecycleStatus::cases())->map(fn (JobListingLifecycleStatus $status): array => [
            'label' => $status === JobListingLifecycleStatus::Published ? __('Active') : $status->label(),
            'value' => (int) ($counts[$status->value] ?? 0),
            'url' => route('institute.vacancies', ['filter' => $status->value]),
        ])->all();
    }

    /**
     * @return list<array{label: string, value: int, url: string}>
     */
    protected function partnerCounts(?int $institutionId): array
    {
        $counts = EmployerInstitution::query()
            ->when($institutionId === null, fn ($query) => $query->whereRaw('1 = 0'))
            ->when($institutionId !== null, fn ($query) => $query->where('institution_id', $institutionId))
            ->get(['status'])
            ->countBy(fn (EmployerInstitution $row): string => $row->status?->value ?? '');

        return [
            [
                'label' => __('Accepted'),
                'value' => (int) ($counts[EmployerInstitutionStatus::Accepted->value] ?? 0),
                'url' => route('institute.employers'),
            ],
            [
                'label' => __('Pending'),
                'value' => (int) ($counts[EmployerInstitutionStatus::Pending->value] ?? 0),
                'url' => route('institute.approvals.employers'),
            ],
            [
                'label' => __('Rejected'),
                'value' => (int) ($counts[EmployerInstitutionStatus::Rejected->value] ?? 0),
                'url' => null,
            ],
            [
                'label' => __('Ended'),
                'value' => (int) ($counts[EmployerInstitutionStatus::Ended->value] ?? 0),
                'url' => null,
            ],
        ];
    }
}
