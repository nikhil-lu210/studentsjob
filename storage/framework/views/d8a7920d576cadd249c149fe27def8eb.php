<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_88f8299560ff3c710693e83a831f11bf')):
function _88f8299560ff3c710693e83a831f11bf($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
$__env = $__blaze->env;

if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP);
$attributes = new \Livewire\Blaze\Runtime\BlazeAttributeBag($__attributes);
unset($__data, $__attributes);
ob_start();
?>


<?php
$__defaults = [
    'name' => null,
    'align' => 'right',
    'checked' => null
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
$align ??= $attributes['align'] ?? $__defaults['align']; unset($attributes['align']);
$checked ??= $attributes['checked'] ?? $__defaults['checked']; unset($attributes['checked']);
unset($__defaults);
?>

<?php
// We only want to show the name attribute it has been set manually
// but not if it has been set from the `wire:model` attribute...
$showName = isset($name);
if (! isset($name)) {
    $name = $attributes->whereStartsWith('wire:model')->first();
}

$classes = Flux::classes()
    ->add('group h-5 w-8 min-w-8 relative inline-flex items-center outline-offset-2')
    ->add('rounded-full')
    ->add('transition')
    ->add('bg-zinc-800/15 [&[disabled]]:opacity-50 dark:bg-transparent dark:border dark:border-white/20 dark:[&[disabled]]:border-white/10')
    ->add('data-loading:opacity-50 data-loading:pointer-events-none dark:data-loading:border-white/10')
    ->add('[print-color-adjust:exact]')
    ->add([
        'data-checked:bg-(--color-accent)',
        'data-checked:border-0',
    ])
    ;

$indicatorClasses = Flux::classes()
    ->add('size-3.5')
    ->add('rounded-full')
    ->add('transition translate-x-[0.1875rem] dark:translate-x-[0.125rem] rtl:-translate-x-[0.1875rem] dark:rtl:-translate-x-[0.125rem]')
    ->add('bg-white')
    ->add([
        'group-data-checked:translate-x-[0.9375rem] rtl:group-data-checked:-translate-x-[0.9375rem]',
        // We have to add the dark variant of the `translate-x-[0.9375rem]` to ensure that if `.dark` is added to an element mid way
        // down the DOM instead of on the root HTML element, that the above `dark:translate-x-[0.125rem]` doesn't over ride it...
        'dark:group-data-checked:translate-x-[0.9375rem] dark:rtl:group-data-checked:-translate-x-[0.9375rem]',
        'group-data-checked:bg-(--color-accent-foreground)',
    ]);
?>

<?php if ($align === 'left' || $align === 'start'): ?>
    <?php if (!function_exists('_725e2b3d62f1842c46f265efb76b0593')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/with-inline-field.blade.php'); } ?>
<?php if (isset($__slots725e2b3d62f1842c46f265efb76b0593)) { $__slotsStack725e2b3d62f1842c46f265efb76b0593[] = $__slots725e2b3d62f1842c46f265efb76b0593; } ?>
<?php if (isset($__data725e2b3d62f1842c46f265efb76b0593)) { $__dataStack725e2b3d62f1842c46f265efb76b0593[] = $__data725e2b3d62f1842c46f265efb76b0593; } ?>
<?php $__data725e2b3d62f1842c46f265efb76b0593 = ['attributes' => $attributes]; ?>
<?php $__slots725e2b3d62f1842c46f265efb76b0593 = []; ?>
<?php $__blaze->pushData($__data725e2b3d62f1842c46f265efb76b0593); ?>
<?php ob_start(); ?>
        <ui-switch <?php echo e($attributes->class($classes)); ?> <?php if($showName): ?> name="<?php echo e($name); ?>" <?php endif; ?> <?php if($checked): ?> checked data-checked <?php endif; ?> data-flux-control data-flux-switch>
            <span class="<?php echo e(\Illuminate\Support\Arr::toCssClasses($indicatorClasses)); ?>"></span>
        </ui-switch>
    <?php $__slots725e2b3d62f1842c46f265efb76b0593['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots725e2b3d62f1842c46f265efb76b0593); ?>
<?php _725e2b3d62f1842c46f265efb76b0593($__blaze, $__data725e2b3d62f1842c46f265efb76b0593, $__blaze->mergeAttributes(['attributes' => $__data725e2b3d62f1842c46f265efb76b0593['attributes']]), $__slots725e2b3d62f1842c46f265efb76b0593, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack725e2b3d62f1842c46f265efb76b0593)) { $__slots725e2b3d62f1842c46f265efb76b0593 = array_pop($__slotsStack725e2b3d62f1842c46f265efb76b0593); } ?>
<?php if (! empty($__dataStack725e2b3d62f1842c46f265efb76b0593)) { $__data725e2b3d62f1842c46f265efb76b0593 = array_pop($__dataStack725e2b3d62f1842c46f265efb76b0593); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php if (!function_exists('_c54ff4544201f4d051ee4faa414139ff')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/with-reversed-inline-field.blade.php'); } ?>
<?php if (isset($__slotsc54ff4544201f4d051ee4faa414139ff)) { $__slotsStackc54ff4544201f4d051ee4faa414139ff[] = $__slotsc54ff4544201f4d051ee4faa414139ff; } ?>
<?php if (isset($__datac54ff4544201f4d051ee4faa414139ff)) { $__dataStackc54ff4544201f4d051ee4faa414139ff[] = $__datac54ff4544201f4d051ee4faa414139ff; } ?>
<?php $__datac54ff4544201f4d051ee4faa414139ff = ['attributes' => $attributes]; ?>
<?php $__slotsc54ff4544201f4d051ee4faa414139ff = []; ?>
<?php $__blaze->pushData($__datac54ff4544201f4d051ee4faa414139ff); ?>
<?php ob_start(); ?>
        <ui-switch <?php echo e($attributes->class($classes)); ?> <?php if($showName): ?> name="<?php echo e($name); ?>" <?php endif; ?> <?php if($checked): ?> checked data-checked <?php endif; ?> data-flux-control data-flux-switch>
            <span class="<?php echo e(\Illuminate\Support\Arr::toCssClasses($indicatorClasses)); ?>"></span>
        </ui-switch>
    <?php $__slotsc54ff4544201f4d051ee4faa414139ff['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsc54ff4544201f4d051ee4faa414139ff); ?>
<?php _c54ff4544201f4d051ee4faa414139ff($__blaze, $__datac54ff4544201f4d051ee4faa414139ff, $__blaze->mergeAttributes(['attributes' => $__datac54ff4544201f4d051ee4faa414139ff['attributes']]), $__slotsc54ff4544201f4d051ee4faa414139ff, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackc54ff4544201f4d051ee4faa414139ff)) { $__slotsc54ff4544201f4d051ee4faa414139ff = array_pop($__slotsStackc54ff4544201f4d051ee4faa414139ff); } ?>
<?php if (! empty($__dataStackc54ff4544201f4d051ee4faa414139ff)) { $__datac54ff4544201f4d051ee4faa414139ff = array_pop($__dataStackc54ff4544201f4d051ee4faa414139ff); } ?>
<?php $__blaze->popData(); ?>
<?php endif; ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\switch.blade.php ENDPATH**/ ?>