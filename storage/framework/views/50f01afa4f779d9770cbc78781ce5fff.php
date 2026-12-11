<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_1fdadbcef1ae8b766bbe38ada2734d4e')):
function _1fdadbcef1ae8b766bbe38ada2734d4e($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
    'name' => $attributes->whereStartsWith('wire:model')->first(),
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
unset($__defaults);
?>

<?php if (!function_exists('_725e2b3d62f1842c46f265efb76b0593')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/with-inline-field.blade.php'); } ?>
<?php if (isset($__slots725e2b3d62f1842c46f265efb76b0593)) { $__slotsStack725e2b3d62f1842c46f265efb76b0593[] = $__slots725e2b3d62f1842c46f265efb76b0593; } ?>
<?php if (isset($__data725e2b3d62f1842c46f265efb76b0593)) { $__dataStack725e2b3d62f1842c46f265efb76b0593[] = $__data725e2b3d62f1842c46f265efb76b0593; } ?>
<?php $__data725e2b3d62f1842c46f265efb76b0593 = ['variant' => 'inline','attributes' => $attributes]; ?>
<?php $__slots725e2b3d62f1842c46f265efb76b0593 = []; ?>
<?php $__blaze->pushData($__data725e2b3d62f1842c46f265efb76b0593); ?>
<?php ob_start(); ?>
    
    
    
    <ui-radio <?php echo e($attributes->class('flex size-[1.125rem] rounded-full mt-px outline-offset-2')); ?> data-flux-control data-flux-radio tabindex="-1">
        <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::radio.indicator", []); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_a500219e7567ad9a9ed1f046d43d749a')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/radio/indicator.blade.php'); } ?>
<?php $__componentData = []; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _a500219e7567ad9a9ed1f046d43d749a($__blaze, $__componentData, [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
    </ui-radio>
<?php $__slots725e2b3d62f1842c46f265efb76b0593['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots725e2b3d62f1842c46f265efb76b0593); ?>
<?php _725e2b3d62f1842c46f265efb76b0593($__blaze, $__data725e2b3d62f1842c46f265efb76b0593, $__blaze->mergeAttributes(['variant' => 'inline', 'attributes' => $__data725e2b3d62f1842c46f265efb76b0593['attributes']]), $__slots725e2b3d62f1842c46f265efb76b0593, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack725e2b3d62f1842c46f265efb76b0593)) { $__slots725e2b3d62f1842c46f265efb76b0593 = array_pop($__slotsStack725e2b3d62f1842c46f265efb76b0593); } ?>
<?php if (! empty($__dataStack725e2b3d62f1842c46f265efb76b0593)) { $__data725e2b3d62f1842c46f265efb76b0593 = array_pop($__dataStack725e2b3d62f1842c46f265efb76b0593); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\radio\variants\default.blade.php ENDPATH**/ ?>