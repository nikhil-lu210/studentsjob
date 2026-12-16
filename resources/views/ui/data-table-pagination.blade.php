@php
    $pageName = $paginator->getPageName();
@endphp

<nav role="navigation" aria-label="{{ __('Table pagination') }}" class="flex items-center gap-1">
    {{-- Previous --}}
    @if ($paginator->onFirstPage())
        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-hairline text-muted opacity-35" aria-disabled="true">
            <span class="sr-only">{{ __('Previous') }}</span>
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </span>
    @else
        <button
            type="button"
            wire:click="previousPage('{{ $pageName }}')"
            wire:loading.attr="disabled"
            class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-hairline text-ink transition-colors hover:border-ink hover:bg-paper"
        >
            <span class="sr-only">{{ __('Previous') }}</span>
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </button>
    @endif

    @if ($paginator->hasPages())
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="inline-flex h-8 min-w-8 items-center justify-center px-1 font-mono text-[11px] text-muted">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="inline-flex h-8 min-w-8 items-center justify-center rounded-lg bg-ink px-2 font-mono text-[11px] text-paper">{{ $page }}</span>
                    @else
                        <button
                            type="button"
                            wire:click="gotoPage({{ $page }}, '{{ $pageName }}')"
                            class="inline-flex h-8 min-w-8 items-center justify-center rounded-lg border border-hairline px-2 font-mono text-[11px] text-ink transition-colors hover:border-ink hover:bg-paper"
                        >{{ $page }}</button>
                    @endif
                @endforeach
            @endif
        @endforeach
    @else
        <span aria-current="page" class="inline-flex h-8 min-w-8 items-center justify-center rounded-lg bg-ink px-2 font-mono text-[11px] text-paper">
            {{ $paginator->currentPage() }}
        </span>
    @endif

    {{-- Next --}}
    @if ($paginator->hasMorePages())
        <button
            type="button"
            wire:click="nextPage('{{ $pageName }}')"
            wire:loading.attr="disabled"
            class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-hairline text-ink transition-colors hover:border-ink hover:bg-paper"
        >
            <span class="sr-only">{{ __('Next') }}</span>
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </button>
    @else
        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-hairline text-muted opacity-35" aria-disabled="true">
            <span class="sr-only">{{ __('Next') }}</span>
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </span>
    @endif
</nav>
