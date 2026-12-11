<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_1fb20d4dd577446a81124971a57debe0')):
function _1fb20d4dd577446a81124971a57debe0($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
    'size' => null,
];
$size ??= $attributes['size'] ?? $__defaults['size']; unset($attributes['size']);
unset($__defaults);
?>

<?php
$classes = Flux::classes()
    // Tucks under whichever heading comes before it...
    ->add('[:where([data-flux-card-heading-size=base]+&)]:mt-1')
    ->add('[:where([data-flux-card-heading-size=lg]+&)]:mt-2')
    ;

$attributes = $attributes->merge(['class' => $classes]);
?>

<?php if (!function_exists('_20e8e6e16d3668b394c0d187396c7504')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/text.blade.php'); } ?>
<?php if (isset($__slots20e8e6e16d3668b394c0d187396c7504)) { $__slotsStack20e8e6e16d3668b394c0d187396c7504[] = $__slots20e8e6e16d3668b394c0d187396c7504; } ?>
<?php if (isset($__data20e8e6e16d3668b394c0d187396c7504)) { $__dataStack20e8e6e16d3668b394c0d187396c7504[] = $__data20e8e6e16d3668b394c0d187396c7504; } ?>
<?php $__data20e8e6e16d3668b394c0d187396c7504 = ['attributes' => $attributes,'size' => $size,'dataFluxCardSubheading' => true]; ?>
<?php $__slots20e8e6e16d3668b394c0d187396c7504 = []; ?>
<?php $__blaze->pushData($__data20e8e6e16d3668b394c0d187396c7504); ?>
<?php ob_start(); ?>
    <?php echo e($slot); ?>

<?php $__slots20e8e6e16d3668b394c0d187396c7504['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots20e8e6e16d3668b394c0d187396c7504); ?>
<?php _20e8e6e16d3668b394c0d187396c7504($__blaze, $__data20e8e6e16d3668b394c0d187396c7504, $__blaze->mergeAttributes(['attributes' => $__data20e8e6e16d3668b394c0d187396c7504['attributes'], 'size' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__data20e8e6e16d3668b394c0d187396c7504['size']), 'data-flux-card-subheading' => true]), $__slots20e8e6e16d3668b394c0d187396c7504, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack20e8e6e16d3668b394c0d187396c7504)) { $__slots20e8e6e16d3668b394c0d187396c7504 = array_pop($__slotsStack20e8e6e16d3668b394c0d187396c7504); } ?>
<?php if (! empty($__dataStack20e8e6e16d3668b394c0d187396c7504)) { $__data20e8e6e16d3668b394c0d187396c7504 = array_pop($__dataStack20e8e6e16d3668b394c0d187396c7504); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\card\subheading.blade.php ENDPATH**/ ?>