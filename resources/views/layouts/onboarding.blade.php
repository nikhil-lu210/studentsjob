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
<body
    class="min-h-screen bg-subtle text-ink font-sans antialiased flex flex-col overflow-x-hidden"
    x-data="{ toast: null }"
    x-init="
        window.addEventListener('portal-toast', event => {
            toast = event.detail?.message ?? event.detail?.[0]?.message ?? null;
            if (toast) setTimeout(() => toast = null, 3200);
        });
        document.addEventListener('livewire:init', () => {
            Livewire.on('portal-toast', (payload) => {
                toast = payload?.message ?? payload?.[0]?.message ?? null;
                if (toast) setTimeout(() => toast = null, 3200);
            });
        });
    "
>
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
                        {{ __('Log out') }}
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="flex-1 w-full">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
            {{ $slot }}
        </div>
    </main>

    <footer class="border-t border-hairline bg-paper">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 font-mono text-[11px] text-muted">
            <span>studentsjob.work // Institute-Verified Career Network</span>
            <span>{{ __('Secure onboarding') }}</span>
        </div>
    </footer>

    <div
        x-cloak
        x-show="toast"
        x-transition.opacity.duration.200ms
        class="fixed bottom-6 inset-x-0 z-50 flex justify-center px-4 pointer-events-none"
    >
        <div class="pointer-events-auto max-w-md rounded-xl border border-hairline bg-ink px-4 py-3 text-sm text-paper shadow-card">
            <span x-text="toast"></span>
        </div>
    </div>

    @fluxScripts
</body>
</html>
