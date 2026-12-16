<?php # [BlazeVersion]:{v3} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'tone' => 'default',
    'as' => 'button',
    'href' => null,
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
    'tone' => 'default',
    'as' => 'button',
    'href' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $classes = match ($tone) {
        'primary' => 'bg-ink text-paper border-ink hover:opacity-90',
        'danger' => 'border-transparent text-white hover:opacity-90',
        default => 'border-hairline text-ink hover:border-ink hover:bg-subtle',
    };

    $base = 'inline-flex items-center justify-center gap-1 rounded-md border px-2.5 py-1.5 font-mono text-[11px] leading-none transition-colors whitespace-nowrap';
    $dangerStyle = $tone === 'danger' ? 'background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;' : null;
?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($as === 'a' || $href): ?>
    <a href="<?php echo e($href); ?>" <?php if($dangerStyle): ?> style="<?php echo e($dangerStyle); ?>" <?php endif; ?> <?php echo e($attributes->class([$base, $classes])); ?>>
        <?php echo e($slot); ?>

    </a>
<?php else: ?>
    <button type="button" <?php if($dangerStyle): ?> style="<?php echo e($dangerStyle); ?>" <?php endif; ?> <?php echo e($attributes->class([$base, $classes])); ?>>
        <?php echo e($slot); ?>

    </button>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/components/ui/data-table-action.blade.php ENDPATH**/ ?>