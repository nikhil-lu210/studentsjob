@props(['brief'])

<section class="space-y-4 rounded-xl border border-hairline bg-subtle/50 p-4">
    <div>
        <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('This semester') }}</p>
        <p class="mt-1 text-sm font-medium text-ink">{{ $brief['semester'] }}</p>
    </div>

    <div>
        <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Work permission') }}</p>
        <p class="mt-1 text-sm text-ink">{{ $brief['hours'] }}</p>
        @if ($brief['hours_over_cap'])
            <p class="mt-1 text-sm font-medium text-ink">{{ __('This role would go over the weekly cap.') }}</p>
        @endif
    </div>

    <div>
        <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Role hours') }}</p>
        <p class="mt-1 text-sm text-ink">{{ $brief['role_schedule'] }}</p>
    </div>

    <div>
        <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Classes') }}</p>
        @if ($brief['classes'] !== [])
            <ul class="mt-1 space-y-1">
                @foreach ($brief['classes'] as $line)
                    <li class="text-sm text-ink">{{ $line }}</li>
                @endforeach
            </ul>
        @else
            <p class="mt-1 text-sm text-muted">{{ $brief['classes_note'] }}</p>
        @endif
    </div>

    <div>
        <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Files') }}</p>
        <ul class="mt-1 space-y-1">
            @foreach ($brief['files'] as $file)
                <li class="text-sm">
                    @if ($file['url'])
                        <a href="{{ $file['url'] }}" class="text-ink underline underline-offset-4">{{ $file['label'] }}</a>
                    @else
                        <span class="text-muted">{{ $file['label'] }} · {{ __('Not uploaded') }}</span>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>

    <div>
        <p class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Experience') }}</p>
        @if ($brief['experience'] !== [])
            <ul class="mt-1 space-y-1">
                @foreach ($brief['experience'] as $line)
                    <li class="text-sm text-ink">{{ $line }}</li>
                @endforeach
            </ul>
        @else
            <p class="mt-1 text-sm text-muted">{{ $brief['experience_note'] }}</p>
        @endif
    </div>
</section>
