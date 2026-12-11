<?php

namespace App\Livewire\Settings;

use App\Concerns\ProfileValidationRules;
use App\Enums\Role;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\User;
use App\Support\Auth\UniversityEmailGate;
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
    public function updateProfileInformation(UniversityEmailGate $universityEmailGate): void
    {
        $user = Auth::user();

        if (config('fortify.lowercase_usernames')) {
            $this->email = Str::lower($this->email);
        }

        if ($user->hasRole(Role::Student->value)) {
            $evaluation = $universityEmailGate->evaluate($this->email);

            if (! $evaluation->approved || $evaluation->normalizedEmail === null) {
                $this->addError('email', $evaluation->message);

                return;
            }

            $this->email = $evaluation->normalizedEmail;

            if (
                User::query()
                    ->where('email', $this->email)
                    ->whereKeyNot($user->id)
                    ->exists()
            ) {
                $this->addError('email', $universityEmailGate->defaultRejectionMessage());

                return;
            }

            $validated = $this->validate([
                'name' => $this->nameRules(),
                'email' => ['required', 'string', 'email', 'max:255'],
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

        return ! $user instanceof MustVerifyEmail || $user->hasVerifiedEmail();
    }
}
