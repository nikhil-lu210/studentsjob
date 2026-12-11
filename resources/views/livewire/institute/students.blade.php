<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Students') }}</h1>
            <p class="text-sm text-muted mt-2">{{ __('Search students registered under your institution.') }}</p>
        </div>
        <input type="search" wire:model.live.debounce.300ms="search" class="px-3 py-2 text-sm border border-hairline rounded-lg w-full md:w-72" placeholder="{{ __('Name, email, or student ID') }}" />
    </div>

    <x-ui.card :padding="false" class="overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-subtle font-mono text-[11px] uppercase text-muted">
                <tr>
                    <th class="py-3 px-5">{{ __('Name') }}</th>
                    <th class="py-3 px-5">{{ __('Student ID') }}</th>
                    <th class="py-3 px-5">{{ __('Documents') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline">
                @forelse ($profiles as $profile)
                    <tr>
                        <td class="py-3 px-5">
                            <p class="font-medium">{{ $profile->user?->name }}</p>
                            <p class="text-xs text-muted">{{ $profile->user?->email }}</p>
                        </td>
                        <td class="py-3 px-5 font-mono text-xs">{{ $profile->student_id }}</td>
                        <td class="py-3 px-5 text-xs uppercase">{{ $profile->documents_status?->value ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-12 text-center text-muted">
                            <p>{{ __('No students found.') }}</p>
                            <a href="{{ route('institute.settings.domains') }}" wire:navigate class="inline-block mt-3 text-xs font-mono underline">{{ __('Check allowed email domains →') }}</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-ui.card>
</div>