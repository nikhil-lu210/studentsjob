<?php

namespace App\Http\Responses;

use App\Enums\Role;
use App\Models\User;
use App\Support\Auth\Impersonation;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\LogoutResponse as LogoutResponseContract;
use Laravel\Fortify\Fortify;

class LogoutResponse implements LogoutResponseContract
{
    public function toResponse($request)
    {
        $adminId = app()->bound(Impersonation::RESTORE) ? app(Impersonation::RESTORE) : null;

        if (app()->bound(Impersonation::RESTORE)) {
            app()->forgetInstance(Impersonation::RESTORE);
        }

        if (! $request->wantsJson() && is_int($adminId)) {
            $admin = User::query()->find($adminId);

            if ($admin !== null && $admin->banned_at === null && $admin->hasRole(Role::Superadmin->value)) {
                Auth::login($admin);
                $request->session()->regenerate();

                return redirect()->route('admin.overview');
            }
        }

        return $request->wantsJson()
            ? new JsonResponse('', 204)
            : redirect(Fortify::redirects('logout', '/'));
    }
}
