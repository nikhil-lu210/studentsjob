<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_3386bc02c8efacc33eb11bd4d0950b74')):
function _3386bc02c8efacc33eb11bd4d0950b74($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
// Placement (leading or trailing) and the hang into the header's padding live in flux.css...
$classes = Flux::classes()
    ->add('flex items-center gap-2')
    ;
?>

<div <?php echo e($attributes->class($classes)); ?> data-flux-card-actions>
    <?php echo e($slot); ?>

</div>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\card\actions.blade.php ENDPATH**/ ?>