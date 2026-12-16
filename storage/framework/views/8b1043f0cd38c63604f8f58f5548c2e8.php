<?php # [BlazeVersion]:{v3} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'type' => 'button',
    'variant' => 'primary',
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
    'type' => 'button',
    'variant' => 'primary',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $variants = [
        'primary' => 'border-transparent bg-ink text-paper hover:opacity-90',
        'secondary' => 'border-hairline bg-paper text-ink hover:border-ink',
        'danger' => 'border-transparent bg-red-700 text-white hover:bg-red-800',
    ];

    $inline = match ($variant) {
        'danger' => 'background-color: #b91c1c; color: #ffffff;',
        'secondary' => null,
        default => 'background-color: #0a0a0a; color: #ffffff;',
    };
?>

<button
    type="<?php echo e($type); ?>"
    <?php echo e($attributes->class([
        'inline-flex items-center justify-center rounded-lg border px-4 py-2.5 font-mono text-xs font-medium transition-colors disabled:cursor-not-allowed disabled:opacity-50',
        $variants[$variant] ?? $variants['primary'],
    ])); ?>

    <?php if($inline): ?> style="<?php echo e($inline); ?>" <?php endif; ?>
>
    <?php echo e($slot); ?>

</button>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/components/form/button.blade.php ENDPATH**/ ?>