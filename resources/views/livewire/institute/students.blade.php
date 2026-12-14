<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Students') }}</h1>
            <p class="mt-1.5 max-w-2xl text-sm text-muted">
                {{ __('Search students registered under your institution and check document review status.') }}
            </p>
        </div>
        <a
            href="{{ route('institute.approvals.students') }}"
            wire:navigate
            class="inline-flex shrink-0 items-center justify-center rounded-lg border border-hairline bg-paper px-4 py-2.5 font-mono text-xs transition-colors hover:border-ink"
        >
            {{ __('Pending document reviews') }}
        </a>
    </div>

    <x-ui.data-table
        class="w-full"
        :paginator="$profiles"
        :search-placeholder="__('Name, email, or student ID')"
        :empty-title="__('No students found')"
        :empty-description="__('Adjust your search or filter, or confirm your institution is active so students can register with your email domain.')"
    >
        <x-slot:filters>
            <div class="inline-flex rounded-lg border border-hairline bg-paper p-0.5">
                @foreach (['all' => __('All'), 'pending' => __('Pending'), 'approved' => __('Approved'), 'rejected' => __('Rejected')] as $key => $label)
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

        <x-slot:empty-action>
            <a
                href="{{ route('institute.overview') }}"
                wire:navigate
                class="inline-flex rounded-lg border border-hairline px-3.5 py-2 font-mono text-[11px] hover:border-ink"
            >
                {{ __('Back to overview →') }}
            </a>
        </x-slot:empty-action>

        <x-slot:head>
            <x-ui.data-table-th width="24%">{{ __('Name') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="24%">{{ __('Email') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="16%">{{ __('Student ID') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="14%">{{ __('Documents') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="22%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($profiles as $profile)
                @php
                    $docs = $profile->documents_status;
                    $pending = $docs === \App\Enums\DocumentsStatus::Pending;
                @endphp
                <tr class="transition-colors hover:bg-subtle" wire:key="student-{{ $profile->id }}">
                    <x-ui.data-table-td>
                        <x-ui.entity-link :href="route('institute.students.show', $profile)" class="block truncate font-medium">{{ $profile->user?->name }}</x-ui.entity-link>
                        @if ($profile->user?->hasRole('alumni'))
                            <p class="mt-0.5 font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Alumni') }}</p>
                        @endif
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="truncate">{{ $profile->user?->email }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <span class="font-mono text-xs">{{ $profile->student_id ?? '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge :tone="$docs === \App\Enums\DocumentsStatus::Approved ? 'ink' : 'subtle'">
                            {{ strtoupper($docs?->value ?? '—') }}
                        </x-ui.badge>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <x-ui.data-table-action
                            as="a"
                            :href="route('institute.students.show', $profile)"
                            wire:navigate
                        >{{ $pending ? __('Review') : __('View') }}</x-ui.data-table-action>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>
</div>
