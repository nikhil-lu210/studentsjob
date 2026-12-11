<?php # [BlazeVersion]:{v3} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'href' => null,
    'subtitle' => 'Academic Career Network',
    'size' => 'md',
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
    'href' => null,
    'subtitle' => 'Academic Career Network',
    'size' => 'md',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $href = $href ?? route('home');
    $mark = $size === 'sm' ? 'w-8 h-8' : 'w-9 h-9';
    $title = $size === 'sm' ? 'text-sm' : 'text-base';
?>

<a href="<?php echo e($href); ?>" <?php echo e($attributes->class('flex items-center gap-3 group')); ?> wire:navigate>
    <div class="<?php echo e($mark); ?> rounded-lg bg-ink text-paper flex items-center justify-center shadow-soft transition-transform duration-200 group-hover:scale-105">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
            <rect x="3" y="3" width="18" height="18" rx="4" />
            <path d="M8 12.5L10.8 15.3L16.5 9" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </div>
    <div class="flex flex-col">
        <span class="font-semibold tracking-tight <?php echo e($title); ?> leading-none">studentsjob.work</span>
        <span class="font-mono text-[10px] text-muted tracking-widest uppercase mt-1"><?php echo e($subtitle); ?></span>
    </div>
</a>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/components/brand.blade.php ENDPATH**/ ?>