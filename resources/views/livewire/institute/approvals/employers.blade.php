<div class="max-w-7xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Employer collaboration approvals') }}</h1>
        <p class="text-sm text-muted mt-2">{{ __('Accept or decline employers who want to collaborate with your campus.') }}</p>
    </div>

    <x-ui.card :padding="false" class="overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-subtle border-b border-hairline font-mono text-[11px] uppercase text-muted">
                <tr>
                    <th class="py-3 px-5">{{ __('Company') }}</th>
                    <th class="py-3 px-5">{{ __('Contact') }}</th>
                    <th class="py-3 px-5 text-right">{{ __('Review') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline">
                @forelse ($collaborations as $collaboration)
                    <tr>
                        <td class="py-3 px-5 font-medium">{{ $collaboration->employer?->company_name }}</td>
                        <td class="py-3 px-5 text-xs text-muted">{{ $collaboration->employer?->user?->email }}</td>
                        <td class="py-3 px-5 text-right">
                            <button type="button" wire:click="openDrawer({{ $collaboration->id }})" class="font-mono text-xs underline">{{ __('Review →') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-12 text-center text-muted">
                            <p>{{ __('No pending collaboration requests.') }}</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-ui.card>

    <x-portal.drawer wire:model="drawerOpen" title="{{ __('Collaboration review') }}">
        @if ($selected)
            @php($employer = $selected->employer)
            <div class="space-y-4 p-1">
                <p class="text-lg font-semibold">{{ $employer?->company_name }}</p>
                <p class="text-xs text-muted">{{ $employer?->user?->email }}</p>
                <button type="button" wire:click="accept({{ $selected->id }})" class="w-full px-4 py-2.5 text-xs font-mono bg-ink text-paper rounded-xl">{{ __('Accept collaboration') }}</button>
                <textarea wire:model="rejectionReason" rows="3" class="w-full px-3 py-2 text-sm border border-hairline rounded-lg"></textarea>
                <button type="button" wire:click="reject({{ $selected->id }})" class="w-full px-4 py-2.5 text-xs font-mono border border-hairline rounded-xl">{{ __('Reject with reason') }}</button>
            </div>
        @endif
    </x-portal.drawer>
</div>