<div class="mx-auto w-full max-w-3xl space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Class Routine') }}</h1>
            <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-muted">
                {{ __('Upload one combined timetable for the whole institute. Choose the year and session, then publish the CSV. Not tied to a degree or program.') }}
            </p>
        </div>
        <button
            type="button"
            wire:click="downloadTemplate"
            class="inline-flex shrink-0 items-center justify-center rounded-lg border border-hairline px-3.5 py-2 font-mono text-[11px] text-ink transition-colors hover:border-ink"
        >
            {{ __('CSV template') }}
        </button>
    </div>

    @if ($sessions->isEmpty())
        <section class="rounded-xl border border-hairline bg-paper p-5">
            <p class="text-sm text-muted">
                {{ __('Add at least one teaching session first.') }}
                <a href="{{ route('institute.academic.courses') }}" wire:navigate class="font-medium text-ink underline decoration-hairline underline-offset-2">{{ __('Sessions & Programs') }}</a>
            </p>
        </section>
    @else
        <section class="rounded-xl border border-hairline bg-paper p-5 sm:p-6 space-y-4">
            <form wire:submit="uploadRoutine" class="space-y-4">
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <x-form.label>{{ __('Year') }}</x-form.label>
                        <x-form.nice-select
                            model="sessionYear"
                            :value="$sessionYear"
                            :options="$yearOptions"
                            placeholder="{{ __('Select year') }}"
                        />
                        <x-form.error name="sessionYear" />
                        <p class="mt-1 text-xs text-muted">{{ __('Year when this session starts (e.g. Winter 2026 starts October 2026).') }}</p>
                    </div>
                    <div>
                        <x-form.label>{{ __('Session') }}</x-form.label>
                        <x-form.nice-select
                            model="academicSessionId"
                            :value="$academicSessionId"
                            :options="$sessionOptions"
                            placeholder="{{ __('Select session') }}"
                        />
                        <x-form.error name="academicSessionId" />
                    </div>
                </div>

                @if ($previewWindow)
                    <p class="rounded-lg bg-subtle/60 px-3 py-2 text-sm text-ink">
                        {{ __('Date window') }}:
                        <span class="font-mono text-xs">{{ $previewWindow['starts_on'] }} → {{ $previewWindow['ends_on'] }}</span>
                        @if ($existing)
                            · {{ __('Already published (:count slots) — upload replaces it.', ['count' => $existing->slots->count()]) }}
                        @endif
                    </p>
                @endif

                <div>
                    <x-form.label>{{ __('Routine CSV') }}</x-form.label>
                    <input type="file" wire:model="routineFile" accept=".csv,text/csv" class="mt-1 block w-full text-sm" />
                    <x-form.error name="routineFile" />
                </div>

                @if ($uploadMessage)
                    <p class="text-sm text-ink">{{ $uploadMessage }}</p>
                @endif

                <button type="submit" class="rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper">
                    {{ __('Publish routine') }}
                </button>
            </form>
        </section>
    @endif

    @if ($recent->isNotEmpty())
        <section class="space-y-3">
            <h2 class="text-sm font-semibold text-ink">{{ __('Recent uploads') }}</h2>
            <ul class="divide-y divide-hairline rounded-xl border border-hairline bg-paper">
                @foreach ($recent as $row)
                    <li class="px-4 py-3 text-sm">
                        <p class="font-medium text-ink">{{ $row->label() }}</p>
                        <p class="mt-0.5 font-mono text-[11px] text-muted">
                            {{ $row->slots_count }} {{ __('slots') }}
                            · {{ $row->uploaded_at?->format('M j, Y H:i') }}
                        </p>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</div>
