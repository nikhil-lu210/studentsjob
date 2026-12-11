<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_eee99070cebcb3fb070e1c1a6bbd6cb6')):
function _eee99070cebcb3fb070e1c1a6bbd6cb6($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
$__env = $__blaze->env;
$__slots['slot'] ??= new \Illuminate\View\ComponentSlot('');
if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP);
$attributes = new \Livewire\Blaze\Runtime\BlazeAttributeBag($__attributes);
$__delegateData = $__data;
unset($__data, $__attributes);
ob_start();
?>


<?php
$__defaults = [
    'variant' => 'default',
];
$variant ??= $attributes['variant'] ?? $__defaults['variant']; unset($attributes['variant']);
unset($__defaults);
?>

<?php $__resolved = $__blaze->resolve('flux::' . 'checkbox.group.variants.' . $variant); ?>
<?php $__delegatedData = $__delegateData ?? $__env->getCurrentComponentData(); ?>
<?php $__blaze->pushData($__delegatedData); ?>
<?php if ($__resolved !== false): ?>
<?php if (isset($__slots5c2ff34ffcea2f1302fb822359b64cde)) { $__slotsStack5c2ff34ffcea2f1302fb822359b64cde[] = $__slots5c2ff34ffcea2f1302fb822359b64cde; } ?>
<?php $__slots5c2ff34ffcea2f1302fb822359b64cde = []; ?>
<?php ob_start(); ?><?php echo e($slot); ?><?php $__slots5c2ff34ffcea2f1302fb822359b64cde['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__slots5c2ff34ffcea2f1302fb822359b64cde = array_merge($__blaze->mergedComponentSlots(), $__slots5c2ff34ffcea2f1302fb822359b64cde); ?>
<?php ('_' . $__resolved)($__blaze, $__delegatedData, $attributes->getAttributes(), $__slots5c2ff34ffcea2f1302fb822359b64cde, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5c2ff34ffcea2f1302fb822359b64cde)) { $__slots5c2ff34ffcea2f1302fb822359b64cde = array_pop($__slotsStack5c2ff34ffcea2f1302fb822359b64cde); } ?>
<?php else: ?>
<?php if (! Flux::componentExists(('checkbox.group.variants.' . $variant))) throw new \Exception('Flux component [' . ('checkbox.group.variants.' . $variant) . '] does not exist.'); ?>
<?php if (isset($component)) { $__componentOriginal534313a63f2a6deb972135744b160132 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal534313a63f2a6deb972135744b160132 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => (app()->version() >= 12 ? hash('xxh128', 'flux') : md5('flux')) . '::' . ('checkbox.group.variants.' . $variant), 'data' => array_merge($__delegatedData, $__blaze->mergedComponentSlots())] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::' . ('checkbox.group.variants.' . $variant)); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes($attributes->getAttributes()); ?>
<?php echo e($slot); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal534313a63f2a6deb972135744b160132)): ?>
<?php $attributes = $__attributesOriginal534313a63f2a6deb972135744b160132; ?>
<?php unset($__attributesOriginal534313a63f2a6deb972135744b160132); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal534313a63f2a6deb972135744b160132)): ?>
<?php $component = $__componentOriginal534313a63f2a6deb972135744b160132; ?>
<?php unset($__componentOriginal534313a63f2a6deb972135744b160132); ?>
<?php endif; ?>
<?php endif; ?>
<?php $__blaze->popData(); ?>
<?php unset($__resolved, $__delegatedData) ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\checkbox\group\index.blade.php ENDPATH**/ ?>