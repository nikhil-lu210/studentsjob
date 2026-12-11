<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_2c50a36f9b598592ea4e971071b9dc13')):
function _2c50a36f9b598592ea4e971071b9dc13($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
$classes = Flux::classes('[grid-area:footer]')
    ->add($attributes->has('container') ? '' : 'p-6 lg:p-8')
    ;
?>

<div <?php echo e($attributes->class($classes)); ?> data-flux-footer>
    <?php if (!function_exists('_6fa025517553c58a49650059cbed0d60')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/with-container.blade.php'); } ?>
<?php if (isset($__slots6fa025517553c58a49650059cbed0d60)) { $__slotsStack6fa025517553c58a49650059cbed0d60[] = $__slots6fa025517553c58a49650059cbed0d60; } ?>
<?php if (isset($__data6fa025517553c58a49650059cbed0d60)) { $__dataStack6fa025517553c58a49650059cbed0d60[] = $__data6fa025517553c58a49650059cbed0d60; } ?>
<?php $__data6fa025517553c58a49650059cbed0d60 = ['attributes' => $attributes->except('class')->class('p-6 lg:p-8')]; ?>
<?php $__slots6fa025517553c58a49650059cbed0d60 = []; ?>
<?php $__blaze->pushData($__data6fa025517553c58a49650059cbed0d60); ?>
<?php ob_start(); ?>
        <?php echo e($slot); ?>

    <?php $__slots6fa025517553c58a49650059cbed0d60['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots6fa025517553c58a49650059cbed0d60); ?>
<?php _6fa025517553c58a49650059cbed0d60($__blaze, $__data6fa025517553c58a49650059cbed0d60, $__blaze->mergeAttributes(['attributes' => $__data6fa025517553c58a49650059cbed0d60['attributes']]), $__slots6fa025517553c58a49650059cbed0d60, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack6fa025517553c58a49650059cbed0d60)) { $__slots6fa025517553c58a49650059cbed0d60 = array_pop($__slotsStack6fa025517553c58a49650059cbed0d60); } ?>
<?php if (! empty($__dataStack6fa025517553c58a49650059cbed0d60)) { $__data6fa025517553c58a49650059cbed0d60 = array_pop($__dataStack6fa025517553c58a49650059cbed0d60); } ?>
<?php $__blaze->popData(); ?>
</div>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\footer.blade.php ENDPATH**/ ?>