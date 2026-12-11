<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_40a92348d0c0d972bdbcb28ada1d36d1')):
function _40a92348d0c0d972bdbcb28ada1d36d1($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
$__defaults = [
    'label',
];
$label ??= $attributes['label']; unset($attributes['label']);
unset($__defaults);
?>

<optgroup <?php echo e($attributes); ?> label="<?php echo e($label); ?>"><?php echo e($slot); ?></optgroup>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\select\group\variants\default.blade.php ENDPATH**/ ?>