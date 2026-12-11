<?php # [BlazeVersion]:{v3} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'message' => null,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'message' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div
    x-data="{ show: <?php echo \Illuminate\Support\Js::from(filled($message))->toHtml() ?>, message: <?php echo \Illuminate\Support\Js::from($message ?? '')->toHtml() ?> }"
    x-show="show"
    x-cloak
    x-init="
        $watch('show', value => {
            if (value) {
                clearTimeout(window.__portalToastTimer);
                window.__portalToastTimer = setTimeout(() => show = false, 4500);
            }
        });
        window.addEventListener('portal-toast', event => {
            message = event.detail?.message ?? event.detail?.[0]?.message ?? 'Action completed.';
            show = true;
        });
        Livewire.on('portal-toast', (payload) => {
            message = payload?.message ?? 'Action completed.';
            show = true;
        });
    "
    class="mb-4"
>
    <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-ink text-paper shadow-soft">
        <span class="text-sm" x-text="message"></span>
        <button type="button" class="font-mono text-[10px] uppercase tracking-wider opacity-80 hover:opacity-100" @click="show = false">
            Dismiss
        </button>
    </div>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/components/portal/toast.blade.php ENDPATH**/ ?>