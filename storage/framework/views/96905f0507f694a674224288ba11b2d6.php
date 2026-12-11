<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_48171abec7c324797638d9154d8e306a')):
function _48171abec7c324797638d9154d8e306a($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
$__env = $__blaze->env;

if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP);
$attributes = new \Livewire\Blaze\Runtime\BlazeAttributeBag($__attributes);
unset($__data, $__attributes);
ob_start();
?>


<?php if (!function_exists('_a62a4d42a6c3b309eb4794ef7d99bc11')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/checkbox/index.blade.php'); } ?>
<?php $__componentData = ['all' => true,'attributes' => $attributes]; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _a62a4d42a6c3b309eb4794ef7d99bc11($__blaze, $__componentData, $__blaze->mergeAttributes(['all' => true, 'attributes' => $__componentData['attributes']]), [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\checkbox\all.blade.php ENDPATH**/ ?>