<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Student document approvals') }}</h1>
            <p class="mt-1.5 max-w-2xl text-sm text-muted">
                {{ __('Review identity documents before students can apply to verified jobs.') }}
            </p>
        </div>
        <a
            href="{{ route('institute.students') }}"
            wire:navigate
            class="inline-flex shrink-0 items-center justify-center rounded-lg border border-hairline bg-paper px-4 py-2.5 font-mono text-xs transition-colors hover:border-ink"
        >
            {{ __('Browse students') }}
        </a>
    </div>

    <x-ui.data-table
        class="w-full"
        :paginator="$profiles"
        :search-placeholder="__('Name, email, student ID, or programme')"
        :empty-title="__('No pending document reviews')"
        :empty-description="__('You’re caught up. New submissions will appear here when students upload documents.')"
    >
        <x-slot:empty-action>
            <a
                href="{{ route('institute.students') }}"
                wire:navigate
                class="inline-flex rounded-lg border border-hairline px-3.5 py-2 font-mono text-[11px] hover:border-ink"
            >
                {{ __('Browse students →') }}
            </a>
        </x-slot:empty-action>

        <x-slot:head>
            <x-ui.data-table-th width="22%">{{ __('Student') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="12%">{{ __('Student ID') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="10%">{{ __('Status') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="22%">{{ __('Programme') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="14%">{{ __('Start session') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="10%">{{ __('Submitted') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="10%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($profiles as $profile)
                @php
                    $statusLabel = match ($profile->student_status?->value) {
                        'cypriot' => __('Cypriot'),
                        'eu' => __('EU / EEA'),
                        'third_country' => __('Third country'),
                        default => '—',
                    };
                @endphp
                <tr class="transition-colors hover:bg-subtle" wire:key="approval-student-{{ $profile->id }}">
                    <x-ui.data-table-td>
                        <x-ui.entity-link :href="route('institute.students.show', $profile)" class="block truncate font-medium">{{ $profile->user?->name }}</x-ui.entity-link>
                        <p class="mt-0.5 truncate text-xs text-muted">{{ $profile->user?->email }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <span class="font-mono text-xs">{{ $profile->student_id ?? '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <span class="text-xs text-ink">{{ $statusLabel }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <p class="truncate text-sm text-ink">
                            @if ($profile->degreeType || $profile->program)
                                {{ $profile->degreeType?->name }}
                                @if ($profile->degreeType && $profile->program)
                                    ·
                                @endif
                                {{ $profile->program?->name }}
                            @else
                                —
                            @endif
                        </p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <span class="font-mono text-xs text-ink">
                            {{ $profile->academicSession?->name ?? '—' }}
                            @if ($profile->start_year)
                                {{ $profile->start_year }}
                            @endif
                        </span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="font-mono text-xs">
                            {{ $profile->profile_completed_at?->format('d M Y') ?? $profile->created_at?->format('d M Y') ?? '—' }}
                        </span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <x-ui.data-table-action
                            as="a"
                            :href="route('institute.students.show', $profile)"
                            wire:navigate
                        >
                            {{ __('Review') }}
                        </x-ui.data-table-action>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>
</div>
