<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('__e37aa7a100eef279018ca6624eda21e9')):
function __e37aa7a100eef279018ca6624eda21e9($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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

<?php $__resolved = $__blaze->resolve('flux::' . 'radio.group.variants.' . $variant); ?>
<?php $__delegatedData = $__delegateData ?? $__env->getCurrentComponentData(); ?>
<?php $__blaze->pushData($__delegatedData); ?>
<?php if ($__resolved !== false): ?>
<?php if (isset($__slots9c3d2c6501c0050261194678f0b3a3bd)) { $__slotsStack9c3d2c6501c0050261194678f0b3a3bd[] = $__slots9c3d2c6501c0050261194678f0b3a3bd; } ?>
<?php $__slots9c3d2c6501c0050261194678f0b3a3bd = []; ?>
<?php ob_start(); ?><?php echo e($slot); ?><?php $__slots9c3d2c6501c0050261194678f0b3a3bd['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__slots9c3d2c6501c0050261194678f0b3a3bd = array_merge($__blaze->mergedComponentSlots(), $__slots9c3d2c6501c0050261194678f0b3a3bd); ?>
<?php ('__' . $__resolved)($__blaze, $__delegatedData, $attributes->getAttributes(), $__slots9c3d2c6501c0050261194678f0b3a3bd, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack9c3d2c6501c0050261194678f0b3a3bd)) { $__slots9c3d2c6501c0050261194678f0b3a3bd = array_pop($__slotsStack9c3d2c6501c0050261194678f0b3a3bd); } ?>
<?php else: ?>
<?php if (! Flux::componentExists(('radio.group.variants.' . $variant))) throw new \Exception('Flux component [' . ('radio.group.variants.' . $variant) . '] does not exist.'); ?>
<?php if (isset($component)) { $__componentOriginal753ca1c85f8006a4d8f5f2125e3fc719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal753ca1c85f8006a4d8f5f2125e3fc719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => (app()->version() >= 12 ? hash('xxh128', 'flux') : md5('flux')) . '::' . ('radio.group.variants.' . $variant), 'data' => array_merge($__delegatedData, $__blaze->mergedComponentSlots())] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::' . ('radio.group.variants.' . $variant)); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes($attributes->getAttributes()); ?>
<?php echo e($slot); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal753ca1c85f8006a4d8f5f2125e3fc719)): ?>
<?php $attributes = $__attributesOriginal753ca1c85f8006a4d8f5f2125e3fc719; ?>
<?php unset($__attributesOriginal753ca1c85f8006a4d8f5f2125e3fc719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal753ca1c85f8006a4d8f5f2125e3fc719)): ?>
<?php $component = $__componentOriginal753ca1c85f8006a4d8f5f2125e3fc719; ?>
<?php unset($__componentOriginal753ca1c85f8006a4d8f5f2125e3fc719); ?>
<?php endif; ?>
<?php endif; ?>
<?php $__blaze->popData(); ?>
<?php unset($__resolved, $__delegatedData) ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/radio/group/index.blade.php ENDPATH**/ ?>