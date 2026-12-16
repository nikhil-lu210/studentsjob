@props([
    'breadcrumbPrefix' => 'PORTAL',
    'breadcrumbParent' => 'Overview',
    'breadcrumbChild' => 'Dashboard Summary',
    'pill' => null,
    'userName' => null,
    'userEmail' => null,
    'userInitials' => 'U',
])

<header class="sticky top-0 z-30 bg-paper/95 backdrop-blur-md border-b border-hairline shadow-soft">
    <div class="h-16 px-4 sm:px-6 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <button
                type="button"
                class="lg:hidden p-2.5 rounded-lg border border-hairline bg-paper shadow-soft text-ink"
                @click="sidebarOpen = true"
                aria-label="Open Sidebar"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>

            <div class="min-w-0">
                <div class="font-mono text-[10px] uppercase tracking-widest text-muted">{{ $breadcrumbPrefix }}</div>
                <div class="flex items-center gap-2 min-w-0">
                    <span class="font-medium text-ink truncate">{{ $breadcrumbParent }}</span>
                    <span class="text-hairline hidden sm:inline">/</span>
                    <span class="font-mono text-xs text-muted hidden md:inline truncate">{{ $breadcrumbChild }}</span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2 sm:gap-3">
            @php
                $searchUser = auth()->user();
                $searchAction = match (true) {
                    $searchUser?->hasRole('superadmin') => route('admin.students'),
                    $searchUser?->hasRole('institute') => route('institute.students'),
                    $searchUser?->hasRole('employer') && $searchUser->employer?->isApproved() => route('employer.jobs'),
                    $searchUser?->hasAnyRole(['student', 'alumni']) => route('student.jobs'),
                    default => null,
                };
            @endphp
            @if ($searchAction)
                <form method="GET" action="{{ $searchAction }}" class="hidden md:block">
                    <input
                        type="search"
                        name="search"
                        placeholder="{{ __('Search…') }}"
                        class="w-56 lg:w-72 h-10 rounded-lg border border-hairline bg-paper px-3 text-sm shadow-soft focus:outline-none focus:border-ink"
                    />
                </form>
            @endif

            @if ($pill)
                <span class="hidden sm:inline-flex font-mono text-[10px] px-2.5 py-1 rounded-lg border border-hairline bg-subtle text-ink">
                    {{ $pill }}
                </span>
            @endif

            <livewire:portal.notification-menu />

            <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                <button type="button" class="flex items-center gap-2 px-2 py-1.5 rounded-lg border border-hairline bg-paper shadow-soft" @click="open = !open">
                    <div class="w-7 h-7 rounded-lg bg-ink text-paper font-mono text-xs font-semibold flex items-center justify-center">
                        {{ $userInitials }}
                    </div>
                    <div class="hidden sm:block text-left min-w-0">
                        <span class="block text-xs font-semibold leading-none text-ink truncate max-w-[120px]">{{ $userName }}</span>
                    </div>
                </button>
                <div x-show="open" x-cloak class="absolute right-0 mt-2 w-64 bg-paper border border-hairline rounded-xl shadow-dropdown overflow-hidden">
                    <div class="px-4 py-3 border-b border-hairline">
                        <p class="text-sm font-semibold text-ink">{{ $userName }}</p>
                        <p class="font-mono text-[11px] text-muted truncate">{{ $userEmail }}</p>
                    </div>
                    @if (auth()->user()?->hasAnyRole(['student', 'alumni']))
                        <a href="{{ route('settings.student-profile') }}" wire:navigate class="block px-4 py-3 text-sm hover:bg-subtle">{{ __('My profile') }}</a>
                    @endif
                    <a href="{{ route('profile.edit') }}" wire:navigate class="block px-4 py-3 text-sm hover:bg-subtle">Account settings</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-3 text-sm hover:bg-subtle border-t border-hairline">{{ \App\Support\Auth\Impersonation::logoutLabel() }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
