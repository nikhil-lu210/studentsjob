<?php

namespace App\Livewire\Settings;

use App\Concerns\ProfileValidationRules;
use App\Enums\Role;
use App\Livewire\Concerns\InteractsWithPortal;
use Flux\Flux;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Profile settings')]
class Profile extends Component
{
    use InteractsWithPortal;
    use ProfileValidationRules;

    public string $name = '';

    public string $email = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    public function render()
    {
        return $this->portalView(
            'livewire.settings.profile',
            'account-settings',
            'Settings',
            'Account',
            [],
            __('Account settings'),
        );
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        if (config('fortify.lowercase_usernames')) {
            $this->email = Str::lower($this->email);
        }

        if ($user->hasAnyRole([Role::Student->value, Role::Alumni->value])) {
            if (Str::lower(trim($this->email)) !== Str::lower($user->email)) {
                $this->email = $user->email;
                $this->addError('email', __('Students cannot change their email. Contact your institute.'));

                return;
            }

            $this->email = $user->email;
            $validated = $this->validate([
                'name' => $this->nameRules(),
            ]);
        } else {
            $validated = $this->validate($this->profileRules($user->id));
        }

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        Flux::toast(variant: 'success', text: __('Profile updated.'));
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Flux::toast(text: __('A new verification link has been sent to your email address.'));
    }

    #[Computed]
    public function hasUnverifiedEmail(): bool
    {
        $user = Auth::user();

        return $user instanceof MustVerifyEmail && ! $user->hasVerifiedEmail();
    }

    #[Computed]
    public function showDeleteUser(): bool
    {
        $user = Auth::user();

        if ($user->hasAnyRole([Role::Student->value, Role::Alumni->value])) {
            return false;
        }

        return ! $user instanceof MustVerifyEmail || $user->hasVerifiedEmail();
    }

    #[Computed]
    public function locksInstitutionAccount(): bool
    {
        return Auth::user()->hasAnyRole([Role::Student->value, Role::Alumni->value]);
    }
}
