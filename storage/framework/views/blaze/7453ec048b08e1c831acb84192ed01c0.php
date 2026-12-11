<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('__5d81ec169d009a89be0c3c2a08386bc6')):
function __5d81ec169d009a89be0c3c2a08386bc6($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
extract(Flux::forwardedAttributes($attributes, [
    'tooltipPosition',
    'tooltipKbd',
    'tooltip',
]));
?>

<?php $tooltipPosition = $tooltipPosition ??= $attributes->pluck('tooltip:position'); ?>
<?php $tooltipKbd = $tooltipKbd ??= $attributes->pluck('tooltip:kbd'); ?>
<?php $tooltip = $tooltip ??= $attributes->pluck('tooltip'); ?>

<?php
$__defaults = [
    'tooltipPosition' => 'top',
    'tooltipKbd' => null,
    'tooltip' => null,
];
$tooltipPosition ??= $attributes['tooltip-position'] ?? $attributes['tooltipPosition'] ?? $__defaults['tooltipPosition']; unset($attributes['tooltipPosition'], $attributes['tooltip-position']);
$tooltipKbd ??= $attributes['tooltip-kbd'] ?? $attributes['tooltipKbd'] ?? $__defaults['tooltipKbd']; unset($attributes['tooltipKbd'], $attributes['tooltip-kbd']);
$tooltip ??= $attributes['tooltip'] ?? $__defaults['tooltip']; unset($attributes['tooltip']);
unset($__defaults);
?>

<?php if ($tooltip): ?>
    <?php if (!function_exists('__c5b50bfad6b7380ab8c9adb36b6f94d6')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/tooltip/index.blade.php'); } ?>
<?php if (isset($__slotsc5b50bfad6b7380ab8c9adb36b6f94d6)) { $__slotsStackc5b50bfad6b7380ab8c9adb36b6f94d6[] = $__slotsc5b50bfad6b7380ab8c9adb36b6f94d6; } ?>
<?php if (isset($__datac5b50bfad6b7380ab8c9adb36b6f94d6)) { $__dataStackc5b50bfad6b7380ab8c9adb36b6f94d6[] = $__datac5b50bfad6b7380ab8c9adb36b6f94d6; } ?>
<?php $__datac5b50bfad6b7380ab8c9adb36b6f94d6 = ['class' => 'inline-flex','content' => $tooltip,'position' => $tooltipPosition,'kbd' => $tooltipKbd]; ?>
<?php $__slotsc5b50bfad6b7380ab8c9adb36b6f94d6 = []; ?>
<?php $__blaze->pushData($__datac5b50bfad6b7380ab8c9adb36b6f94d6); ?>
<?php ob_start(); ?>
        <?php echo e($slot); ?>

    <?php $__slotsc5b50bfad6b7380ab8c9adb36b6f94d6['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slotsc5b50bfad6b7380ab8c9adb36b6f94d6); ?>
<?php __c5b50bfad6b7380ab8c9adb36b6f94d6($__blaze, $__datac5b50bfad6b7380ab8c9adb36b6f94d6, ['class' => 'inline-flex', 'content' => \Livewire\Blaze\Runtime\BlazeRuntime::sanitizeFoldedAttribute($__datac5b50bfad6b7380ab8c9adb36b6f94d6['content']), 'position' => \Livewire\Blaze\Runtime\BlazeRuntime::sanitizeFoldedAttribute($__datac5b50bfad6b7380ab8c9adb36b6f94d6['position']), 'kbd' => \Livewire\Blaze\Runtime\BlazeRuntime::sanitizeFoldedAttribute($__datac5b50bfad6b7380ab8c9adb36b6f94d6['kbd'])], $__slotsc5b50bfad6b7380ab8c9adb36b6f94d6, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackc5b50bfad6b7380ab8c9adb36b6f94d6)) { $__slotsc5b50bfad6b7380ab8c9adb36b6f94d6 = array_pop($__slotsStackc5b50bfad6b7380ab8c9adb36b6f94d6); } ?>
<?php if (! empty($__dataStackc5b50bfad6b7380ab8c9adb36b6f94d6)) { $__datac5b50bfad6b7380ab8c9adb36b6f94d6 = array_pop($__dataStackc5b50bfad6b7380ab8c9adb36b6f94d6); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php echo e($slot); ?>

<?php endif; ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/with-tooltip.blade.php ENDPATH**/ ?>