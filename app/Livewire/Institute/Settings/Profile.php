<?php

namespace App\Livewire\Institute\Settings;

use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\Institution;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Profile extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;

    public string $name = '';

    public string $supportEmail = '';

    public string $supportLabel = '';

    public function mount(): void
    {
        $institution = Auth::user()?->institution;

        if ($institution) {
            $this->name = $institution->name;
            $this->supportEmail = (string) ($institution->support_email ?? '');
            $this->supportLabel = (string) ($institution->support_label ?? '');
        }
    }

    public function save(): void
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'supportEmail' => ['nullable', 'email', 'max:255'],
            'supportLabel' => ['nullable', 'string', 'max:255'],
        ]);

        /** @var Institution $institution */
        $institution = Institution::query()
            ->whereKey($this->institutionId())
            ->firstOrFail();

        $institution->update([
            'name' => $data['name'],
            'support_email' => $data['supportEmail'] !== '' ? $data['supportEmail'] : null,
            'support_label' => $data['supportLabel'] !== '' ? $data['supportLabel'] : null,
        ]);

        $this->toast(__('Institution profile updated.'));
    }

    public function render()
    {
        return $this->portalView(
            'livewire.institute.settings.profile',
            'settings-profile',
            'Settings',
            'Institution profile',
            [],
            'Career Office',
        );
    }
}
