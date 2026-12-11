<?php

namespace App\Livewire\Settings;

use App\Livewire\Concerns\InteractsWithPortal;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Appearance settings')]
class Appearance extends Component
{
    use InteractsWithPortal;

    public function render()
    {
        return $this->portalView(
            'livewire.settings.appearance',
            'account-settings',
            'Settings',
            'Appearance',
            [],
            __('Account settings'),
        );
    }
}
