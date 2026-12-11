<div class="mx-auto max-w-5xl space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Academic calendar') }}</h1>
            <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ __('Terms and teaching periods used for compliance scheduling.') }}</p>
        </div>
        <button
            type="button"
            wire:click="openCreateTerm"
            class="inline-flex shrink-0 rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper shadow-soft transition-opacity hover:opacity-90"
        >
            {{ __('Add term') }}
        </button>
    </div>

    <x-ui.data-table
        :paginator="$terms"
        :search-placeholder="__('Search term name')"
        :empty-title="__('No academic terms yet')"
        :empty-description="__('Create a term to define teaching periods for compliance scheduling.')"
    >
        <x-slot:empty-action>
            <button
                type="button"
                wire:click="openCreateTerm"
                class="inline-flex rounded-lg bg-ink px-3.5 py-2 font-mono text-[11px] text-paper"
            >
                {{ __('Create your first term') }}
            </button>
        </x-slot:empty-action>

        <x-slot:head>
            <x-ui.data-table-th width="30%">{{ __('Term') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="24%">{{ __('Dates') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="12%">{{ __('Status') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="10%">{{ __('Periods') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="24%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($terms as $academicTerm)
                <tr class="transition-colors hover:bg-subtle/80" wire:key="term-{{ $academicTerm->id }}">
                    <x-ui.data-table-td>
                        <p class="font-medium text-ink">{{ $academicTerm->name }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="font-mono text-xs">
                            {{ $academicTerm->starts_on->format('d M Y') }} – {{ $academicTerm->ends_on->format('d M Y') }}
                        </span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge :tone="$academicTerm->is_active ? 'ink' : 'subtle'">
                            {{ $academicTerm->is_active ? __('ACTIVE') : __('INACTIVE') }}
                        </x-ui.badge>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <span class="font-mono text-xs">{{ $academicTerm->periods->count() }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <div class="inline-flex flex-nowrap items-center justify-end gap-1">
                            <x-ui.data-table-action wire:click="openEditTerm({{ $academicTerm->id }})">{{ __('Edit') }}</x-ui.data-table-action>
                            <x-ui.data-table-action wire:click="openCreatePeriod({{ $academicTerm->id }})">{{ __('Add period') }}</x-ui.data-table-action>
                        </div>
                    </x-ui.data-table-td>
                </tr>
                @if ($academicTerm->periods->isNotEmpty())
                    <tr wire:key="term-periods-{{ $academicTerm->id }}" class="bg-subtle/40">
                        <x-ui.data-table-td colspan="5">
                            <ul class="space-y-1.5 text-xs">
                                @foreach ($academicTerm->periods as $period)
                                    <li class="flex items-center justify-between gap-3 border-b border-hairline/60 pb-1.5 last:border-0 last:pb-0">
                                        <span class="text-ink">
                                            {{ $period->label }}
                                            <span class="text-muted">({{ $period->kind->label() }})</span>
                                            <span class="font-mono text-[10px] text-muted">
                                                {{ $period->starts_on->toDateString() }} – {{ $period->ends_on->toDateString() }}
                                            </span>
                                        </span>
                                        <x-ui.data-table-action wire:click="openEditPeriod({{ $period->id }})">{{ __('Edit') }}</x-ui.data-table-action>
                                    </li>
                                @endforeach
                            </ul>
                        </x-ui.data-table-td>
                    </tr>
                @endif
            @endforeach
        </x-slot:body>
    </x-ui.data-table>

    @if ($termModalOpen)
        <x-ui.card class="space-y-4">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">
                {{ $editingTermId ? __('Edit term') : __('New term') }}
            </p>
            <x-form.field>
                <x-form.label required>{{ __('Term name') }}</x-form.label>
                <x-form.input wire:model="termName" />
                <x-form.error name="termName" />
            </x-form.field>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <x-form.field>
                    <x-form.label required>{{ __('Starts on') }}</x-form.label>
                    <x-form.date model="termStartsOn" :value="$termStartsOn" />
                    <x-form.error name="termStartsOn" />
                </x-form.field>
                <x-form.field>
                    <x-form.label required>{{ __('Ends on') }}</x-form.label>
                    <x-form.date model="termEndsOn" :value="$termEndsOn" />
                    <x-form.error name="termEndsOn" />
                </x-form.field>
            </div>
            <x-form.checkbox wire:model="termIsActive">{{ __('Active term') }}</x-form.checkbox>
            <button
                type="button"
                wire:click="saveTerm"
                class="inline-flex rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper"
            >
                {{ __('Save term') }}
            </button>
        </x-ui.card>
    @endif

    @if ($periodModalOpen)
        <x-ui.card class="space-y-4">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted">
                {{ $editingPeriodId ? __('Edit period') : __('New period') }}
            </p>
            <x-form.field>
                <x-form.label required>{{ __('Period label') }}</x-form.label>
                <x-form.input wire:model="periodLabel" />
                <x-form.error name="periodLabel" />
            </x-form.field>
            <x-form.field>
                <x-form.label required>{{ __('Kind') }}</x-form.label>
                <x-form.nice-select
                    model="periodKind"
                    :value="$periodKind"
                    :options="collect(\App\Enums\AcademicPeriodKind::cases())->map(fn ($k) => ['value' => $k->value, 'label' => $k->label()])->values()->all()"
                />
                <x-form.error name="periodKind" />
            </x-form.field>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <x-form.field>
                    <x-form.label required>{{ __('Starts on') }}</x-form.label>
                    <x-form.date model="periodStartsOn" :value="$periodStartsOn" />
                    <x-form.error name="periodStartsOn" />
                </x-form.field>
                <x-form.field>
                    <x-form.label required>{{ __('Ends on') }}</x-form.label>
                    <x-form.date model="periodEndsOn" :value="$periodEndsOn" />
                    <x-form.error name="periodEndsOn" />
                </x-form.field>
            </div>
            <button
                type="button"
                wire:click="savePeriod"
                class="inline-flex rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper"
            >
                {{ __('Save period') }}
            </button>
        </x-ui.card>
    @endif
</div>