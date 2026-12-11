<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_c68347c2da2af08a811d18f9de634dfa')):
function _c68347c2da2af08a811d18f9de634dfa($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
    'name' => null,
    'variant' => null,
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
$variant ??= $attributes['variant'] ?? $__defaults['variant']; unset($attributes['variant']);
unset($__defaults);
?>

<?php
// We only want to show the name attribute it has been set manually
// but not if it has been set from the `wire:model` attribute...
$showName = isset($name);
if (! isset($name)) {
    $name = $attributes->whereStartsWith('wire:model')->first();
}

$classes = Flux::classes()
    // Adjust spacing between fields...
    ->add('*:data-flux-field:mb-3')
    ->add('[&>[data-flux-field]:has(>[data-flux-description])]:mb-4')
    ->add('[&>[data-flux-field]:last-child]:mb-0!')
    ;
?>

<?php if (!function_exists('_1d26ee51e73641dad24dfe886effed7d')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/with-field.blade.php'); } ?>
<?php if (isset($__slots1d26ee51e73641dad24dfe886effed7d)) { $__slotsStack1d26ee51e73641dad24dfe886effed7d[] = $__slots1d26ee51e73641dad24dfe886effed7d; } ?>
<?php if (isset($__data1d26ee51e73641dad24dfe886effed7d)) { $__dataStack1d26ee51e73641dad24dfe886effed7d[] = $__data1d26ee51e73641dad24dfe886effed7d; } ?>
<?php $__data1d26ee51e73641dad24dfe886effed7d = ['attributes' => $attributes]; ?>
<?php $__slots1d26ee51e73641dad24dfe886effed7d = []; ?>
<?php $__blaze->pushData($__data1d26ee51e73641dad24dfe886effed7d); ?>
<?php ob_start(); ?>
    <ui-radio-group <?php echo e($attributes->class($classes)); ?> <?php if($showName): ?> name="<?php echo e($name); ?>" <?php endif; ?> data-flux-radio-group>
        <?php echo e($slot); ?>

    </ui-radio-group>
<?php $__slots1d26ee51e73641dad24dfe886effed7d['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots1d26ee51e73641dad24dfe886effed7d); ?>
<?php _1d26ee51e73641dad24dfe886effed7d($__blaze, $__data1d26ee51e73641dad24dfe886effed7d, $__blaze->mergeAttributes(['attributes' => $__data1d26ee51e73641dad24dfe886effed7d['attributes']]), $__slots1d26ee51e73641dad24dfe886effed7d, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack1d26ee51e73641dad24dfe886effed7d)) { $__slots1d26ee51e73641dad24dfe886effed7d = array_pop($__slotsStack1d26ee51e73641dad24dfe886effed7d); } ?>
<?php if (! empty($__dataStack1d26ee51e73641dad24dfe886effed7d)) { $__data1d26ee51e73641dad24dfe886effed7d = array_pop($__dataStack1d26ee51e73641dad24dfe886effed7d); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\radio\group\variants\default.blade.php ENDPATH**/ ?>