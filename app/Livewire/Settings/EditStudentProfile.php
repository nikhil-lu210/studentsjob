<?php

namespace App\Livewire\Settings;

use App\Enums\Role;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\StudentProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Student profile')]
class EditStudentProfile extends Component
{
    use InteractsWithPortal;

    public string $house_address = '';

    public string $phone = '';

    public string $secondary_phone = '';

    public string $emergency_contact_name = '';

    public string $emergency_contact_phone = '';

    public string $preferred_contact_method = '';

    public function mount(): void
    {
        $user = Auth::user();

        abort_unless($user->hasAnyRole([Role::Student->value, Role::Alumni->value]), 403);

        $profile = $user->studentProfile;

        if ($profile === null || ! $profile->isComplete()) {
            $this->redirect(route('student.onboarding'), navigate: true);

            return;
        }

        $this->house_address = (string) $profile->house_address;
        $this->phone = (string) $profile->phone;
        $this->secondary_phone = (string) $profile->secondary_phone;
        $this->emergency_contact_name = (string) $profile->emergency_contact_name;
        $this->emergency_contact_phone = (string) $profile->emergency_contact_phone;
        $this->preferred_contact_method = (string) $profile->preferred_contact_method;
    }

    public function save(): void
    {
        $profile = $this->profile();

        if ($profile === null) {
            $this->redirect(route('student.onboarding'), navigate: true);

            return;
        }

        $validated = $this->validate([
            'house_address' => ['required', 'string', 'max:500'],
            'phone' => ['required', 'string', 'max:32'],
            'secondary_phone' => ['required', 'string', 'max:32'],
            'emergency_contact_name' => ['required', 'string', 'max:255'],
            'emergency_contact_phone' => ['required', 'string', 'max:32'],
            'preferred_contact_method' => ['required', Rule::in(['email', 'phone', 'whatsapp'])],
        ]);

        $profile->update($validated);

        $this->toast(__('Profile saved.'));
    }

    public function render()
    {
        $profile = $this->profile()?->loadMissing(['institution', 'degreeType', 'program', 'academicSession']);

        return $this->portalView(
            'livewire.settings.student-profile',
            'student-profile',
            __('Settings'),
            __('Student profile'),
            ['profile' => $profile],
            __('Student profile'),
        );
    }

    protected function profile(): ?StudentProfile
    {
        return Auth::user()?->studentProfile;
    }
}
