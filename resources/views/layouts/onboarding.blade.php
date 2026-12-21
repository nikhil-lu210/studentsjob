<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    @include('partials.head', ['title' => $title ?? __('Student onboarding')])
    <style>[x-cloak]{display:none!important}</style>
    <script>
        window.Flux = window.Flux || {};
        window.Flux.appearance = 'light';
    </script>
</head>
<body class="min-h-screen bg-subtle text-ink font-sans antialiased flex flex-col overflow-x-hidden">
    <header class="sticky top-0 z-30 w-full bg-paper/90 backdrop-blur-md border-b border-hairline shadow-soft">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <x-brand />
            <div class="flex items-center gap-2 sm:gap-3">
                <span class="hidden sm:inline font-mono text-[11px] uppercase tracking-wider text-muted">
                    {{ __('Profile setup') }}
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-mono text-ink bg-paper border border-hairline rounded-lg shadow-soft hover:border-ink transition-all"
                    >
                        {{ \App\Support\Auth\Impersonation::logoutLabel(__('Log out')) }}
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="flex-1 w-full">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 sm:py-10 space-y-4">
            <x-portal.sim-verification-notice />
            {{ $slot }}
        </div>
    </main>

    <footer class="border-t border-hairline bg-paper">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 font-mono text-[11px] text-muted">
            <span>studentsjob.work // Simulated campus review</span>
            <span>{{ __('Secure onboarding') }}</span>
        </div>
    </footer>

    <x-portal.toast />

    @fluxScripts
    @include('partials.form-enhanced-controls')
</body>
</html>
