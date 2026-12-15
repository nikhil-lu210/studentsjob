@if ($applicationStats)
    <x-portal.modal wire:model="statsOpen" :title="$applicationStats['name']" maxWidth="max-w-xl">
        <p class="text-sm text-muted">{{ $applicationStats['intro'] }}</p>

        <div class="mt-4 grid gap-3" style="grid-template-columns: repeat(4, minmax(0, 1fr))">
            @foreach ($applicationStats['counts'] as $item)
                <button
                    type="button"
                    wire:click="openApplicationList('{{ $item['key'] }}')"
                    wire:key="stat-{{ $item['key'] }}"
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
                    <p class="mt-2 text-sm text-muted">{{ __('No students from your institution are working here right now.') }}</p>
                @else
                    <ul class="mt-3 space-y-3">
                        @foreach ($applicationStats['current'] as $placement)
                            <li class="rounded-xl border border-hairline px-3 py-3" wire:key="current-{{ $loop->index }}">
                                @include('livewire.institute.partials.employer-placement', ['placement' => $placement, 'whenLabel' => __('Joined')])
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
                            <li class="rounded-xl border border-hairline px-3 py-3" wire:key="upcoming-{{ $loop->index }}">
                                @include('livewire.institute.partials.employer-placement', ['placement' => $placement, 'whenLabel' => __('Starts')])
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
                    <li class="flex items-center gap-3 py-3" wire:key="applicant-{{ $loop->index }}">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-ink font-mono text-xs font-semibold text-paper">{{ $row['initials'] }}</span>
                        <div class="min-w-0 flex-1">
                            @if ($row['profileUrl'])
                                <a href="{{ $row['profileUrl'] }}" wire:navigate class="block truncate text-sm font-medium text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">{{ $row['name'] }}</a>
                            @else
                                <p class="truncate text-sm font-medium text-ink">{{ $row['name'] }}</p>
                            @endif
                            <p class="mt-0.5 truncate text-xs text-muted">{{ $row['title'] }}</p>
                        </div>
                        <p class="shrink-0 font-mono text-xs text-muted">{{ $row['appliedAt'] }}</p>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-portal.modal>
@endif
