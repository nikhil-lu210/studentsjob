<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <span class="font-mono text-xs uppercase tracking-wider text-muted">{{ __('Cross-Institute Identity Graph') }}</span>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-ink">{{ __('Students & Alumni Directory') }}</h1>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.stat :label="__('Term-Time Enrolled')" :value="(string) $allStudents->where('filter', 'term-time')->count()" :hint="__('≤20h/wk guardrail active')" />
        <x-ui.stat :label="__('Alumni / PSW')" :value="(string) $allStudents->where('filter', 'alumni')->count()" :hint="__('Unrestricted work-right cohort')" />
        <x-ui.stat :label="__('Total Network Users')" :value="(string) $allStudents->count()" :hint="__('SIS-attested identities')" />
    </div>

    <x-ui.data-table
        class="w-full"
        :paginator="$students"
        :search-placeholder="__('Search user, cohort, or node ID…')"
        :empty-title="__('No students found')"
        :empty-description="__('Try another cohort filter or clear search.')"
    >
        <x-slot:filters>
            <div class="inline-flex rounded-lg border border-hairline bg-paper p-0.5">
                @foreach (['all' => __('All verified'), 'term-time' => __('Term-time'), 'alumni' => __('Alumni / PSW')] as $key => $label)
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
            <x-ui.data-table-th width="30%">{{ __('User') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="28%">{{ __('Cohort') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="24%">{{ __('Work authorization') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="18%">{{ __('Seal') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($students as $student)
                <tr class="transition-colors hover:bg-subtle" wire:key="admin-student-{{ $student['id'] }}">
                    <x-ui.data-table-td>
                        <div class="min-w-0">
                            <p class="truncate font-medium text-ink">{{ $student['name'] }}</p>
                            <p class="mt-0.5 font-mono text-[11px] text-muted">{{ $student['id'] }}</p>
                        </div>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="text-xs">{{ $student['cohort'] }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <span class="font-mono text-xs">{{ $student['hours'] }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <x-ui.badge tone="ink">{{ __('Verified') }}</x-ui.badge>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>
</div>