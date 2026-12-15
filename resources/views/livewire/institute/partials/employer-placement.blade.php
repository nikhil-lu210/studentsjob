@if ($placement['profileUrl'])
    <a href="{{ $placement['profileUrl'] }}" wire:navigate class="text-sm font-medium text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">{{ $placement['name'] }}</a>
@else
    <p class="text-sm font-medium text-ink">{{ $placement['name'] }}</p>
@endif
@if ($placement['jobUrl'])
    <a href="{{ $placement['jobUrl'] }}" wire:navigate class="mt-1 block text-sm text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">{{ $placement['title'] }}</a>
@else
    <p class="mt-1 text-sm text-ink">{{ $placement['title'] }}</p>
@endif
@if ($placement['detail'] !== '')
    <p class="mt-0.5 text-sm text-muted">{{ $placement['detail'] }}</p>
@endif
<p class="mt-1 text-xs text-muted">
    @if ($placement['joined'])
        {{ $whenLabel }} {{ $placement['joined'] }}
    @else
        {{ __('Joining date not set') }}
    @endif
</p>
@if ($placement['note'])
    <p class="mt-1 text-xs text-muted">{{ $placement['note'] }}</p>
@endif
