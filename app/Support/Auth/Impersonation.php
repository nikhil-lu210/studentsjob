<?php

namespace App\Support\Auth;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class Impersonation
{
    public const SESSION_KEY = 'impersonator_id';

    public const RESTORE = 'impersonation.restore';

    public static function isActive(): bool
    {
        return session()->has(self::SESSION_KEY);
    }

    public static function logoutLabel(?string $default = null): string
    {
        if (self::isActive()) {
            return __('Logout & Go back to Superadmin');
        }

        return $default ?? __('Sign out');
    }

    public static function start(User $actor, User $target): void
    {
        abort_unless($actor->hasRole(Role::Superadmin->value), 403);
        abort_if(self::isActive(), 403);
        abort_if($target->is($actor) || $target->hasRole(Role::Superadmin->value), 403);

        if ($target->banned_at !== null) {
            throw ValidationException::withMessages([
                'impersonate' => __('This account is suspended.'),
            ]);
        }

        $adminId = $actor->id;

        activity()
            ->causedBy($actor)
            ->performedOn($target)
            ->log('impersonation.started');

        Auth::login($target);
        session()->regenerate();
        session()->put(self::SESSION_KEY, $adminId);
    }

    public static function homeRoute(User $user): string
    {
        foreach (Role::cases() as $role) {
            if ($user->hasRole($role->value)) {
                return $role->homeRoute();
            }
        }

        return 'home';
    }
}
