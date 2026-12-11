<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Reports & export') }}</h1>
        <p class="text-sm text-muted mt-2">{{ __('Download CSV snapshots for your records. Exports never include passport or document file data.') }}</p>
    </div>

    <div class="grid gap-3">
        <x-ui.card class="flex items-center justify-between gap-4">
            <div>
                <p class="font-medium">{{ __('Students') }}</p>
                <p class="text-xs text-muted">{{ __('Names, emails, student IDs, document status') }}</p>
            </div>
            <button type="button" wire:click="exportStudents" class="px-4 py-2 text-xs font-mono bg-ink text-paper rounded-xl">{{ __('Download CSV') }}</button>
        </x-ui.card>
        <x-ui.card class="flex items-center justify-between gap-4">
            <div>
                <p class="font-medium">{{ __('Applications') }}</p>
                <p class="text-xs text-muted">{{ __('Application status per student and role') }}</p>
            </div>
            <button type="button" wire:click="exportApplications" class="px-4 py-2 text-xs font-mono bg-ink text-paper rounded-xl">{{ __('Download CSV') }}</button>
        </x-ui.card>
        <x-ui.card class="flex items-center justify-between gap-4">
            <div>
                <p class="font-medium">{{ __('Placements') }}</p>
                <p class="text-xs text-muted">{{ __('Accepted placements with hours and start dates') }}</p>
            </div>
            <button type="button" wire:click="exportPlacements" class="px-4 py-2 text-xs font-mono bg-ink text-paper rounded-xl">{{ __('Download CSV') }}</button>
        </x-ui.card>
    </div>
</div>