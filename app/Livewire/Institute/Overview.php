<?php

namespace App\Livewire\Institute;

use App\Livewire\Concerns\InteractsWithPortal;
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

        $pendingActivation = $institution && (
            ! $institution->is_active
            || ! $institution->emailDomains()->where('is_active', true)->exists()
        );

        return $this->portalView(
            'livewire.institute.overview',
            'overview',
            'Dashboard',
            'Overview',
            [
                'institution' => $institution,
                'pendingActivation' => $pendingActivation,
                'counts' => $counts,
            ],
            'Career Office',
        );
    }
}