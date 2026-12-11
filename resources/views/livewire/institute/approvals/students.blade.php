<div class="max-w-7xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Student document approvals') }}</h1>
        <p class="text-sm text-muted mt-2">{{ __('Review identity documents before students can apply to verified jobs.') }}</p>
    </div>

    <x-ui.card :padding="false" class="overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-subtle border-b border-hairline font-mono text-[11px] uppercase text-muted">
                <tr>
                    <th class="py-3 px-5">{{ __('Student') }}</th>
                    <th class="py-3 px-5">{{ __('Student ID') }}</th>
                    <th class="py-3 px-5 text-right">{{ __('Review') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline">
                @forelse ($profiles as $profile)
                    <tr>
                        <td class="py-3 px-5">
                            <p class="font-medium text-ink">{{ $profile->user?->name }}</p>
                            <p class="text-xs text-muted">{{ $profile->user?->email }}</p>
                        </td>
                        <td class="py-3 px-5 font-mono text-xs">{{ $profile->student_id }}</td>
                        <td class="py-3 px-5 text-right">
                            <button type="button" wire:click="openDrawer({{ $profile->id }})" class="font-mono text-xs underline">{{ __('Review →') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-12 px-5 text-center text-muted">
                            <p>{{ __('No pending document reviews.') }}</p>
                            <a href="{{ route('institute.students') }}" wire:navigate class="inline-block mt-3 text-xs font-mono underline">{{ __('Browse students →') }}</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-ui.card>

    <x-portal.drawer wire:model="drawerOpen" title="{{ __('Document review') }}">
        @if ($selected)
            <div class="space-y-4 p-1">
                <p class="text-lg font-semibold">{{ $selected->user?->name }}</p>
                <p class="text-xs text-muted">{{ $selected->user?->email }}</p>
                <button type="button" wire:click="approve({{ $selected->id }})" class="w-full px-4 py-2.5 text-xs font-mono bg-ink text-paper rounded-xl">{{ __('Approve documents') }}</button>
                <textarea wire:model="rejectionReason" rows="3" class="w-full px-3 py-2 text-sm border border-hairline rounded-lg" placeholder="{{ __('Rejection reason') }}"></textarea>
                @error('reason') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                <button type="button" wire:click="reject({{ $selected->id }})" class="w-full px-4 py-2.5 text-xs font-mono border border-hairline rounded-xl">{{ __('Reject with reason') }}</button>
            </div>
        @endif
    </x-portal.drawer>
</div>