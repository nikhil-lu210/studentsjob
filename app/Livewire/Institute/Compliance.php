<?php

namespace App\Livewire\Institute;

use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\ComplianceRuleSet;
use Livewire\Component;

class Compliance extends Component
{
    use InteractsWithPortal;
    use WithSearchableTable;

    public function render()
    {
        $term = trim($this->search);

        $ruleSets = ComplianceRuleSet::query()
            ->withCount('rules')
            ->with('rules')
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('label', 'like', $like)
                        ->orWhere('version', 'like', $like);
                });
            })
            ->orderByDesc('effective_from')
            ->paginate($this->perPage);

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
