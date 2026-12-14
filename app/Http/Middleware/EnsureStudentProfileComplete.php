<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use App\Support\Academic\SyncStudentLifecycle;
use App\Livewire\Settings\DeleteUserForm;
use App\Livewire\Settings\Profile as SettingsProfile;
use App\Livewire\Settings\Security as SettingsSecurity;
use App\Livewire\Student\Onboarding;
use Closure;
use Illuminate\Http\Request;
use Livewire\Mechanisms\HandleComponents\Checksum;
use Livewire\Mechanisms\HandleComponents\CorruptComponentPayloadException;
use Livewire\Mechanisms\HandleRequests\EndpointResolver;
use Symfony\Component\HttpFoundation\Response;

class EnsureStudentProfileComplete
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $profile = $user?->studentProfile;

        if ($user !== null && $profile !== null && $user->hasRole(Role::Student->value)) {
            app(SyncStudentLifecycle::class)->promoteIfFinished($profile);
        }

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
            'profile.edit',
            'security.edit',
            'appearance.edit',
        )) {
            return true;
        }

        if ($this->isLivewireInfrastructureRequest($request)) {
            return true;
        }

        if ($this->isLivewireUpdateRequest($request) && $this->livewireUpdateTargetsExemptComponentsOnly($request)) {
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

    protected function livewireUpdateTargetsExemptComponentsOnly(Request $request): bool
    {
        $components = $request->input('components', []);

        if (! is_array($components) || $components === []) {
            return false;
        }

        foreach ($components as $componentPayload) {
            if (! is_array($componentPayload)) {
                return false;
            }

            if (! $this->componentPayloadIsExempt($componentPayload)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param  array<string, mixed>  $componentPayload
     */
    protected function componentPayloadIsExempt(array $componentPayload): bool
    {
        $snapshotRaw = $componentPayload['snapshot'] ?? null;

        if (! is_string($snapshotRaw) || $snapshotRaw === '') {
            return false;
        }

        $snapshot = json_decode($snapshotRaw, true);

        if (! is_array($snapshot)) {
            return false;
        }

        try {
            Checksum::verify($snapshot);
        } catch (CorruptComponentPayloadException) {
            return false;
        }

        $name = (string) data_get($snapshot, 'memo.name', '');

        return $name !== '' && $this->livewireComponentNameIsExempt($name);
    }

    /**
     * @return list<string>
     */
    protected function exemptLivewireComponentNames(): array
    {
        return [
            ...$this->onboardingLivewireComponentNames(),
            ...$this->settingsLivewireComponentNames(),
        ];
    }

    /**
     * @return list<string>
     */
    protected function onboardingLivewireComponentNames(): array
    {
        return [
            Onboarding::class,
            'student.onboarding',
            class_basename(Onboarding::class),
        ];
    }

    /**
     * @return list<string>
     */
    protected function settingsLivewireComponentNames(): array
    {
        return [
            SettingsProfile::class,
            'settings.profile',
            class_basename(SettingsProfile::class),
            SettingsSecurity::class,
            'settings.security',
            class_basename(SettingsSecurity::class),
            DeleteUserForm::class,
            'settings.delete-user-form',
            class_basename(DeleteUserForm::class),
        ];
    }

    protected function livewireComponentNameIsExempt(string $name): bool
    {
        return in_array($name, $this->exemptLivewireComponentNames(), true);
    }
}
