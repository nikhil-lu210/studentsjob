@props([
    'label',
    'hint',
    'path' => null,
    'downloadUrl' => null,
    'model',
])

<div class="border-b border-hairline px-5 py-4 last:border-b-0 sm:px-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0">
            <p class="text-sm font-medium text-ink">{{ $label }}</p>
            <p class="mt-0.5 text-xs text-muted">
                {{ $path ? __('On file · PDF, JPG, or PNG · up to 5 MB') : $hint }}
            </p>
        </div>
        <div class="flex shrink-0 items-center gap-2">
            @if ($path && $downloadUrl)
                <a
                    href="{{ $downloadUrl }}"
                    class="inline-flex rounded-lg border border-hairline bg-paper px-3 py-2 font-mono text-[11px] text-ink hover:border-ink"
                >{{ __('Download') }}</a>
            @endif
            <label class="inline-flex cursor-pointer rounded-lg bg-ink px-3 py-2 font-mono text-[11px] text-paper hover:opacity-90">
                <span wire:loading.remove wire:target="{{ $model }}">{{ $path ? __('Replace') : __('Upload') }}</span>
                <span wire:loading wire:target="{{ $model }}">{{ __('Uploading…') }}</span>
                <input type="file" wire:model="{{ $model }}" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" class="sr-only" />
            </label>
        </div>
    </div>
    <x-form.error :name="$model" />
</div>
