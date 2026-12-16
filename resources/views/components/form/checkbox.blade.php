<label class="inline-flex items-center gap-2 text-sm text-ink cursor-pointer">
    <input
        type="checkbox"
        {{ $attributes->class('rounded border-hairline text-ink focus:ring-ink/20 disabled:opacity-60') }}
    />
    <span>{{ $slot }}</span>
</label>