<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_a9bb97af6086862e260f38fdf1190b74')):
function _a9bb97af6086862e260f38fdf1190b74($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
$__env = $__blaze->env;
$__slots['slot'] ??= new \Illuminate\View\ComponentSlot('');
if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP);
$attributes = new \Livewire\Blaze\Runtime\BlazeAttributeBag($__attributes);
unset($__data, $__attributes);
ob_start();
?>


<?php
// Spans every row of the item, so it centers on the text block however tall either side gets...
$classes = Flux::classes()
    ->add('col-start-3 row-span-full self-center justify-self-end flex items-center gap-2')
    // A margin rather than a column gap, so an item without actions gets its full width for text...
    ->add('ms-4')
    // Stacked, they drop to their own row under the text, lined up with the heading...
    ->add('flux-item-stacked:col-[2/-1] flux-item-stacked:row-[4] flux-item-stacked:justify-self-start flux-item-stacked:ms-0 flux-item-stacked:mt-3')
    // ...and wrap, so several buttons never run past the edge...
    ->add('flux-item-stacked:flex-wrap')
    ;
?>

<div <?php echo e($attributes->class($classes)); ?> data-flux-item-actions>
    <?php echo e($slot); ?>

</div>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\item\actions.blade.php ENDPATH**/ ?>