<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_90966a2386243dd2d597e6910f139e39')):
function _90966a2386243dd2d597e6910f139e39($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
$__env = $__blaze->env;
$__slots['slot'] ??= new \Illuminate\View\ComponentSlot('');
if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP);
$attributes = new \Livewire\Blaze\Runtime\BlazeAttributeBag($__attributes);
unset($__data, $__attributes);
ob_start();
?>


<ui-menu-checkbox-group <?php echo e($attributes); ?> data-flux-menu-checkbox-group>
    <?php echo e($slot); ?>

</ui-menu-checkbox-group>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\menu\checkbox\group.blade.php ENDPATH**/ ?>