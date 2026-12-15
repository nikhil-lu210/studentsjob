@if ($applicationStats)
    <x-portal.modal wire:model="statsOpen" :title="$applicationStats['name']" maxWidth="max-w-xl">
        <p class="text-sm text-muted">{{ __('Every box opens the applications in that group.') }}</p>
        <div class="mt-4 grid gap-3" style="grid-template-columns: repeat(4, minmax(0, 1fr))">
            @foreach ($applicationStats['counts'] as $item)
                <button
                    type="button"
                    wire:click="openApplicationList('{{ $item['key'] }}')"
                    wire:key="admin-stat-{{ $item['key'] }}"
                    class="rounded-xl border border-hairline px-3 py-3 text-left transition-colors hover:border-ink"
                >
                    <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ $item['label'] }}</p>
                    <p class="mt-1 text-lg font-semibold text-ink">{{ $item['value'] }}</p>
                </button>
            @endforeach
        </div>
        <p class="mt-2 text-xs text-muted">{{ __('Pending means submitted or viewed, and not yet shortlisted.') }}</p>
        <div class="mt-5 space-y-5 border-t border-hairline pt-4">
            <div>
                <h3 class="text-sm font-semibold text-ink">{{ __('Working now') }}</h3>
                @if ($applicationStats['current'] === [])
                    <p class="mt-2 text-sm text-muted">{{ __('Not in a placement right now.') }}</p>
                @else
                    <ul class="mt-3 space-y-3">
                        @foreach ($applicationStats['current'] as $placement)
                            <li class="rounded-xl border border-hairline px-3 py-3" wire:key="admin-current-{{ $loop->index }}">
                                @include('livewire.institute.partials.student-placement', ['placement' => $placement])
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
            @if ($applicationStats['upcoming'] !== [])
                <div>
                    <h3 class="text-sm font-semibold text-ink">{{ __('Starting soon') }}</h3>
                    <ul class="mt-3 space-y-3">
                        @foreach ($applicationStats['upcoming'] as $placement)
                            <li class="rounded-xl border border-hairline px-3 py-3" wire:key="admin-upcoming-{{ $loop->index }}">
                                @include('livewire.institute.partials.student-placement', ['placement' => $placement])
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </x-portal.modal>
@endif

@if ($applicationList)
    <x-portal.modal wire:model="listOpen" :title="$applicationList['title']" maxWidth="max-w-lg" layer="top">
        @if ($applicationList['rows'] === [])
            <p class="text-sm text-muted">{{ __('No applications in this group.') }}</p>
        @else
            <ul class="divide-y divide-hairline">
                @foreach ($applicationList['rows'] as $row)
                    <li class="flex items-center gap-3 py-3" wire:key="admin-app-row-{{ $loop->index }}">
                        <div class="min-w-0 flex-1">
                            @if ($row['who'])
                                @if ($row['whoUrl'])
                                    <a href="{{ $row['whoUrl'] }}" wire:navigate class="block truncate text-sm font-medium text-ink underline decoration-transparent underline-offset-4 hover:decoration-ink">{{ $row['who'] }}</a>
                                @else
                                    <p class="truncate text-sm font-medium text-ink">{{ $row['who'] }}</p>
                                @endif
                            @endif
                            @if ($row['who'])
                                @if (! empty($row['institute']))
                                    @if (! empty($row['instituteUrl']))
                                        <a href="{{ $row['instituteUrl'] }}" wire:navigate class="mt-0.5 block truncate text-sm text-ink underline decoration-transparent underline-offset-4 hover:decoration-ink">{{ $row['institute'] }}</a>
                                    @else
                                        <p class="mt-0.5 truncate text-sm text-ink">{{ $row['institute'] }}</p>
                                    @endif
                                @endif
                                @if ($row['showJob'] ?? true)
                                    @if (! empty($row['jobUrl']))
                                        <a href="{{ $row['jobUrl'] }}" wire:navigate class="mt-0.5 block truncate text-sm text-muted underline decoration-transparent underline-offset-4 hover:decoration-ink">{{ $row['title'] }}</a>
                                    @else
                                        <p class="mt-0.5 truncate text-sm text-muted">{{ $row['title'] }}</p>
                                    @endif
                                @endif
                            @else
                                @if (! empty($row['jobUrl']))
                                    <a href="{{ $row['jobUrl'] }}" wire:navigate class="block truncate text-sm font-medium text-ink underline decoration-transparent underline-offset-4 hover:decoration-ink">{{ $row['title'] }}</a>
                                @else
                                    <p class="truncate text-sm font-medium text-ink">{{ $row['title'] }}</p>
                                @endif
                                @if ($row['employerUrl'])
                                    <a href="{{ $row['employerUrl'] }}" wire:navigate class="mt-0.5 block truncate text-xs text-muted underline decoration-transparent underline-offset-4 hover:decoration-ink">{{ $row['company'] }}</a>
                                @else
                                    <p class="mt-0.5 truncate text-xs text-muted">{{ $row['company'] }}</p>
                                @endif
                            @endif
                        </div>
                        <p class="shrink-0 font-mono text-xs text-muted">{{ $row['appliedAt'] }}</p>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-portal.modal>
@endif
