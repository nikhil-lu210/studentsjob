<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmployerApproved
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || ! $user->hasRole(Role::Employer->value)) {
            return $next($request);
        }

        if ($request->routeIs(
            'employer.overview',
            'verification.notice',
            'verification.verify',
            'verification.send',
            'logout',
            'profile.edit',
            'security.edit',
            'appearance.edit',
        )) {
            return $next($request);
        }

        $employer = $user->employer;

        if ($employer !== null && $employer->isApproved()) {
            return $next($request);
        }

        if ($request->expectsJson() || $request->header('X-Livewire') !== null) {
            abort(403, __('Your employer account is not approved to manage listings yet.'));
        }

        return redirect()->route('employer.overview');
    }
}
