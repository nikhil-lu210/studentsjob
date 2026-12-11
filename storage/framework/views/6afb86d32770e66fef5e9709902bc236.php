<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_6cf7f1a1b2a53b2684d5fe048f4d74ae')):
function _6cf7f1a1b2a53b2684d5fe048f4d74ae($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
// Its own type rather than flux:text's: a step smaller, tucked 2px under the heading...
$classes = Flux::classes()
    ->add('col-start-2 row-start-3 min-w-0 break-words mt-0.5')
    ->add('[:where(&)]:text-[.8125rem] [:where(&)]:leading-[1.125rem] [:where(&)]:font-normal')
    ->add('[:where(&)]:text-zinc-500 [:where(&)]:dark:text-white/70')
    ;
?>

<p <?php echo e($attributes->class($classes)); ?> data-flux-item-subheading><?php echo e($slot); ?></p>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\item\subheading.blade.php ENDPATH**/ ?>