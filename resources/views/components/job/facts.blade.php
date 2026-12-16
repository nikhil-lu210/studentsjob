@props(['listing' => null])

@if ($listing)
    <span {{ $attributes }}>
        {{ $listing->roleKindLabel() }}
        <span class="opacity-40">·</span>
        {{ __(':hours hrs/wk', ['hours' => $listing->scheduled_hours_per_week]) }}
    </span>
@endif
