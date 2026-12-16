<?php # [BlazeVersion]:{v3} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'tone' => 'default',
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
        'ink' => 'bg-ink text-paper',
        'subtle' => 'bg-subtle text-muted border border-hairline',
        default => 'bg-paper text-ink border border-hairline',
    };
?>

<span <?php echo e($attributes->class("inline-flex items-center gap-1.5 font-mono text-[10px] px-2 py-0.5 rounded {$classes}")); ?>>
    <?php echo e($slot); ?>

</span>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/components/ui/badge.blade.php ENDPATH**/ ?>