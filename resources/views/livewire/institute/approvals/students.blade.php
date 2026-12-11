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
        :search-placeholder="__('Name, email, or student ID')"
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
            <x-ui.data-table-th width="34%">{{ __('Student') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="20%">{{ __('Student ID') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="20%">{{ __('Submitted') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="14%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($profiles as $profile)
                <tr class="transition-colors hover:bg-subtle" wire:key="approval-student-{{ $profile->id }}">
                    <x-ui.data-table-td>
                        <p class="truncate font-medium text-ink">{{ $profile->user?->name }}</p>
                        <p class="mt-0.5 truncate text-xs text-muted">{{ $profile->user?->email }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <span class="font-mono text-xs">{{ $profile->student_id ?? '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="font-mono text-xs">{{ $profile->created_at?->format('d M Y') ?? '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <x-ui.data-table-action wire:click="openDrawer({{ $profile->id }})">
                            {{ __('Review') }}
                        </x-ui.data-table-action>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>

    <x-portal.drawer wire:model="drawerOpen" title="{{ __('Document review') }}">
        @if ($selected)
            <div class="space-y-5 p-1">
                <div class="space-y-1">
                    <p class="text-lg font-semibold tracking-tight text-ink">{{ $selected->user?->name }}</p>
                    <p class="text-sm text-muted">{{ $selected->user?->email }}</p>
                    <p class="font-mono text-xs text-muted">{{ $selected->student_id }}</p>
                </div>

                <button
                    type="button"
                    wire:click="approve({{ $selected->id }})"
                    class="w-full rounded-xl bg-ink px-4 py-2.5 font-mono text-xs text-paper"
                >
                    {{ __('Approve documents') }}
                </button>

                <x-form.field>
                    <x-form.label required>{{ __('Rejection reason') }}</x-form.label>
                    <x-form.textarea
                        wire:model="rejectionReason"
                        rows="3"
                        placeholder="{{ __('Explain what needs to be fixed…') }}"
                    />
                    <x-form.error name="reason" />
                </x-form.field>

                <button
                    type="button"
                    wire:click="reject({{ $selected->id }})"
                    class="w-full rounded-xl border border-hairline px-4 py-2.5 font-mono text-xs"
                >
                    {{ __('Reject with reason') }}
                </button>
            </div>
        @endif
    </x-portal.drawer>
</div>
