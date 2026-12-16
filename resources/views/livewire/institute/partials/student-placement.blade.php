@if ($placement['url'])
    <a href="{{ $placement['url'] }}" wire:navigate class="text-sm font-medium text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">{{ $placement['title'] }}</a>
@else
    <p class="text-sm font-medium text-ink">{{ $placement['title'] }}</p>
@endif
@if (! empty($placement['institute']) || ! empty($placement['jobTitle']))
    @if (! empty($placement['institute']))
        @if (! empty($placement['instituteUrl']))
            <a href="{{ $placement['instituteUrl'] }}" wire:navigate class="mt-1 block text-sm text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">{{ $placement['institute'] }}</a>
        @else
            <p class="mt-1 text-sm text-ink">{{ $placement['institute'] }}</p>
        @endif
    @endif
    @if (! empty($placement['jobTitle']))
        @if (! empty($placement['jobUrl']))
            <a href="{{ $placement['jobUrl'] }}" wire:navigate class="mt-0.5 block text-sm text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">{{ $placement['jobTitle'] }}</a>
        @else
            <p class="mt-0.5 text-sm text-ink">{{ $placement['jobTitle'] }}</p>
        @endif
    @endif
@else
    <p class="mt-1 text-sm text-ink">{{ $placement['company'] }}</p>
@endif
<p class="mt-0.5 text-sm text-muted">{{ $placement['detail'] }}</p>
@if ($placement['note'])
    <p class="mt-1 text-xs text-muted">{{ $placement['note'] }}</p>
@endif
