<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-semibold">{{ __('Compliance rules') }}</h1>
        <p class="text-sm text-muted mt-2">{{ __('Read-only view of active rule sets. Editing remains with Super Admin.') }}</p>
    </div>
    @forelse ($ruleSets as $set)
        <x-ui.card class="space-y-2">
            <p class="font-semibold">{{ $set->label }} (v{{ $set->version }})</p>
            <p class="text-xs text-muted">{{ optional($set->effective_from)->toDateString() }} @if($set->effective_to) – {{ $set->effective_to->toDateString() }} @endif</p>
            <ul class="text-xs space-y-1 border-t border-hairline pt-2">
                @foreach ($set->rules as $rule)
                    <li>{{ $rule->check_key?->value ?? $rule->check_key }} — {{ $rule->student_status?->value ?? 'all' }}</li>
                @endforeach
            </ul>
        </x-ui.card>
    @empty
        <x-ui.card class="text-center py-10 text-muted">{{ __('No compliance rule sets published yet.') }}</x-ui.card>
    @endforelse
</div>