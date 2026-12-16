<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Employer collaboration approvals') }}</h1>
            <p class="mt-1.5 max-w-2xl text-sm text-muted">
                {{ __('Accept or decline employers who want to collaborate with your campus.') }}
            </p>
        </div>
        <a
            href="{{ route('institute.employers') }}"
            wire:navigate
            class="inline-flex shrink-0 items-center justify-center rounded-lg border border-hairline bg-paper px-4 py-2.5 font-mono text-xs transition-colors hover:border-ink"
        >
            {{ __('Partner directory') }}
        </a>
    </div>

    <x-ui.data-table
        class="w-full"
        :paginator="$collaborations"
        :search-placeholder="__('Search company, email, phone…')"
        :empty-title="__('No pending collaboration requests')"
        :empty-description="__('New employer collaboration requests will show up here.')"
    >
        <x-slot:head>
            <x-ui.data-table-th width="28%">{{ __('Company') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="28%">{{ __('Contact') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="16%">{{ __('Phone') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="14%">{{ __('Requested') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="14%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($collaborations as $collaboration)
                <tr class="transition-colors hover:bg-subtle" wire:key="approval-employer-{{ $collaboration->id }}">
                    <x-ui.data-table-td>
                        @if ($collaboration->employer)
                            <x-ui.entity-link :href="route('institute.employers.show', $collaboration->employer)" class="block truncate font-medium">{{ $collaboration->employer->company_name }}</x-ui.entity-link>
                        @else
                            <p class="truncate font-medium text-ink">—</p>
                        @endif
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <p class="truncate text-sm text-ink">{{ $collaboration->employer?->user?->name ?? '—' }}</p>
                        <p class="mt-0.5 truncate text-xs text-muted">{{ $collaboration->employer?->user?->email }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="font-mono text-xs">{{ $collaboration->employer?->phone ?: '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="font-mono text-xs">{{ $collaboration->created_at?->format('d M Y') ?? '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <x-ui.data-table-action wire:click="openDrawer({{ $collaboration->id }})">
                            {{ __('Review') }}
                        </x-ui.data-table-action>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>

    <x-portal.drawer wire:model="drawerOpen" title="{{ __('Collaboration review') }}">
        @if ($selected)
            @php($employer = $selected->employer)
            <div class="space-y-5 p-1">
                <div class="space-y-1">
                    <p class="text-lg font-semibold tracking-tight text-ink">{{ $employer?->company_name }}</p>
                    <p class="text-sm text-muted">{{ $employer?->user?->email }}</p>
                    @if ($employer?->phone)
                        <p class="font-mono text-xs text-muted">{{ $employer->phone }}</p>
                    @endif
                </div>

                <button
                    type="button"
                    wire:click="accept({{ $selected->id }})"
                    class="w-full rounded-xl bg-ink px-4 py-2.5 font-mono text-xs text-paper"
                >
                    {{ __('Accept collaboration') }}
                </button>

                <x-form.field>
                    <x-form.label required>{{ __('Rejection reason') }}</x-form.label>
                    <x-form.textarea
                        wire:model="rejectionReason"
                        rows="3"
                        placeholder="{{ __('Optional context for the employer…') }}"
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
