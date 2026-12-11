<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Applications & placements') }}</h1>
            <p class="text-sm text-muted mt-2">{{ __('Read-only tracker of your students’ job applications.') }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            @foreach (['all' => __('ALL')] + collect(\App\Enums\ApplicationStatus::cases())->mapWithKeys(fn ($s) => [$s->value => strtoupper($s->value)])->all() as $key => $label)
                <button type="button" wire:click="$set('filter', '{{ $key }}')" @class(['px-3 py-2 text-xs font-mono rounded-lg border', 'bg-ink text-paper' => $filter === $key])>{{ $label }}</button>
            @endforeach
        </div>
    </div>

    <x-ui.card :padding="false">
        <table class="w-full text-sm text-left">
            <thead class="bg-subtle font-mono text-[11px] uppercase text-muted">
                <tr>
                    <th class="py-3 px-5">{{ __('Student') }}</th>
                    <th class="py-3 px-5">{{ __('Role') }}</th>
                    <th class="py-3 px-5">{{ __('Status') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline">
                @forelse ($applications as $application)
                    <tr>
                        <td class="py-3 px-5">{{ $application->studentProfile?->user?->name }}</td>
                        <td class="py-3 px-5 text-xs">{{ $application->jobListing?->title }}</td>
                        <td class="py-3 px-5 text-xs uppercase">{{ $application->status->value }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="py-12 text-center text-muted">{{ __('No applications for your students yet.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-ui.card>
</div>