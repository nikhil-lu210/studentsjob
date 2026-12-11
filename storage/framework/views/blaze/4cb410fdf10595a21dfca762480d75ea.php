<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('__349e471b107e300c59d32bad8111efa5')):
function __349e471b107e300c59d32bad8111efa5($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
$__awareDefaults = [ 'variant', 'size', 'indicator' ];
$variant = $__blaze->getConsumableData('variant');
$size = $__blaze->getConsumableData('size');
$indicator = $__blaze->getConsumableData('indicator');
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
// This prevents variants picked up by `@aware()` from other wrapping components like flux::modal from being used here...
$variant = $variant !== 'default' && Flux::componentExists('radio.variants.' . $variant)
    ? $variant
    : 'default';
?>

<?php $__resolved = $__blaze->resolve('flux::' . 'radio.variants.' . $variant); ?>
<?php $__delegatedData = $__delegateData ?? $__env->getCurrentComponentData(); ?>
<?php $__blaze->pushData($__delegatedData); ?>
<?php if ($__resolved !== false): ?>
<?php if (isset($__slotscfc791d48121ca685b6060912a3be989)) { $__slotsStackcfc791d48121ca685b6060912a3be989[] = $__slotscfc791d48121ca685b6060912a3be989; } ?>
<?php $__slotscfc791d48121ca685b6060912a3be989 = []; ?>
<?php ob_start(); ?><?php echo e($slot); ?><?php $__slotscfc791d48121ca685b6060912a3be989['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__slotscfc791d48121ca685b6060912a3be989 = array_merge($__blaze->mergedComponentSlots(), $__slotscfc791d48121ca685b6060912a3be989); ?>
<?php ('__' . $__resolved)($__blaze, $__delegatedData, $attributes->getAttributes(), $__slotscfc791d48121ca685b6060912a3be989, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackcfc791d48121ca685b6060912a3be989)) { $__slotscfc791d48121ca685b6060912a3be989 = array_pop($__slotsStackcfc791d48121ca685b6060912a3be989); } ?>
<?php else: ?>
<?php if (! Flux::componentExists(('radio.variants.' . $variant))) throw new \Exception('Flux component [' . ('radio.variants.' . $variant) . '] does not exist.'); ?>
<?php if (isset($component)) { $__componentOriginal083c24fd7d184174eb2a63e27650a8fa = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal083c24fd7d184174eb2a63e27650a8fa = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => (app()->version() >= 12 ? hash('xxh128', 'flux') : md5('flux')) . '::' . ('radio.variants.' . $variant), 'data' => array_merge($__delegatedData, $__blaze->mergedComponentSlots())] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::' . ('radio.variants.' . $variant)); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes($attributes->getAttributes()); ?>
<?php echo e($slot); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal083c24fd7d184174eb2a63e27650a8fa)): ?>
<?php $attributes = $__attributesOriginal083c24fd7d184174eb2a63e27650a8fa; ?>
<?php unset($__attributesOriginal083c24fd7d184174eb2a63e27650a8fa); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal083c24fd7d184174eb2a63e27650a8fa)): ?>
<?php $component = $__componentOriginal083c24fd7d184174eb2a63e27650a8fa; ?>
<?php unset($__componentOriginal083c24fd7d184174eb2a63e27650a8fa); ?>
<?php endif; ?>
<?php endif; ?>
<?php $__blaze->popData(); ?>
<?php unset($__resolved, $__delegatedData) ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/radio/index.blade.php ENDPATH**/ ?>