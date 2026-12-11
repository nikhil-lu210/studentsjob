<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_2ca0521680416b2a7a7560b8f5d95634')):
function _2ca0521680416b2a7a7560b8f5d95634($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
$__awareDefaults = [ 'variant' ];
$variant = $__blaze->getConsumableData('variant');
unset($__awareDefaults);
?>

<?php
$__defaults = [
    'variant' => 'default',
];
$variant ??= $attributes['variant'] ?? $__defaults['variant']; unset($attributes['variant']);
unset($__defaults);
?>

<?php
$variant = $variant !== 'default' && Flux::componentExists('select.variants.' . $variant)
    ? 'custom'
    : 'default';
?>

<?php $__resolved = $__blaze->resolve('flux::' . 'select.group.variants.' . $variant); ?>
<?php $__delegatedData = $__delegateData ?? $__env->getCurrentComponentData(); ?>
<?php $__blaze->pushData($__delegatedData); ?>
<?php if ($__resolved !== false): ?>
<?php if (isset($__slots4b024d7b2622981c15261a45fcc5b140)) { $__slotsStack4b024d7b2622981c15261a45fcc5b140[] = $__slots4b024d7b2622981c15261a45fcc5b140; } ?>
<?php $__slots4b024d7b2622981c15261a45fcc5b140 = []; ?>
<?php ob_start(); ?><?php echo e($slot); ?><?php $__slots4b024d7b2622981c15261a45fcc5b140['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__slots4b024d7b2622981c15261a45fcc5b140 = array_merge($__blaze->mergedComponentSlots(), $__slots4b024d7b2622981c15261a45fcc5b140); ?>
<?php ('_' . $__resolved)($__blaze, $__delegatedData, $attributes->getAttributes(), $__slots4b024d7b2622981c15261a45fcc5b140, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4b024d7b2622981c15261a45fcc5b140)) { $__slots4b024d7b2622981c15261a45fcc5b140 = array_pop($__slotsStack4b024d7b2622981c15261a45fcc5b140); } ?>
<?php else: ?>
<?php if (! Flux::componentExists(('select.group.variants.' . $variant))) throw new \Exception('Flux component [' . ('select.group.variants.' . $variant) . '] does not exist.'); ?>
<?php if (isset($component)) { $__componentOriginala2e90388bbd2d44e42dcd714ffc17f72 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala2e90388bbd2d44e42dcd714ffc17f72 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => (app()->version() >= 12 ? hash('xxh128', 'flux') : md5('flux')) . '::' . ('select.group.variants.' . $variant), 'data' => array_merge($__delegatedData, $__blaze->mergedComponentSlots())] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::' . ('select.group.variants.' . $variant)); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes($attributes->getAttributes()); ?>
<?php echo e($slot); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala2e90388bbd2d44e42dcd714ffc17f72)): ?>
<?php $attributes = $__attributesOriginala2e90388bbd2d44e42dcd714ffc17f72; ?>
<?php unset($__attributesOriginala2e90388bbd2d44e42dcd714ffc17f72); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala2e90388bbd2d44e42dcd714ffc17f72)): ?>
<?php $component = $__componentOriginala2e90388bbd2d44e42dcd714ffc17f72; ?>
<?php unset($__componentOriginala2e90388bbd2d44e42dcd714ffc17f72); ?>
<?php endif; ?>
<?php endif; ?>
<?php $__blaze->popData(); ?>
<?php unset($__resolved, $__delegatedData) ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\select\group\index.blade.php ENDPATH**/ ?>