<?php

namespace App\Providers;

use App\Http\Responses\LogoutResponse;
use App\Listeners\SendEmployerCollaborationRequests;
use App\Models\MailSetting;
use App\Models\User;
use App\Support\Auth\Impersonation;
use App\Support\Mail\DemoNotice;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Events\NotificationSending;
use App\Support\Student\StudentCanApply;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Event;
use Laravel\Fortify\Contracts\LogoutResponse as LogoutResponseContract;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->loadHelpers();
        $this->app->singleton(LogoutResponseContract::class, LogoutResponse::class);
    }

    /**
     * Recursively require all PHP helpers under app/Helpers.
     */
    protected function loadHelpers(): void
    {
        $helpersPath = app_path('Helpers');

        if (! is_dir($helpersPath)) {
            return;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($helpersPath, \FilesystemIterator::SKIP_DOTS)
        );

        /** @var \SplFileInfo $file */
        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                require_once $file->getPathname();
            }
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
        $this->configureDefaults();
        $this->configureGates();
        $this->warnIfRegistrationSupportEmailIsPlaceholder();

        Event::listen(Verified::class, SendEmployerCollaborationRequests::class);
        Event::listen(function (Logout $event): void {
            if (session()->has(Impersonation::SESSION_KEY)) {
                app()->instance(Impersonation::RESTORE, (int) session(Impersonation::SESSION_KEY));

                return;
            }

            if (app()->bound(Impersonation::RESTORE)) {
                app()->forgetInstance(Impersonation::RESTORE);
            }
        });

        Event::listen(function (NotificationSending $event) {
            if ($event->channel !== 'mail') {
                return null;
            }

            if ($event->notification instanceof ResetPassword || $event->notification instanceof VerifyEmail) {
                return null;
            }

            $settings = MailSetting::current();

            if ($settings === null) {
                return null;
            }

            $actor = auth()->user();

            if (! $settings->allowsSend($actor instanceof User ? $actor : null) || ! $settings->allowsReceive($event->notifiable)) {
                return false;
            }

            $settings->applyToConfig();

            return null;
        });

        Event::listen(function (MessageSending $event): void {
            DemoNotice::apply($event->message);
        });
    }

    protected function warnIfRegistrationSupportEmailIsPlaceholder(): void
    {
        if (! $this->app->environment('production')) {
            return;
        }

        $email = (string) config('registration.support_email');
        $placeholder = (string) config('registration.placeholder_support_email');

        if ($email === '' || $email === $placeholder) {
            Log::critical(
                'REGISTRATION_SUPPORT_EMAIL is still the placeholder ('.$placeholder.'). Set a real careers/support address before production traffic.'
            );
        }
    }

    protected function configureGates(): void
    {
        Gate::define('student-can-apply', fn (User $user): bool => StudentCanApply::check($user));
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
