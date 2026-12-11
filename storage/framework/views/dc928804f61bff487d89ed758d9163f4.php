<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_944704db2d51722777302dd360cd18b5')):
function _944704db2d51722777302dd360cd18b5($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
// The same surface as a default card, with a faint rule between each item...
$classes = Flux::classes()
    ->add('[:where(&)]:rounded-xl border bg-clip-padding dark:bg-clip-border')
    ->add('[:where(&)]:border-zinc-900/10 dark:[:where(&)]:border-white/10')
    ->add('[:where(&)]:bg-white dark:[:where(&)]:bg-white/10')
    ->add('[:where(&)]:shadow-xs dark:[:where(&)]:shadow-none')
    ->add('divide-y [:where(&)]:divide-zinc-900/5 dark:[:where(&)]:divide-white/10')
    ;
?>

<div <?php echo e($attributes->class($classes)); ?> data-flux-item-group>
    <?php echo e($slot); ?>

</div>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\item\group.blade.php ENDPATH**/ ?>