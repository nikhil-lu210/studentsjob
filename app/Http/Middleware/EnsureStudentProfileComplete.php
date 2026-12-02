<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use App\Livewire\Student\Onboarding;
use Closure;
use Illuminate\Http\Request;
use Livewire\Mechanisms\HandleRequests\EndpointResolver;
use Symfony\Component\HttpFoundation\Response;

class EnsureStudentProfileComplete
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->mustEnforce($request)) {
            return $next($request);
        }

        if ($this->isRequestAllowed($request)) {
            return $next($request);
        }

        if ($this->isLivewireUpdateRequest($request)) {
            abort(403, __('Complete your student profile to continue.'));
        }

        return redirect()->route('student.onboarding');
    }

    protected function mustEnforce(Request $request): bool
    {
        $user = $request->user();

        if ($user === null || ! $user->hasRole(Role::Student->value)) {
            return false;
        }

        $profile = $user->studentProfile;

        if ($profile?->isComplete()) {
            return false;
        }

        return true;
    }

    protected function isRequestAllowed(Request $request): bool
    {
        if ($request->routeIs(
            'student.onboarding',
            'student.documents.download',
            'verification.notice',
            'verification.verify',
            'verification.send',
            'logout',
        )) {
            return true;
        }

        if ($this->isLivewireInfrastructureRequest($request)) {
            return true;
        }

        if ($this->isLivewireUpdateRequest($request) && $this->livewireUpdateTargetsOnboardingOnly($request)) {
            return true;
        }

        return false;
    }

    protected function isLivewireInfrastructureRequest(Request $request): bool
    {
        $path = '/'.$request->path();

        return str_starts_with($path, EndpointResolver::prefix().'/upload-file')
            || str_contains($path, EndpointResolver::prefix().'/preview-file/');
    }

    protected function isLivewireUpdateRequest(Request $request): bool
    {
        return $request->is(ltrim(EndpointResolver::updatePath(), '/'));
    }

    protected function livewireUpdateTargetsOnboardingOnly(Request $request): bool
    {
        $components = $request->input('components', []);

        if (! is_array($components) || $components === []) {
            return false;
        }

        foreach ($components as $componentPayload) {
            if (! is_array($componentPayload)) {
                return false;
            }

            $snapshot = json_decode((string) ($componentPayload['snapshot'] ?? ''), true);

            if (! is_array($snapshot) || ! $this->snapshotIsOnboarding($snapshot)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param  array<string, mixed>  $snapshot
     */
    protected function snapshotIsOnboarding(array $snapshot): bool
    {
        $name = strtolower((string) data_get($snapshot, 'memo.name', ''));

        if (str_contains($name, 'onboarding')) {
            return true;
        }

        $memo = $snapshot['memo'] ?? [];
        foreach ($memo as $value) {
            if (is_string($value) && str_contains($value, Onboarding::class)) {
                return true;
            }
        }

        $encoded = strtolower(json_encode($snapshot, JSON_THROW_ON_ERROR));

        return str_contains($encoded, 'student.onboarding')
            || str_contains($encoded, class_basename(Onboarding::class));
    }
}
