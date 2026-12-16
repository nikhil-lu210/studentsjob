<div class="w-full">
    <h2 class="sr-only">{{ __('Appearance settings') }}</h2>

    <x-settings.layout
        active="appearance"
        :heading="__('Appearance')"
        :subheading="__('Choose how StudentsJob looks for you.')"
    >
        <div
            class="space-y-4"
            x-data="{ appearance: $flux.appearance }"
            x-effect="$flux.appearance = appearance"
        >
            <p class="text-sm text-muted">
                {{ __('Light is recommended for Career Office and campus portals. Your choice applies immediately — no save needed.') }}
            </p>

            <div class="grid gap-2" role="radiogroup" aria-label="{{ __('Appearance') }}">
                @foreach ([
                    'light' => ['label' => __('Light'), 'hint' => __('Clean paper surfaces')],
                    'dark' => ['label' => __('Dark'), 'hint' => __('Dimmed workspace')],
                    'system' => ['label' => __('System'), 'hint' => __('Match your device')],
                ] as $value => $meta)
                    <label
                        class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border px-4 py-3 transition-colors"
                        :class="appearance === '{{ $value }}' ? 'border-ink bg-subtle' : 'border-hairline bg-paper hover:border-ink'"
                    >
                        <span>
                            <span class="block text-sm font-medium text-ink">{{ $meta['label'] }}</span>
                            <span class="mt-0.5 block text-xs text-muted">{{ $meta['hint'] }}</span>
                        </span>
                        <input
                            type="radio"
                            name="appearance"
                            value="{{ $value }}"
                            x-model="appearance"
                            class="rounded-full border-hairline text-ink focus:ring-ink"
                        />
                    </label>
                @endforeach
            </div>

            <p class="rounded-lg border border-hairline bg-subtle px-3.5 py-2.5 text-xs text-muted">
                {{ __('To update your name, email, or password, open the Profile or Security tabs.') }}
            </p>
        </div>
    </x-settings.layout>
</div>
