<div class="max-w-7xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Reported listings') }}</h1>
        <p class="text-sm text-muted mt-2">{{ __('Review student-reported jobs from collaborating employers. You can unpublish only listings your Career Office created.') }}</p>
    </div>

    <div class="space-y-3">
        @forelse ($listings as $listing)
            @php
                $hash = $encoder->encode($listing->id);
                $manage = ($canManage)($listing);
            @endphp
            <x-ui.card class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <x-ui.badge tone="ink">{{ __('REPORTED') }} ×{{ $listing->reports->count() }}</x-ui.badge>
                    <h2 class="text-base font-semibold mt-1">{{ $listing->title }}</h2>
                    <p class="text-xs text-muted">{{ $listing->company_name }}</p>
                </div>
                @if ($manage && $listing->is_published)
                    <button type="button" wire:click="unpublish('{{ $hash }}')" wire:confirm="{{ __('Unpublish this listing?') }}" class="px-3.5 py-2 text-xs font-mono bg-ink text-paper rounded-lg">{{ __('Unpublish') }}</button>
                @elseif (! $manage)
                    <p class="text-xs font-mono text-muted">{{ __('Employer-owned — Career Office cannot unpublish') }}</p>
                @endif
            </x-ui.card>
        @empty
            <x-ui.card class="py-10 text-center text-muted">{{ __('No reported listings from partner employers.') }}</x-ui.card>
        @endforelse
    </div>
</div>
