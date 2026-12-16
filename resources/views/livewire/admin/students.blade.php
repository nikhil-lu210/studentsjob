<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('All students') }}</h1>
            <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ __('Students and alumni registered with a career office. Identity numbers stay hidden.') }}</p>
        </div>
        <a href="{{ route('admin.students.create') }}" wire:navigate class="inline-flex shrink-0 items-center justify-center rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper">{{ __('Create student') }}</a>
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
            <x-ui.data-table-th width="24%">{{ __('Student') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="18%">{{ __('Institution') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="22%">{{ __('Study') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="14%">{{ __('Documents') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="12%">{{ __('Applications') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="10%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>
        <x-slot:body>
            @foreach ($students as $student)
                <tr class="transition-colors hover:bg-subtle" wire:key="admin-student-{{ $student->id }}">
                    <x-ui.data-table-td>
                        <x-ui.entity-link :href="route('admin.students.show', $student)" class="text-sm font-medium">{{ $student->user?->name ?? '—' }}</x-ui.entity-link>
                        <p class="mt-0.5 truncate text-xs text-muted">{{ $student->user?->email ?: '—' }}</p>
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
                        <p class="text-sm text-ink">{{ $student->study['programme'] ?? ($student->program?->name ?? __('Programme not set')) }}</p>
                        <p class="mt-0.5 text-xs text-muted">{{ $student->study['semester'] ?? __('Semester not set') }} · {{ $student->study['hours'] ?? '' }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <div class="flex flex-wrap gap-1.5">
                            <x-ui.badge :tone="$student->documents_status?->value === 'approved' ? 'ink' : 'subtle'">
                                {{ ucfirst((string) ($student->documents_status?->value ?? 'pending')) }}
                            </x-ui.badge>
                            @if ($student->user?->roles?->contains('name', 'alumni'))
                                <x-ui.badge tone="subtle">{{ __('Alumni') }}</x-ui.badge>
                            @endif
                            @if ($student->user?->banned_at)
                                <x-ui.badge tone="subtle">{{ __('Banned') }}</x-ui.badge>
                            @endif
                        </div>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <button
                            type="button"
                            wire:click="openStudentApplications({{ $student->id }})"
                            class="inline-flex min-w-8 items-center justify-center rounded-md border border-hairline bg-paper px-2 py-0.5 font-mono text-xs text-ink transition-colors hover:border-ink"
                            aria-label="{{ __('Application stats for :name', ['name' => $student->user?->name]) }}"
                        >{{ (int) $student->job_applications_count }}</button>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <div class="inline-flex items-center justify-end gap-1">
                            <x-ui.data-table-action as="a" wire:navigate :href="route('admin.students.show', $student)">{{ __('View') }}</x-ui.data-table-action>
                            <x-ui.data-table-action as="a" wire:navigate :href="route('admin.students.show', ['profile' => $student, 'edit' => 1])">{{ __('Edit') }}</x-ui.data-table-action>
                        </div>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>

    @include('livewire.admin.partials.application-stats-modals')
</div>
