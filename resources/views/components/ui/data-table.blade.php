@props([
    'searchPlaceholder' => null,
    'searchModel' => 'search',
    'showSearch' => true,
    'emptyTitle' => null,
    'emptyDescription' => null,
    'paginator' => null,
    'hasRows' => null,
    'perPageOptions' => [10, 25, 50],
    'showPerPage' => true,
])

@php
    $searchPlaceholder = $searchPlaceholder ?? __('Search…');
    $emptyTitle = $emptyTitle ?? __('No results found');
    $resolvedHasRows = $hasRows;
    if ($resolvedHasRows === null) {
        $resolvedHasRows = $paginator instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator
            ? $paginator->total() > 0
            : true;
    }
    $isPaginator = $paginator instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
@endphp

<div {{ $attributes->class('w-full overflow-hidden rounded-2xl border border-hairline bg-paper shadow-card') }}>
    {{-- Toolbar --}}
    @if ($showSearch || isset($filters) || isset($actions))
        <div class="flex w-full flex-col gap-3 border-b border-hairline bg-subtle px-4 py-3 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex w-full min-w-0 flex-col gap-3 sm:flex-row sm:items-center">
                @if ($showSearch)
                    <div class="relative w-full sm:max-w-[18rem]">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.3-4.3m1.8-5.2a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                        </svg>
                        <input
                            type="search"
                            wire:model.live.debounce.300ms="{{ $searchModel }}"
                            placeholder="{{ $searchPlaceholder }}"
                            class="w-full rounded-lg border border-hairline bg-paper py-2 pl-9 pr-3 text-sm placeholder:text-neutral-400 focus:border-ink focus:outline-none"
                        />
                    </div>
                @endif

                @isset($filters)
                    <div class="flex flex-wrap items-center gap-1.5">
                        {{ $filters }}
                    </div>
                @endisset
            </div>

            @isset($actions)
                <div class="flex shrink-0 items-center gap-2">
                    {{ $actions }}
                </div>
            @endisset
        </div>
    @endif

    {{-- Table --}}
    <div class="w-full overflow-x-auto" wire:loading.class="opacity-60" wire:target="search,perPage,gotoPage,previousPage,nextPage,filter">
        <table class="w-full border-collapse text-left text-sm" style="width: 100%; min-width: 100%;">
            <thead class="border-b border-hairline bg-subtle">
                <tr class="font-mono text-[10px] uppercase tracking-wider text-muted">
                    {{ $head }}
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline bg-paper">
                @if ($resolvedHasRows)
                    {{ $body }}
                @else
                    <tr>
                        <td colspan="100" class="px-5 py-14 text-center">
                            <div class="mx-auto flex max-w-sm flex-col items-center">
                                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-full border border-hairline bg-subtle">
                                    <svg class="h-4 w-4 text-muted" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5h18M6 12h12M9 16.5h6" />
                                    </svg>
                                </div>
                                <p class="text-sm font-medium text-ink">{{ $emptyTitle }}</p>
                                @if ($emptyDescription)
                                    <p class="mt-1 text-xs leading-relaxed text-muted">{{ $emptyDescription }}</p>
                                @endif
                                @isset($emptyAction)
                                    <div class="mt-4">{{ $emptyAction }}</div>
                                @endisset
                            </div>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    {{-- Footer --}}
    @if ($isPaginator && $paginator->total() > 0)
        <div class="flex w-full flex-col gap-3 border-t border-hairline bg-subtle px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-3">
                <p class="font-mono text-[11px] text-muted">
                    {{ __('Showing :from–:to of :total', [
                        'from' => $paginator->firstItem() ?? 0,
                        'to' => $paginator->lastItem() ?? 0,
                        'total' => $paginator->total(),
                    ]) }}
                </p>

                @if ($showPerPage)
                    <label class="inline-flex items-center gap-2 font-mono text-[11px] text-muted">
                        <span>{{ __('Rows') }}</span>
                        <select
                            wire:model.live="perPage"
                            class="rounded-md border border-hairline bg-paper px-2 py-1 text-[11px] text-ink focus:border-ink focus:outline-none"
                        >
                            @foreach ($perPageOptions as $option)
                                <option value="{{ $option }}">{{ $option }}</option>
                            @endforeach
                        </select>
                    </label>
                @endif
            </div>

            <div>
                {{ $paginator->onEachSide(1)->links('ui.data-table-pagination') }}
            </div>
        </div>
    @endif
</div>
