<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_42e328baab6669d9898bc6dc6e0ab701')):
function _42e328baab6669d9898bc6dc6e0ab701($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
// Always in the leading column, spanning every row so it centers on the text, 12px from it. A flex row, so a
// checkbox and an avatar can sit side by side...
$classes = Flux::classes()
    ->add('col-start-1 row-span-full self-center me-3 flex items-center gap-3')
    // With actions stacked below, centering on everything would float it; it centers on the heading and subheading...
    ->add('flux-item-stacked:row-[2/4]')
    ;
?>

<div <?php echo e($attributes->class($classes)); ?> data-flux-item-media>
    <?php echo e($slot); ?>

</div>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\item\media.blade.php ENDPATH**/ ?>