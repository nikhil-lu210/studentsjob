<?php

namespace App\Livewire\Institute\Academic;

use App\Livewire\Concerns\InteractsWithPortal;
use Livewire\Component;

class Courses extends Component
{
    use InteractsWithPortal;

    public function render()
    {
        return $this->portalView(
            'livewire.institute.academic.courses',
            'academic-courses',
            'Academic setup',
            'Courses',
            [],
            'Career Office',
        );
    }
}