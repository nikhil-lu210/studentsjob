<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="min-w-0">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('All students') }}</h1>
        <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ __('Students and alumni registered with a career office. Identity numbers stay hidden.') }}</p>
    </div>

    <x-ui.data-table
        class="w-full"
        :paginator="$students"
        :search-placeholder="__('Search name, email, student ID, or institution')"
        :empty-title="__('No students found')"
        :empty-description="__('Try another filter or clear the search.')"
    >
        <x-slot:filters>
            <div class="inline-flex flex-wrap rounded-lg border border-hairline bg-paper p-0.5">
                @foreach (['all' => __('All'), 'pending' => __('Pending documents'), 'alumni' => __('Alumni')] as $key => $label)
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
            <x-ui.data-table-th width="28%">{{ __('Student') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="24%">{{ __('Institution') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="24%">{{ __('Programme') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="24%">{{ __('Documents') }}</x-ui.data-table-th>
        </x-slot:head>
        <x-slot:body>
            @foreach ($students as $student)
                <tr class="transition-colors hover:bg-subtle" wire:key="admin-student-{{ $student->id }}">
                    <x-ui.data-table-td>
                        <x-ui.entity-link :href="route('admin.students.show', $student)" class="text-sm font-medium">{{ $student->user?->name ?? '—' }}</x-ui.entity-link>
                        <p class="mt-0.5 font-mono text-[11px] text-muted">{{ $student->student_id ?: '—' }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        @if ($student->institution)
                            <x-ui.entity-link :href="route('admin.institutes.show', $student->institution)" class="text-sm">{{ $student->institution->name }}</x-ui.entity-link>
                        @else
                            <span class="text-sm text-ink">—</span>
                        @endif
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <span class="text-sm text-ink">{{ $student->program?->name ?? __('Programme not set') }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <div class="flex flex-wrap gap-1.5">
                            <x-ui.badge :tone="$student->documents_status?->value === 'approved' ? 'ink' : 'subtle'">
                                {{ ucfirst((string) ($student->documents_status?->value ?? 'pending')) }}
                            </x-ui.badge>
                            @if ($student->user?->hasRole('alumni'))
                                <x-ui.badge tone="subtle">{{ __('Alumni') }}</x-ui.badge>
                            @endif
                        </div>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>
</div>
