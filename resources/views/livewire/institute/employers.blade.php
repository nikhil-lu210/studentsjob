<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <span class="font-mono text-xs text-muted uppercase tracking-wider">{{ __('Career Office') }}</span>
            <h1 class="text-2xl font-semibold tracking-tight mt-1 text-ink">{{ __('Employer approvals') }}</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            @foreach (['pending' => 'PENDING', 'approved' => 'APPROVED', 'rejected' => 'REJECTED', 'suspended' => 'SUSPENDED', 'all' => 'ALL'] as $key => $label)
                <button
                    type="button"
                    wire:click="$set('filter', '{{ $key }}')"
                    @class([
                        'px-3.5 py-2 text-xs font-mono rounded-lg border shadow-soft transition-colors',
                        'bg-ink text-paper border-ink' => $filter === $key,
                        'bg-paper text-ink border-hairline hover:border-ink' => $filter !== $key,
                    ])
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    <x-ui.card :padding="false" class="overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-subtle border-b border-hairline font-mono text-[11px] uppercase text-muted">
                        <th class="py-3.5 px-5">{{ __('Company') }}</th>
                        <th class="py-3.5 px-5">{{ __('Contact email') }}</th>
                        <th class="py-3.5 px-5">{{ __('Status') }}</th>
                        <th class="py-3.5 px-5 text-right">{{ __('Review') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline text-sm">
                    @forelse ($employers as $employer)
                        <tr class="hover:bg-subtle/60">
                            <td class="py-4 px-5">
                                <p class="font-semibold text-ink">{{ $employer->company_name }}</p>
                                <p class="font-mono text-[11px] text-muted mt-0.5">{{ $employer->registration_id }}</p>
                            </td>
                            <td class="py-4 px-5 text-xs text-muted">{{ $employer->user?->email }}</td>
                            <td class="py-4 px-5">
                                <x-ui.badge :tone="$employer->isApproved() ? 'subtle' : 'ink'">
                                    {{ strtoupper($employer->approval_status->label()) }}
                                </x-ui.badge>
                            </td>
                            <td class="py-4 px-5 text-right">
                                <button type="button" wire:click="openDrawer({{ $employer->id }})" class="font-mono text-xs underline underline-offset-4">
                                    {{ __('Review →') }}
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 px-5 text-center text-sm text-muted">{{ __('No employers in this filter.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>

    <x-portal.drawer wire:model="drawerOpen" title="{{ __('Employer review') }}">
        @if ($selected)
            <div class="space-y-4 p-1">
                <div>
                    <p class="text-lg font-semibold text-ink">{{ $selected->company_name }}</p>
                    <p class="text-xs text-muted mt-1">{{ $selected->registration_id }} · {{ $selected->user?->email }}</p>
                    @if ($selected->phone)
                        <p class="text-xs text-muted">{{ $selected->phone }}</p>
                    @endif
                </div>

                @if (($selected->isRejected() || $selected->isSuspended()) && $selected->rejection_reason)
                    <p class="text-sm text-amber-950 bg-amber-50 border border-amber-200 rounded-lg p-3">{{ $selected->rejection_reason }}</p>
                @endif

                @unless ($selected->isApproved())
                    <button type="button" wire:click="approve({{ $selected->id }})" class="w-full px-4 py-2.5 text-xs font-mono bg-ink text-paper rounded-xl">
                        {{ __('Approve employer') }}
                    </button>
                @endunless

                <div class="space-y-2">
                    <label class="block font-mono text-[11px] uppercase text-muted">{{ __('Reason') }}</label>
                    <textarea wire:model="rejectionReason" rows="3" class="w-full px-3 py-2 text-sm border border-hairline rounded-lg"></textarea>
                    @error('reason') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    @unless ($selected->isRejected())
                        <button type="button" wire:click="reject({{ $selected->id }})" class="w-full px-4 py-2.5 text-xs font-mono border border-hairline rounded-xl">
                            {{ __('Reject with reason') }}
                        </button>
                    @endunless
                    @if ($selected->isApproved())
                        <button type="button" wire:click="suspend({{ $selected->id }})" class="w-full px-4 py-2.5 text-xs font-mono border border-hairline rounded-xl">
                            {{ __('Suspend and unpublish listings') }}
                        </button>
                    @endif
                </div>
            </div>
        @endif
    </x-portal.drawer>
</div>
