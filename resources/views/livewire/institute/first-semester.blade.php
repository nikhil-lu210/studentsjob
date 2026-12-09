<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <span class="font-mono text-xs text-muted uppercase tracking-wider">{{ __('Career Office') }}</span>
        <h1 class="text-2xl font-semibold tracking-tight mt-1 text-ink">{{ __('First-semester status') }}</h1>
        <p class="text-sm text-muted mt-2">{{ __('Only the Career Office sets this flag. Students see it as read-only on their timetable.') }}</p>
    </div>

    <x-ui.card :padding="false" class="overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-subtle font-mono text-[11px] uppercase text-muted border-b border-hairline">
                <tr>
                    <th class="py-3 px-4">{{ __('Student') }}</th>
                    <th class="py-3 px-4">{{ __('Email') }}</th>
                    <th class="py-3 px-4">{{ __('Flag') }}</th>
                    <th class="py-3 px-4 text-right">{{ __('Action') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline">
                @forelse ($students as $student)
                    <tr>
                        <td class="py-3 px-4 font-medium text-ink">{{ $student->user?->name }}</td>
                        <td class="py-3 px-4 text-xs text-muted">{{ $student->user?->email }}</td>
                        <td class="py-3 px-4">{{ $student->is_first_semester ? __('Yes') : __('No') }}</td>
                        <td class="py-3 px-4 text-right">
                            <button type="button" wire:click="toggle({{ $student->id }})" class="font-mono text-xs underline">
                                {{ $student->is_first_semester ? __('Clear') : __('Mark first semester') }}
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-10 text-center text-muted">{{ __('No completed student profiles yet.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-ui.card>
</div>
