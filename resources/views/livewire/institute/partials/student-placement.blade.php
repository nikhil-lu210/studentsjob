@if ($placement['url'])
    <a href="{{ $placement['url'] }}" wire:navigate class="text-sm font-medium text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">{{ $placement['title'] }}</a>
@else
    <p class="text-sm font-medium text-ink">{{ $placement['title'] }}</p>
@endif
<p class="mt-1 text-sm text-ink">{{ $placement['company'] }}</p>
<p class="mt-0.5 text-sm text-muted">{{ $placement['detail'] }}</p>
@if ($placement['note'])
    <p class="mt-1 text-xs text-muted">{{ $placement['note'] }}</p>
@endif
