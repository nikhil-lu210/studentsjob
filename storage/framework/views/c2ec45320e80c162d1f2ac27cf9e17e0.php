<?php # [BlazeVersion]:{v3} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'model',
    'value' => null,
    'placeholder' => null,
    'disabled' => false,
    'min' => null,
    'max' => null,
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
    'model',
    'value' => null,
    'placeholder' => null,
    'disabled' => false,
    'min' => null,
    'max' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $placeholder = $placeholder ?? __('Select date');
    $inputClasses = 'js-form-datepicker w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg bg-paper focus:border-ink focus:outline-none disabled:opacity-60 cursor-pointer';
?>

<div
    wire:ignore
    class="js-enhanced-picker relative"
    data-wire-model="<?php echo e($model); ?>"
    data-mode="date"
    <?php if($min): ?> data-min="<?php echo e($min); ?>" <?php endif; ?>
    <?php if($max): ?> data-max="<?php echo e($max); ?>" <?php endif; ?>
>
    <svg class="pointer-events-none absolute left-3 top-1/2 z-10 h-4 w-4 -translate-y-1/2 text-muted" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3.75 8.25h16.5M4.5 6.75h15A1.5 1.5 0 0 1 21 8.25v11.25A1.5 1.5 0 0 1 19.5 21h-15A1.5 1.5 0 0 1 3 19.5V8.25A1.5 1.5 0 0 1 4.5 6.75Z" />
    </svg>
    <input
        type="text"
        class="<?php echo e($inputClasses); ?> pl-10"
        value="<?php echo e($value); ?>"
        placeholder="<?php echo e($placeholder); ?>"
        <?php if($disabled): echo 'disabled'; endif; ?>
        readonly
        <?php echo e($attributes->except(['model', 'value', 'placeholder', 'disabled', 'min', 'max'])); ?>

    />
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/components/form/date.blade.php ENDPATH**/ ?>