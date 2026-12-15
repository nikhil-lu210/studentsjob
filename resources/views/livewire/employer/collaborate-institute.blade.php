<div class="mx-auto w-full max-w-7xl space-y-5">
    <div>
        <a href="{{ route('employer.institutes') }}" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">← {{ __('All institutes') }}</a>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ __('Collaborate with an institution') }}</h1>
        <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ __('Send a request to a career office. They accept or decline it. When they accept, their students are told you are a partner, and you can work with that campus.') }}</p>
    </div>

    <x-ui.data-table
        class="w-full"
        :paginator="$institutions"
        :search-placeholder="__('Search name, domain, or email')"
        :empty-title="__('No institutions to request')"
        :empty-description="__('Every active institution already has a request waiting, or you are already their partner.')"
    >
        <x-slot:head>
            <x-ui.data-table-th width="34%">{{ __('Institute') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="24%">{{ __('Domain') }}</x-ui.data-table-th>
            <x-ui.data-table-th width="24%">{{ __('Career office') }}</x-ui.data-table-th>
            <x-ui.data-table-th align="right" width="18%"></x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($institutions as $institution)
                <tr class="transition-colors hover:bg-subtle" wire:key="collaborate-{{ $institution->id }}">
                    <x-ui.data-table-td>
                        <p class="font-medium text-ink">{{ $institution->name }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="truncate">{{ $institution->domain ?: '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>
                        <span class="truncate">{{ $institution->support_email ?: '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td align="right">
                        <button type="button" wire:click="request({{ $institution->id }})" class="font-mono text-[11px] text-ink underline underline-offset-4">
                            {{ __('Send request') }}
                        </button>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>
</div>
