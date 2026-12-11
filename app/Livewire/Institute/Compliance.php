<?php

namespace App\Livewire\Institute;

use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\ComplianceRuleSet;
use Livewire\Component;

class Compliance extends Component
{
    use InteractsWithPortal;

    public function render()
    {
        $ruleSets = ComplianceRuleSet::query()
            ->with('rules')
            ->orderByDesc('effective_from')
            ->get();

        return $this->portalView(
            'livewire.institute.compliance',
            'compliance',
            'Compliance',
            'Rules',
            compact('ruleSets'),
            'Career Office',
        );
    }
}