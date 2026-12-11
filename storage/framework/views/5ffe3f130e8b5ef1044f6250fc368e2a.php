<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_0ae22f37b8af38a2a30a1fa89ab59bf1')):
function _0ae22f37b8af38a2a30a1fa89ab59bf1($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
    'class' => '-me-1 [[data-flux-input]:has(input:placeholder-shown)_&]:hidden [[data-flux-input]:has(input[disabled])_&]:hidden',
    'square' => true,
    'size' => null,
]);
?>

<?php if (!function_exists('_f704d16ecb26a0bf5e162f4742bca080')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/button/index.blade.php'); } ?>
<?php if (isset($__slotsf704d16ecb26a0bf5e162f4742bca080)) { $__slotsStackf704d16ecb26a0bf5e162f4742bca080[] = $__slotsf704d16ecb26a0bf5e162f4742bca080; } ?>
<?php if (isset($__dataf704d16ecb26a0bf5e162f4742bca080)) { $__dataStackf704d16ecb26a0bf5e162f4742bca080[] = $__dataf704d16ecb26a0bf5e162f4742bca080; } ?>
<?php $__dataf704d16ecb26a0bf5e162f4742bca080 = ['attributes' => $attributes,'size' => $size === 'sm' || $size === 'xs' ? 'xs' : 'sm','xData' => 'fluxInputClearable','xOn:click' => 'clear()','tabindex' => '-1','ariaLabel' => e(__('Clear input')),'dataFluxClearButton' => true]; ?>
<?php $__slotsf704d16ecb26a0bf5e162f4742bca080 = []; ?>
<?php $__blaze->pushData($__dataf704d16ecb26a0bf5e162f4742bca080); ?>
<?php ob_start(); ?>
    <?php if (!function_exists('_e523abf6926eb08f2c726b614d6da33e')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/icon/x-mark.blade.php'); } ?>
<?php $__componentData = ['variant' => $iconVariant]; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _e523abf6926eb08f2c726b614d6da33e($__blaze, $__componentData, ['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__componentData['variant'])], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php $__slotsf704d16ecb26a0bf5e162f4742bca080['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsf704d16ecb26a0bf5e162f4742bca080); ?>
<?php _f704d16ecb26a0bf5e162f4742bca080($__blaze, $__dataf704d16ecb26a0bf5e162f4742bca080, $__blaze->mergeAttributes(['attributes' => $__dataf704d16ecb26a0bf5e162f4742bca080['attributes'], 'size' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__dataf704d16ecb26a0bf5e162f4742bca080['size']), 'x-data' => 'fluxInputClearable', 'x-on:click' => 'clear()', 'tabindex' => '-1', 'aria-label' => $__dataf704d16ecb26a0bf5e162f4742bca080['ariaLabel'], 'data-flux-clear-button' => true]), $__slotsf704d16ecb26a0bf5e162f4742bca080, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackf704d16ecb26a0bf5e162f4742bca080)) { $__slotsf704d16ecb26a0bf5e162f4742bca080 = array_pop($__slotsStackf704d16ecb26a0bf5e162f4742bca080); } ?>
<?php if (! empty($__dataStackf704d16ecb26a0bf5e162f4742bca080)) { $__dataf704d16ecb26a0bf5e162f4742bca080 = array_pop($__dataStackf704d16ecb26a0bf5e162f4742bca080); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\input\clearable.blade.php ENDPATH**/ ?>