<div class="max-w-7xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Partner employers') }}</h1>
        <p class="text-sm text-muted mt-2">{{ __('Employers with accepted collaboration — suspend with a documented reason if needed.') }}</p>
    </div>

    <x-ui.card :padding="false">
        <table class="w-full text-sm text-left">
            <thead class="bg-subtle font-mono text-[11px] uppercase text-muted">
                <tr>
                    <th class="py-3 px-5">{{ __('Company') }}</th>
                    <th class="py-3 px-5">{{ __('Status') }}</th>
                    <th class="py-3 px-5 text-right">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline">
                @forelse ($collaborations as $collaboration)
                    <tr>
                        <td class="py-3 px-5">{{ $collaboration->employer?->company_name }}</td>
                        <td class="py-3 px-5 text-xs">{{ strtoupper($collaboration->employer?->approval_status?->value ?? '') }}</td>
                        <td class="py-3 px-5 text-right">
                            <button type="button" wire:click="openDrawer({{ $collaboration->id }})" class="font-mono text-xs underline">{{ __('Manage →') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-12 text-center text-muted">
                            <p>{{ __('No accepted employer collaborations yet.') }}</p>
                            <a href="{{ route('institute.approvals.employers') }}" wire:navigate class="inline-block mt-3 text-xs font-mono underline">{{ __('Review pending requests →') }}</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-ui.card>

    <x-portal.drawer wire:model="drawerOpen" title="{{ __('Suspend employer') }}">
        @if ($selected)
            <div class="space-y-3 p-1">
                <p class="font-semibold">{{ $selected->employer?->company_name }}</p>
                <textarea wire:model="suspendReason" rows="3" class="w-full px-3 py-2 text-sm border border-hairline rounded-lg" placeholder="{{ __('Suspension reason (required)') }}"></textarea>
                @error('reason') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                <button type="button" wire:click="suspend({{ $selected->id }})" class="w-full px-4 py-2.5 text-xs font-mono bg-ink text-paper rounded-xl">{{ __('Suspend employer') }}</button>
            </div>
        @endif
    </x-portal.drawer>
</div>