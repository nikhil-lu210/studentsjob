<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Vacancies') }}</h1>
            <p class="text-sm text-muted mt-2">{{ __('Job listings from collaborating employers. Publish or unpublish only listings your Career Office created.') }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @foreach (['published' => __('ACTIVE'), 'paused' => __('PAUSED'), 'closed' => __('CLOSED')] as $key => $label)
                <button type="button" wire:click="$set('filter', '{{ $key }}')" @class(['px-3.5 py-2 text-xs font-mono rounded-lg border', 'bg-ink text-paper border-ink' => $filter === $key, 'bg-paper border-hairline' => $filter !== $key])>{{ $label }}</button>
            @endforeach
            <a href="{{ route('institute.vacancies.create') }}" wire:navigate class="px-3.5 py-2 text-xs font-mono bg-ink text-paper rounded-lg">{{ __('Post a job') }}</a>
        </div>
    </div>

    <div class="space-y-3">
        @forelse ($listings as $listing)
            @php
                $hash = $encoder->encode($listing->id);
                $manage = ($canManage)($listing);
            @endphp
            <x-ui.card class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <x-ui.badge tone="subtle">{{ strtoupper($listing->lifecycle_status->label()) }}</x-ui.badge>
                        @if ($listing->posted_by_institution_id)
                            <x-ui.badge tone="ink">{{ __('Posted by Career Office') }}</x-ui.badge>
                        @endif
                    </div>
                    <h2 class="text-base font-semibold mt-1">{{ $listing->title }}</h2>
                    <p class="text-xs text-muted">{{ $listing->company_name }}</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    @if ($manage)
                        <a href="{{ route('institute.vacancies.edit', $hash) }}" wire:navigate class="px-3.5 py-2 text-xs font-mono border border-hairline rounded-lg">{{ __('Edit') }}</a>
                        @if ($listing->is_published)
                            <button type="button" wire:click="unpublish('{{ $hash }}')" wire:confirm="{{ __('Unpublish this listing?') }}" class="px-3.5 py-2 text-xs font-mono bg-ink text-paper rounded-lg">{{ __('Unpublish') }}</button>
                        @endif
                    @endif
                </div>
            </x-ui.card>
        @empty
            <x-ui.card class="py-10 text-center space-y-3">
                <p class="text-muted">{{ __('No listings in this tab.') }}</p>
                <a href="{{ route('institute.vacancies.create') }}" wire:navigate class="inline-flex px-3.5 py-2 text-xs font-mono bg-ink text-paper rounded-lg">{{ __('Post a job for an employer') }}</a>
            </x-ui.card>
        @endforelse
    </div>
</div>
