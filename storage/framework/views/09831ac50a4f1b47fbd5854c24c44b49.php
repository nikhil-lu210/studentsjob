<?php # [BlazeVersion]:{v3} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title' => null,
    'maxWidth' => 'max-w-lg',
    'layer' => 'base',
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
    'title' => null,
    'maxWidth' => 'max-w-lg',
    'layer' => 'base',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div
    x-data="{ open: <?php if ((object) ($attributes->wire('model')) instanceof \Livewire\WireDirective) : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e($attributes->wire('model')->value()); ?>')<?php echo e($attributes->wire('model')->hasModifier('live') ? '.live' : ''); ?><?php else : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e($attributes->wire('model')); ?>')<?php endif; ?>.live }"
    x-show="open"
    x-cloak
    data-portal-modal="<?php echo e($layer); ?>"
    class="<?php echo \Illuminate\Support\Arr::toCssClasses([
        'fixed inset-0 flex items-center justify-center overflow-hidden p-4',
        'z-[80]' => $layer !== 'top',
    ]); ?>"
    style="<?php echo \Illuminate\Support\Arr::toCssStyles(['z-index: 90' => $layer === 'top']) ?>"
    @keydown.escape.window="
        if (!open) return;
        if ('<?php echo e($layer); ?>' !== 'top') {
            const top = document.querySelector('[data-portal-modal=top]');
            if (top && getComputedStyle(top).display !== 'none') return;
        }
        open = false;
    "
>
    <div class="absolute inset-0 bg-black/40 backdrop-blur-[1px]" @click="open = false"></div>
    <div
        x-show="open"
        x-transition
        class="relative flex min-h-0 w-full <?php echo e($maxWidth); ?> flex-col overflow-hidden rounded-2xl border border-hairline bg-paper shadow-modal"
        style="max-height: calc(100dvh - 2rem)"
    >
        <div class="flex shrink-0 items-center justify-between border-b border-hairline px-5 py-4">
            <h2 class="text-sm font-semibold text-ink"><?php echo e($title); ?></h2>
            <button type="button" class="shrink-0 rounded-lg border border-hairline p-2 text-muted hover:text-ink" @click="open = false" aria-label="Close modal">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <div class="min-h-0 flex-1 overflow-y-auto p-5">
            <?php echo e($slot); ?>

        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($footer)): ?>
            <div class="shrink-0 border-t border-hairline bg-subtle px-5 py-4">
                <?php echo e($footer); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/components/portal/modal.blade.php ENDPATH**/ ?>