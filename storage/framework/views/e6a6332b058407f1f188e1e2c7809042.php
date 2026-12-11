<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_98569f457e84fc08c8a80d5ea736ba0d')):
function _98569f457e84fc08c8a80d5ea736ba0d($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
    'iconVariant' => 'mini',
    'size' => null,
];
$iconVariant ??= $attributes['icon-variant'] ?? $attributes['iconVariant'] ?? $__defaults['iconVariant']; unset($attributes['iconVariant'], $attributes['icon-variant']);
$size ??= $attributes['size'] ?? $__defaults['size']; unset($attributes['size']);
unset($__defaults);
?>

<?php
$attributes = $attributes->merge([
    'variant' => 'subtle',
    'class' => '-me-1',
    'square' => true,
    'size' => null,
]);
?>

<?php if (!function_exists('_f704d16ecb26a0bf5e162f4742bca080')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/button/index.blade.php'); } ?>
<?php if (isset($__slotsf704d16ecb26a0bf5e162f4742bca080)) { $__slotsStackf704d16ecb26a0bf5e162f4742bca080[] = $__slotsf704d16ecb26a0bf5e162f4742bca080; } ?>
<?php if (isset($__dataf704d16ecb26a0bf5e162f4742bca080)) { $__dataStackf704d16ecb26a0bf5e162f4742bca080[] = $__dataf704d16ecb26a0bf5e162f4742bca080; } ?>
<?php $__dataf704d16ecb26a0bf5e162f4742bca080 = ['attributes' => $attributes,'size' => $size === 'sm' || $size === 'xs' ? 'xs' : 'sm','xData' => 'fluxInputCopyable','xOn:click' => 'copy()','xBind:dataCopyableCopied' => 'copied','ariaLabel' => e(__('Copy to clipboard'))]; ?>
<?php $__slotsf704d16ecb26a0bf5e162f4742bca080 = []; ?>
<?php $__blaze->pushData($__dataf704d16ecb26a0bf5e162f4742bca080); ?>
<?php ob_start(); ?>
    <?php if (!function_exists('_936122db02930c7fa1eccbecdb2359b3')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/icon/clipboard-document-check.blade.php'); } ?>
<?php $__componentData = ['variant' => $iconVariant,'class' => 'hidden [[data-copyable-copied]>&]:block']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _936122db02930c7fa1eccbecdb2359b3($__blaze, $__componentData, ['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__componentData['variant']), 'class' => 'hidden [[data-copyable-copied]>&]:block'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
    <?php if (!function_exists('_761bdbf7cf915ecd783a2222fb78ba44')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/icon/clipboard-document.blade.php'); } ?>
<?php $__componentData = ['variant' => $iconVariant,'class' => 'block [[data-copyable-copied]>&]:hidden']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _761bdbf7cf915ecd783a2222fb78ba44($__blaze, $__componentData, ['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__componentData['variant']), 'class' => 'block [[data-copyable-copied]>&]:hidden'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php $__slotsf704d16ecb26a0bf5e162f4742bca080['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsf704d16ecb26a0bf5e162f4742bca080); ?>
<?php _f704d16ecb26a0bf5e162f4742bca080($__blaze, $__dataf704d16ecb26a0bf5e162f4742bca080, $__blaze->mergeAttributes(['attributes' => $__dataf704d16ecb26a0bf5e162f4742bca080['attributes'], 'size' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__dataf704d16ecb26a0bf5e162f4742bca080['size']), 'x-data' => 'fluxInputCopyable', 'x-on:click' => 'copy()', 'x-bind:data-copyable-copied' => 'copied', 'aria-label' => $__dataf704d16ecb26a0bf5e162f4742bca080['ariaLabel']]), $__slotsf704d16ecb26a0bf5e162f4742bca080, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackf704d16ecb26a0bf5e162f4742bca080)) { $__slotsf704d16ecb26a0bf5e162f4742bca080 = array_pop($__slotsStackf704d16ecb26a0bf5e162f4742bca080); } ?>
<?php if (! empty($__dataStackf704d16ecb26a0bf5e162f4742bca080)) { $__dataf704d16ecb26a0bf5e162f4742bca080 = array_pop($__dataStackf704d16ecb26a0bf5e162f4742bca080); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\input\copyable.blade.php ENDPATH**/ ?>