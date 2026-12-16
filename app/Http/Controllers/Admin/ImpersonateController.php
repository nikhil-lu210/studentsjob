<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Auth\Impersonation;
use Illuminate\Http\RedirectResponse;

class ImpersonateController extends Controller
{
    public function __invoke(User $user): RedirectResponse
    {
        Impersonation::start(request()->user(), $user);

        return redirect()->route(Impersonation::homeRoute($user));
    }
}
