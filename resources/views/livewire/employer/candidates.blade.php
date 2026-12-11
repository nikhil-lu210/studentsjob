@php
    $stageLabel = fn (string $stage) => match ($stage) {
        'new' => __('New Verified CV'),
        'shortlisted' => __('Shortlisted'),
        'interview' => __('Interview Stage'),
        default => ucfirst($stage),
    };
@endphp

<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <span class="font-mono text-xs uppercase tracking-wider text-muted">{{ __('Registrar-verified talent') }}</span>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-ink">{{ __('Eligible CV inbox') }}</h1>
        </div>
        <div class="inline-flex shrink-0 items-center gap-2 rounded-lg border border-hairline bg-subtle px-3 py-2 font-mono text-[11px] text-ink">
            <span class="h-1.5 w-1.5 rounded-full bg-ink"></span>
            <span>{{ __('100% statutory work-right verified') }}</span>
        </div>
    </div>

    <x-ui.data-table
        class="w-full"
        :paginator="$candidates"
        :search-placeholder="__('Search candidates, programs, or work-right seals…')"
        :empty-title="__('No verified candidates match this filter')"
        :empty-description="__('Try another stage filter or clear search.')"
    >
        <x-slot:filters>
            <div class="inline-flex flex-wrap rounded-lg border border-hairline bg-paper p-0.5">
                @foreach (['all' => __('All (:count)', ['count' => $counts['all']]), 'new' => __('New (:count)', ['count' => $counts['new']]), 'shortlisted' => __('Shortlisted (:count)', ['count' => $counts['shortlisted']]), 'interview' => __('Interviews (:count)', ['count' => $counts['interview']])] as $key => $label)
                    <button
                        type="button"
                        wire:click="$set('filter', '{{ $key }}')"
                        @class([
                            'rounded-md px-3 py-1.5 font-mono text-[11px] transition-colors',
                            'bg-ink text-paper' => $filter === $key,
                            'text-muted hover:text-ink' => $filter !== $key,
                        ])
                    >{{ $label }}</button>
                @endforeach
            </div>
        </x-slot:filters>

        <x-slot:head>
            <x-ui.data-table-th width="26%">{{ __('Candidate') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="24%">{{ __('Program') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="22%">{{ __('Work-right seal') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="14%">{{ __('Stage') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="14%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($candidates as $candidate)
                <tr
                    class="cursor-pointer transition-colors hover:bg-subtle"
                    wire:key="candidate-{{ $candidate['id'] }}"
                    wire:click="openDrawer('{{ $candidate['id'] }}')"
                >
                    <x-ui.data-table-td>
                        <div class="min-w-0">
                            <p class="truncate font-medium text-ink">{{ $candidate['name'] }}</p>
                            <p class="mt-0.5 truncate font-mono text-[11px] text-muted">{{ $candidate['id'] }}</p>
                        </div>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <span class="text-xs">{{ $candidate['program'] }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge tone="subtle">✓ {{ $candidate['seal'] }}</x-ui.badge>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge :tone="$candidate['stage'] === 'interview' ? 'ink' : 'subtle'">
                            {{ strtoupper($stageLabel($candidate['stage'])) }}
                        </x-ui.badge>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <x-ui.data-table-action
                            type="button"
                            wire:click.stop="openDrawer('{{ $candidate['id'] }}')"
                        >{{ __('View CV') }}</x-ui.data-table-action>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>

    <x-portal.drawer wire:model="drawerOpen" width="max-w-lg">
        @if ($selected)
            <x-slot:header>
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <x-ui.badge tone="ink">{{ strtoupper($stageLabel($selected['stage'])) }}</x-ui.badge>
                        <span class="font-mono text-xs text-muted">{{ $selected['id'] }}</span>
                    </div>
                    <h2 class="text-lg font-semibold text-ink">{{ $selected['name'] }}</h2>
                </div>
            </x-slot:header>

            <div class="space-y-5">
                <p class="font-mono text-xs uppercase tracking-wider text-muted">{{ $selected['program'] }}</p>

                <div class="space-y-3 rounded-xl border border-hairline bg-subtle p-5 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-muted">{{ __('Legal work right') }}</span>
                        <span class="text-right font-mono font-medium text-ink">{{ $selected['seal'] }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-muted">{{ __('Match score') }}</span>
                        <span class="font-mono font-medium text-ink">{{ $selected['match'] }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-muted">{{ __('Registrar status') }}</span>
                        <span class="font-mono font-semibold text-ink">✓ {{ __('Authenticated') }}</span>
                    </div>
                </div>

                <p class="text-sm leading-relaxed text-ink/90">
                    {{ __('Institute-stamped CV available for download. All eligibility checks passed before delivery to your inbox.') }}
                </p>
            </div>

            <x-slot:footer>
                <div class="flex w-full flex-col gap-3 sm:flex-row">
                    <button type="button" wire:click="$set('drawerOpen', false)" class="flex-1 rounded-xl border border-hairline bg-paper px-4 py-3 font-mono text-xs hover:border-ink">
                        {{ __('Shortlist') }}
                    </button>
                    <button type="button" wire:click="$set('drawerOpen', false)" class="flex-1 rounded-xl bg-ink px-4 py-3 font-mono text-xs text-paper hover:bg-neutral-800">
                        {{ __('Invite to interview') }}
                    </button>
                </div>
            </x-slot:footer>
        @else
            <p class="font-mono text-xs text-muted">{{ __('Select a row to inspect the verified CV.') }}</p>
        @endif
    </x-portal.drawer>
</div>