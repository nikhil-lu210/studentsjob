@props(['application'])

@php
    $pipeline = $application->pipeline();
@endphp

<div class="space-y-4">
    <ol class="flex">
        @foreach ($pipeline['steps'] as $step)
            <li class="relative flex-1">
                @unless ($loop->first)
                    <span @class([
                        'absolute left-0 right-1/2 top-3.5 h-px',
                        'bg-ink' => in_array($pipeline['steps'][$loop->index - 1]['state'], ['done', 'current'], true) && $step['state'] !== 'upcoming',
                        'bg-hairline' => ! (in_array($pipeline['steps'][$loop->index - 1]['state'], ['done', 'current'], true) && $step['state'] !== 'upcoming'),
                    ])></span>
                @endunless
                @unless ($loop->last)
                    <span @class([
                        'absolute left-1/2 right-0 top-3.5 h-px',
                        'bg-ink' => $step['state'] === 'done',
                        'bg-hairline' => $step['state'] !== 'done',
                    ])></span>
                @endunless
                <div class="relative flex flex-col items-center px-1">
                    <span @class([
                        'flex h-7 w-7 items-center justify-center rounded-full text-[11px] font-semibold',
                        'bg-ink text-paper' => in_array($step['state'], ['done', 'current'], true),
                        'ring-4 ring-ink/10' => $step['state'] === 'current',
                        'border border-hairline bg-paper text-muted' => $step['state'] === 'upcoming',
                        'bg-red-700 text-paper' => $step['state'] === 'stopped',
                    ])>
                        @if ($step['state'] === 'done')
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-7.2 7.2a1 1 0 0 1-1.4 0L3.3 9.1a1 1 0 1 1 1.4-1.4l4.1 4.1 6.5-6.5a1 1 0 0 1 1.4 0Z" clip-rule="evenodd" />
                            </svg>
                        @elseif ($step['state'] === 'stopped')
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.3 5.3a1 1 0 0 1 1.4 0L10 8.6l3.3-3.3a1 1 0 1 1 1.4 1.4L11.4 10l3.3 3.3a1 1 0 0 1-1.4 1.4L10 11.4l-3.3 3.3a1 1 0 0 1-1.4-1.4L8.6 10 5.3 6.7a1 1 0 0 1 0-1.4Z" clip-rule="evenodd" />
                            </svg>
                        @else
                            {{ $loop->iteration }}
                        @endif
                    </span>
                    <span @class([
                        'mt-2 text-center text-[10px] font-medium leading-tight sm:text-xs',
                        'text-ink' => $step['state'] !== 'upcoming',
                        'text-muted' => $step['state'] === 'upcoming',
                    ])>{{ $step['label'] }}</span>
                </div>
            </li>
        @endforeach
    </ol>

    <div class="grid gap-3 rounded-xl bg-subtle/70 px-4 py-3 sm:grid-cols-2">
        <div>
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Now') }}</p>
            <p class="mt-1 text-sm font-medium text-ink">{{ $pipeline['now'] }}</p>
            @if ($pipeline['viewed_on'] && $application->status->value !== 'submitted')
                <p class="mt-1 text-xs text-muted">{{ __('Employer viewed :when', ['when' => $pipeline['viewed_on']]) }}</p>
            @endif
        </div>
        <div>
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Next') }}</p>
            <p class="mt-1 text-sm text-ink">{{ $pipeline['next'] }}</p>
        </div>
    </div>
</div>
