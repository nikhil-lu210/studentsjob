<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\Institution;
use App\Support\Admin\InstitutionCohortStats;
use Livewire\Component;

class InstituteShow extends Component
{
    use InteractsWithPortal;

    public Institution $institution;

    public bool $statsOpen = false;

    public function render()
    {
        $this->institution->loadCount('students');

        return $this->portalView(
            'livewire.admin.institute-show',
            'institutes',
            'Institutes',
            $this->institution->name,
            [
                'institution' => $this->institution,
                'cohort' => $this->statsOpen
                    ? app(InstitutionCohortStats::class)->forInstitution($this->institution)
                    : null,
            ],
            'Super Admin',
        );
    }
}
