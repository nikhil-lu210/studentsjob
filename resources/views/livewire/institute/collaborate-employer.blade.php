<div class="mx-auto w-full max-w-7xl space-y-5">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Collaborate with an employer') }}</h1>
        <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ __('Start a partnership with an approved employer. They then appear under All partners, and your students can see their roles.') }}</p>
    </div>

    <x-ui.data-table
        class="w-full"
        :paginator="$employers"
        :search-placeholder="__('Company, email, or registration')"
        :empty-title="__('No employers to add')"
        :empty-description="__('Every approved employer is already a partner, or none are approved yet.')"
    >
        <x-slot:head>
            <x-ui.data-table-th width="34%">{{ __('Company') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="28%">{{ __('Email') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="20%">{{ __('Registration') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="18%">{{ __('Actions') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($employers as $employer)
                <tr class="transition-colors hover:bg-subtle" wire:key="employer-{{ $employer->id }}">
                    <x-ui.data-table-td>
                        <x-ui.entity-link :href="route('institute.employers.show', $employer)" class="block truncate font-medium">{{ $employer->company_name }}</x-ui.entity-link>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="truncate">{{ $employer->user?->email }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <span class="font-mono text-xs">{{ $employer->registration_id }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <button
                            type="button"
                            wire:click="collaborate({{ $employer->id }})"
                            class="font-mono text-[11px] text-ink underline underline-offset-4"
                        >
                            {{ __('Collaborate') }}
                        </button>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>
</div>
