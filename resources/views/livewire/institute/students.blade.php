<div class="mx-auto max-w-7xl space-y-5">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Students') }}</h1>
        <p class="mt-1.5 max-w-2xl text-sm text-muted">{{ __('Search students registered under your institution.') }}</p>
    </div>

    <x-ui.data-table
        :paginator="$profiles"
        :search-placeholder="__('Name, email, or student ID')"
        :empty-title="__('No students found')"
        :empty-description="__('Adjust your search, or check that students can register with your allowed email domains.')"
    >
        <x-slot:empty-action>
            <a
                href="{{ route('institute.settings.domains') }}"
                wire:navigate
                class="inline-flex rounded-lg border border-hairline px-3.5 py-2 font-mono text-[11px] hover:border-ink"
            >
                {{ __('Check allowed email domains →') }}
            </a>
        </x-slot:empty-action>

        <x-slot:head>
            <x-ui.data-table-th>{{ __('Name') }}</x-ui.data-table-th>
            <x-ui.data-table-th>{{ __('Email') }}</x-ui.data-table-th>
            <x-ui.data-table-th>{{ __('Student ID') }}</x-ui.data-table-th>
            <x-ui.data-table-th>{{ __('Documents') }}</x-ui.data-table-th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($profiles as $profile)
                <tr class="transition-colors hover:bg-subtle/80" wire:key="student-{{ $profile->id }}">
                    <x-ui.data-table-td>
                        <p class="font-medium">{{ $profile->user?->name }}</p>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td muted>{{ $profile->user?->email }}</x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <span class="font-mono text-xs">{{ $profile->student_id ?? '—' }}</span>
                    </x-ui.data-table-td>
                    <x-ui.data-table-td>
                        <x-ui.badge tone="subtle">{{ strtoupper($profile->documents_status?->value ?? '—') }}</x-ui.badge>
                    </x-ui.data-table-td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-ui.data-table>
</div>
