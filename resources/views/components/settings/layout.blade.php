@props([
    'heading' => null,
    'subheading' => null,
    'active' => null,
    'wide' => false,
])

@php
    $items = [
        ['route' => 'profile.edit', 'label' => __('Profile'), 'key' => 'profile'],
        ['route' => 'security.edit', 'label' => __('Security'), 'key' => 'security'],
        ['route' => 'appearance.edit', 'label' => __('Appearance'), 'key' => 'appearance'],
    ];

    if (auth()->user()?->hasAnyRole(['student', 'alumni'])) {
        array_splice($items, 1, 0, [[
            'route' => 'settings.student-profile',
            'label' => __('Student profile'),
            'key' => 'student-profile',
        ]]);
    }

    $activeKey = $active;
    if ($activeKey === null) {
        $activeKey = match (true) {
            request()->routeIs('profile.edit') => 'profile',
            request()->routeIs('settings.student-profile') => 'student-profile',
            request()->routeIs('security.edit') => 'security',
            request()->routeIs('appearance.edit') => 'appearance',
            default => null,
        };
    }
@endphp

<div class="mx-auto w-full max-w-5xl space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Account settings') }}</h1>
            <p class="mt-1.5 max-w-2xl text-sm text-muted">
                {{ __('Manage your profile, security, and appearance preferences.') }}
            </p>
        </div>
    </div>

    <div class="inline-flex max-w-full gap-1 overflow-x-auto rounded-xl border border-hairline bg-paper p-1 shadow-card">
        @foreach ($items as $item)
            @php $current = $activeKey === $item['key']; @endphp
            <a
                href="{{ route($item['route']) }}"
                wire:navigate
                @if ($current) aria-current="page" @endif
                @class([
                    'shrink-0 rounded-lg px-3.5 py-2 text-sm font-medium transition-colors',
                    'bg-ink text-paper' => $current,
                    'text-muted hover:text-ink' => ! $current,
                ])
                @if ($current)
                    style="background-color: #0a0a0a; color: #ffffff;"
                @endif
            >
                {{ $item['label'] }}
            </a>
        @endforeach
    </div>

    <section class="rounded-2xl border border-hairline bg-paper shadow-card">
        @if ($heading || $subheading)
            <div class="border-b border-hairline px-5 py-4 sm:px-6">
                @if ($heading)
                    <h2 class="text-base font-semibold tracking-tight text-ink">{{ $heading }}</h2>
                @endif
                @if ($subheading)
                    <p class="mt-1 text-sm text-muted">{{ $subheading }}</p>
                @endif
            </div>
        @endif

        <div class="px-5 py-5 sm:px-6 sm:py-6">
            <div @class(['mx-auto w-full', 'max-w-lg' => ! $wide, 'max-w-3xl' => $wide])>
                {{ $slot }}
            </div>
        </div>
    </section>
</div>
