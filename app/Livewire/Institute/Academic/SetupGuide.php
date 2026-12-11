<?php

namespace App\Livewire\Institute\Academic;

use App\Livewire\Concerns\InteractsWithPortal;
use Livewire\Component;

class SetupGuide extends Component
{
    use InteractsWithPortal;

    public function render()
    {
        return $this->portalView(
            'livewire.institute.academic.setup-guide',
            'academic-setup-guide',
            'Academic setup',
            'Setup guide',
            [],
            'Career Office',
        );
    }
}
