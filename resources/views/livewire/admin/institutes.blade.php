<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('All institutes') }}</h1>
            <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ __('Career offices registered on the platform.') }}</p>
        </div>
        <a href="{{ route('admin.institutes.create') }}" wire:navigate class="inline-flex shrink-0 items-center justify-center rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper">{{ __('Create institute') }}</a>
    </div>

    <x-ui.data-table
        class="w-full"
        :paginator="$institutions"
        :search-placeholder="__('Search name, domain, or email')"
        :empty-title="__('No institutes found')"
        :empty-description="__('Try another status or clear the search.')"
    >
        <x-slot:filters>
            <div class="inline-flex rounded-lg border border-hairline bg-paper p-0.5">
                @foreach (['all' => __('All'), 'active' => __('Active'), 'inactive' => __('Inactive')] as $key => $label)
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
            <x-ui.data-table-th width="34%">{{ __('Institute') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="28%">{{ __('Career office') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="14%">{{ __('Students') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="14%">{{ __('Status') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="10%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>
        <x-slot:body>
            @foreach ($institutions as $institution)
                <tr class="transition-colors hover:bg-subtle" wire:key="admin-institution-{{ $institution->id }}">
                    <x-ui.data-table-td>
                        <x-ui.entity-link :href="route('admin.institutes.show', $institution)" class="text-sm font-medium">{{ $institution->name }}</x-ui.entity-link>
                        <p class="mt-0.5 text-xs text-muted">{{ $institution->domain ?: '—' }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <span class="text-sm text-ink">{{ $institution->support_email ?: '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <button
                            type="button"
                            wire:click="openStudentStats({{ $institution->id }})"
                            class="inline-flex items-center justify-center rounded-md border border-hairline bg-paper px-2 py-0.5 font-mono text-xs text-ink transition-colors hover:border-ink"
                            style="min-width: 2rem"
                            aria-label="{{ __('Student stats for :name', ['name' => $institution->name]) }}"
                        >{{ (int) $institution->students_count }}</button>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        @if ($institution->is_active)
                            <x-ui.badge tone="ink">{{ __('Active') }}</x-ui.badge>
                        @else
                            <x-ui.badge tone="subtle">{{ __('Inactive') }}</x-ui.badge>
                        @endif
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <x-ui.data-table-action as="a" wire:navigate :href="route('admin.institutes.show', $institution)">{{ __('View') }}</x-ui.data-table-action>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>

    @if ($cohort)
        <x-portal.modal wire:model="statsOpen" :title="$cohort['name']" maxWidth="max-w-3xl">
            @include('livewire.admin.partials.institution-student-stats', ['stats' => $cohort])
        </x-portal.modal>
    @endif
</div>
