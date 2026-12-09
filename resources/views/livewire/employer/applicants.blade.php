<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="font-mono text-xs text-muted uppercase tracking-wider">{{ __('Your listing') }}</span>
            <h1 class="text-2xl font-semibold tracking-tight mt-1 text-ink">{{ $listing->title }}</h1>
            <p class="text-sm text-muted mt-1">{{ __('Applicants') }} · {{ $listing->scheduled_hours_per_week }}{{ __('h / week') }}</p>
        </div>
        <a href="{{ route('employer.jobs') }}" wire:navigate class="font-mono text-xs underline underline-offset-4">{{ __('Back to jobs') }}</a>
    </div>

    <div class="flex flex-wrap gap-2">
        <button type="button" wire:click="$set('filter', 'all')" @class(['px-3 py-1.5 text-xs font-mono rounded-lg border', 'bg-ink text-paper border-ink' => $filter === 'all', 'border-hairline' => $filter !== 'all'])>ALL</button>
        @foreach ($statuses as $status)
            <button type="button" wire:click="$set('filter', '{{ $status->value }}')" @class(['px-3 py-1.5 text-xs font-mono rounded-lg border', 'bg-ink text-paper border-ink' => $filter === $status->value, 'border-hairline' => $filter !== $status->value])>
                {{ strtoupper($status->label()) }}
            </button>
        @endforeach
    </div>

    <x-ui.card :padding="false" class="overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-subtle font-mono text-[11px] uppercase text-muted border-b border-hairline">
                <tr>
                    <th class="py-3 px-4">{{ __('Name') }}</th>
                    <th class="py-3 px-4">{{ __('Status group') }}</th>
                    <th class="py-3 px-4">{{ __('Pipeline') }}</th>
                    <th class="py-3 px-4 text-right">{{ __('Open') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline">
                @forelse ($applicants as $applicant)
                    <tr>
                        <td class="py-3 px-4 font-medium text-ink">{{ $applicant->studentProfile?->user?->name }}</td>
                        <td class="py-3 px-4 text-xs text-muted">{{ $applicant->studentProfile?->student_status?->value }}</td>
                        <td class="py-3 px-4"><x-ui.badge tone="subtle">{{ strtoupper($applicant->status->label()) }}</x-ui.badge></td>
                        <td class="py-3 px-4 text-right">
                            <button type="button" wire:click="openSummary({{ $applicant->id }})" class="font-mono text-xs underline">{{ __('Summary') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-10 text-center text-muted">{{ __('No applicants in this filter.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-ui.card>

    <x-portal.drawer wire:model="drawerOpen" title="{{ __('Applicant summary') }}">
        @if ($selected)
            <div class="space-y-4 p-1">
                <div>
                    <p class="text-lg font-semibold text-ink">{{ $selected->studentProfile?->user?->name }}</p>
                    <p class="text-xs text-muted mt-1">{{ __('Status group') }}: {{ $selected->studentProfile?->student_status?->value }}</p>
                    <p class="text-xs text-muted">{{ __('Pipeline') }}: {{ $selected->status->label() }}</p>
                </div>
                <div>
                    <p class="font-mono text-[10px] uppercase text-muted">{{ __('Note') }}</p>
                    <p class="text-sm text-ink mt-1">{{ $selected->note }}</p>
                </div>
                <p class="text-[11px] text-muted">{{ __('Identity documents and ID numbers are not shown to employers.') }}</p>

                @unless ($selected->status->isTerminal() || $selected->status === \App\Enums\ApplicationStatus::Offered)
                    <button type="button" wire:click="shortlist({{ $selected->id }})" class="w-full px-4 py-2.5 text-xs font-mono border border-hairline rounded-xl">{{ __('Shortlist') }}</button>

                    <div class="space-y-2">
                        <label class="font-mono text-[11px] uppercase text-muted">{{ __('Reject reason') }}</label>
                        <select wire:model="rejectTemplate" class="w-full px-3 py-2 text-sm border border-hairline rounded-lg">
                            @foreach ($rejectTemplates as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        <textarea wire:model="rejectNote" rows="2" class="w-full px-3 py-2 text-sm border border-hairline rounded-lg" placeholder="{{ __('Optional note') }}"></textarea>
                        <button type="button" wire:click="reject({{ $selected->id }})" class="w-full px-4 py-2.5 text-xs font-mono border border-hairline rounded-xl">{{ __('Reject') }}</button>
                    </div>

                    <div class="space-y-2 border-t border-hairline pt-4">
                        <label class="font-mono text-[11px] uppercase text-muted">{{ __('Offer weekly hours') }}</label>
                        <input type="number" min="1" wire:model="offerHours" class="w-full px-3 py-2 text-sm border border-hairline rounded-lg" />
                        <label class="font-mono text-[11px] uppercase text-muted">{{ __('Start date') }}</label>
                        <input type="date" wire:model="offerStartsOn" class="w-full px-3 py-2 text-sm border border-hairline rounded-lg" />
                        @error('offered_hours_per_week') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                        @error('offer_starts_on') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                        <button type="button" wire:click="offer({{ $selected->id }})" class="w-full px-4 py-2.5 text-xs font-mono bg-ink text-paper rounded-xl">{{ __('Make offer') }}</button>
                    </div>
                @endunless
            </div>
        @endif
    </x-portal.drawer>
</div>
