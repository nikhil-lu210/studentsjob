@props([
    'listing',
    'empty' => true,
])

@php
    $rows = $listing->relationLoaded('skills') ? $listing->skills : $listing->skills()->with('skill')->get();
@endphp

@if ($rows->isNotEmpty())
    <div {{ $attributes->class('space-y-2') }}>
        <h2 class="text-sm font-semibold text-ink">{{ __('Skills') }}</h2>
        <ul class="flex flex-wrap gap-2">
            @foreach ($rows as $row)
                <li>
                    <x-ui.badge :tone="$row->isRequired() ? 'ink' : 'subtle'">
                        {{ $row->skill?->name }}
                        <span class="opacity-70">· {{ $row->importanceLabel() }}</span>
                    </x-ui.badge>
                </li>
            @endforeach
        </ul>
        <p class="text-xs text-muted">{{ __('A required skill is a hard constraint. Preferred skills only affect ranking.') }}</p>
    </div>
@elseif ($empty)
    <div {{ $attributes->class('space-y-2') }}>
        <h2 class="text-sm font-semibold text-ink">{{ __('Skills') }}</h2>
        <p class="text-sm text-muted">{{ __('No skills listed for this job.') }}</p>
    </div>
@endif
