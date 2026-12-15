<div class="space-y-3">
    <p class="text-sm text-muted">{{ __('Everyone registered at this campus. Identity numbers stay hidden.') }}</p>
    <x-ui.data-table
        :paginator="$students"
        :search-placeholder="__('Search name, email, student ID, or programme')"
        :empty-title="__('No students found')"
        :empty-description="__('Try another group or clear the search.')"
    >
        <x-slot:filters>
            <div class="inline-flex flex-wrap rounded-lg border border-hairline bg-paper p-0.5">
                @foreach ([
                    'all' => __('All'),
                    'running' => __('Running'),
                    'final' => __('Final semester'),
                    'alumni' => __('Alumni'),
                    'pending' => __('Pending documents'),
                    'other' => __('Semester not set'),
                ] as $key => $label)
                    <button
                        type="button"
                        wire:click="$set('studentFilter', '{{ $key }}')"
                        @class([
                            'rounded-md px-3 py-1.5 font-mono text-[11px] transition-colors',
                            'bg-ink text-paper' => $studentFilter === $key,
                            'text-muted hover:text-ink' => $studentFilter !== $key,
                        ])
                    >{{ $label }}</button>
                @endforeach
            </div>
        </x-slot:filters>
        <x-slot:head>
            <x-ui.data-table-th width="28%">{{ __('Student') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="24%">{{ __('Programme') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="18%">{{ __('Semester') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="16%">{{ __('Documents') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="12%">{{ __('Applications') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="12%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>
        <x-slot:body>
            @foreach ($students as $student)
                <tr class="transition-colors hover:bg-subtle" wire:key="admin-campus-student-{{ $student['id'] }}">
                    <x-ui.data-table-td>
                        <x-ui.entity-link :href="route('admin.students.show', $student['id'])" class="text-sm font-medium">{{ $student['name'] }}</x-ui.entity-link>
                        <p class="mt-0.5 text-xs text-muted">{{ $student['email'] }}</p>
                        <p class="mt-0.5 font-mono text-[11px] text-muted">{{ $student['student_id'] }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <p class="text-sm text-ink">{{ $student['programme'] }}</p>
                        <p class="mt-0.5 text-xs text-muted">{{ $student['hours'] }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <span class="text-sm text-ink">{{ $student['semester'] }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <div class="flex flex-wrap gap-1.5">
                            <x-ui.badge :tone="$student['documents'] === 'approved' ? 'ink' : 'subtle'">{{ ucfirst($student['documents']) }}</x-ui.badge>
                            @if ($student['banned'])
                                <x-ui.badge tone="subtle">{{ __('Banned') }}</x-ui.badge>
                            @endif
                        </div>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <button
                            type="button"
                            wire:click="openStudentApplications({{ $student['id'] }})"
                            class="inline-flex min-w-8 items-center justify-center rounded-md border border-hairline bg-paper px-2 py-0.5 font-mono text-xs text-ink transition-colors hover:border-ink"
                            aria-label="{{ __('Application stats for :name', ['name' => $student['name']]) }}"
                        >{{ $student['applications'] }}</button>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        @if ($student['banned'])
                            <button type="button" wire:click="unbanStudent({{ $student['id'] }})" class="inline-flex items-center rounded-md border border-hairline px-2.5 py-1.5 font-mono text-[11px] text-ink hover:border-ink">{{ __('Unban') }}</button>
                        @else
                            <button type="button" wire:click="openBan({{ $student['id'] }})" class="inline-flex items-center rounded-md border px-2.5 py-1.5 font-mono text-[11px] text-white hover:opacity-90" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">{{ __('Ban') }}</button>
                        @endif
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>
</div>
