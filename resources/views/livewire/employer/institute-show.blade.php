<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <a href="{{ route('employer.institutes') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">{{ __('← All institutes') }}</a>
            <h1 class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $institution->name }}</h1>
            <p class="mt-1.5 max-w-2xl text-sm text-muted">
                @if ($isPartner)
                    {{ __('Students from this institution who have applied to your jobs.') }}
                @else
                    {{ __('A partnership is required before you can see students from this institution.') }}
                @endif
            </p>
        </div>
        <x-ui.badge :tone="$isPartner ? 'ink' : 'subtle'">{{ $partnershipLabel }}</x-ui.badge>
    </div>

    <div class="grid gap-4 lg:grid-cols-3">
        <x-ui.card class="lg:col-span-2">
            <dl class="grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Domain') }}</dt>
                    <dd class="mt-1 text-sm text-ink">{{ $institution->domain ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Career office') }}</dt>
                    <dd class="mt-1 text-sm text-ink">{{ $institution->support_email ?: '—' }}</dd>
                </div>
            </dl>
        </x-ui.card>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-1">
            <x-ui.stat :label="__('Applications')" :value="$applicationCount" :hint="__('Sent to your jobs')" />
            <x-ui.stat :label="__('Students')" :value="$applicants" :hint="__('Who applied at least once')" />
        </div>
    </div>

    @if ($isPartner)
        <x-ui.data-table
            class="w-full"
            :paginator="$students"
            :search-placeholder="__('Search name, student ID, or programme')"
            :empty-title="__('No applicants from this institution')"
            :empty-description="__('Students appear here after they apply to one of your jobs.')"
        >
            <x-slot:head>
                <x-ui.data-table-th width="34%">{{ __('Student') }}</x-ui.data-table-th>
                <x-ui.data-table-th width="16%">{{ __('Eligible hours') }}</x-ui.data-table-th>
                <x-ui.data-table-th width="14%">{{ __('Hired') }}</x-ui.data-table-th>
                <x-ui.data-table-th width="14%">{{ __('Applications') }}</x-ui.data-table-th>
                <x-ui.data-table-th width="12%">{{ __('Latest status') }}</x-ui.data-table-th>
                <x-ui.data-table-th align="right" width="10%">{{ __('Actions') }}</x-ui.data-table-th>
            </x-slot:head>
            <x-slot:body>
                @foreach ($students as $student)
                    @php $application = $student->jobApplications->first(); @endphp
                    <tr class="transition-colors hover:bg-subtle" wire:key="institute-student-{{ $student->id }}">
                        <x-ui.data-table-td>
                            <x-ui.entity-link class="font-medium" :href="route('employer.candidates.show', $student)">{{ $student->user?->name ?? '—' }}</x-ui.entity-link>
                            <p class="mt-0.5 text-xs text-muted">
                                {{ $student->program?->name ?? __('Programme not set') }}
                                <span class="opacity-40">·</span>
                                {{ $student->semester_label }}
                            </p>
                            <p class="mt-0.5 truncate font-mono text-[11px] text-muted">{{ $student->student_id }}</p>
                        </x-ui.data-table-td>
                        <x-ui.data-table-td>
                            <span class="font-mono text-xs text-ink">{{ $student->hours_label }}</span>
                        </x-ui.data-table-td>
                        <x-ui.data-table-td>
                            @if ($student->currently_hired)
                                <x-ui.badge tone="ink">{{ __('Hired') }}</x-ui.badge>
                            @elseif ($student->starting_soon)
                                <x-ui.badge tone="subtle">{{ __('Starting soon') }}</x-ui.badge>
                            @else
                                <x-ui.badge tone="subtle">{{ __('Not hired') }}</x-ui.badge>
                            @endif
                        </x-ui.data-table-td>
                        <x-ui.data-table-td>
                            <span class="font-mono text-xs text-ink">{{ $student->company_applications_count }}</span>
                        </x-ui.data-table-td>
                        <x-ui.data-table-td>
                            <x-ui.badge tone="subtle">{{ strtoupper($application?->status?->label() ?? '—') }}</x-ui.badge>
                        </x-ui.data-table-td>
                        <x-ui.data-table-td align="right">
                            <x-ui.data-table-action as="a" wire:navigate :href="route('employer.candidates.show', $student)">{{ __('View') }}</x-ui.data-table-action>
                        </x-ui.data-table-td>
                    </tr>
                @endforeach
            </x-slot:body>
        </x-ui.data-table>
    @else
        <x-ui.card class="space-y-2">
            <h2 class="text-sm font-semibold text-ink">{{ __('Student list stays closed') }}</h2>
            <p class="max-w-2xl text-sm text-muted">{{ __('After this career office accepts your partnership, you can see the students here who have applied to your jobs. Students who never applied stay hidden.') }}</p>
        </x-ui.card>
    @endif
</div>
