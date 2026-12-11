<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('__00e03bf70965e17121f6d25e5ca4041c')):
function __00e03bf70965e17121f6d25e5ca4041c($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
    'size' => null,
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
$variant ??= $attributes['variant'] ?? $__defaults['variant']; unset($attributes['variant']);
$size ??= $attributes['size'] ?? $__defaults['size']; unset($attributes['size']);
unset($__defaults);
?>

<?php
// We only want to show the name attribute on the checkbox if it has been set
// manually, but not if it has been set from the wire:model attribute...
$showName = isset($name);

if (! isset($name)) {
    $name = $attributes->whereStartsWith('wire:model')->first();
}

$classes = Flux::classes()
    ->add('block flex p-1')
    ->add('rounded-lg bg-zinc-800/5 dark:bg-white/10')
    ->add($size === 'sm' ? 'h-8 py-[3px] px-[3px]' : 'h-10 p-1')
    ->add($size === 'sm' ? '-my-px h-[calc(2rem+2px)]' : '')
    ;
?>

<?php if (!function_exists('__1d26ee51e73641dad24dfe886effed7d')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/with-field.blade.php'); } ?>
<?php if (isset($__slots1d26ee51e73641dad24dfe886effed7d)) { $__slotsStack1d26ee51e73641dad24dfe886effed7d[] = $__slots1d26ee51e73641dad24dfe886effed7d; } ?>
<?php if (isset($__data1d26ee51e73641dad24dfe886effed7d)) { $__dataStack1d26ee51e73641dad24dfe886effed7d[] = $__data1d26ee51e73641dad24dfe886effed7d; } ?>
<?php $__data1d26ee51e73641dad24dfe886effed7d = ['attributes' => $attributes]; ?>
<?php $__slots1d26ee51e73641dad24dfe886effed7d = []; ?>
<?php $__blaze->pushData($__data1d26ee51e73641dad24dfe886effed7d); ?>
<?php ob_start(); ?>
    <ui-radio-group <?php echo e($attributes->class($classes)); ?> <?php if($showName): ?> name="<?php echo e($name); ?>" <?php endif; ?> data-flux-radio-group-segmented>
        <?php echo e($slot); ?>

    </ui-radio-group>
<?php $__slots1d26ee51e73641dad24dfe886effed7d['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots1d26ee51e73641dad24dfe886effed7d); ?>
<?php __1d26ee51e73641dad24dfe886effed7d($__blaze, $__data1d26ee51e73641dad24dfe886effed7d, $__blaze->mergeAttributes(['attributes' => $__data1d26ee51e73641dad24dfe886effed7d['attributes']]), $__slots1d26ee51e73641dad24dfe886effed7d, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack1d26ee51e73641dad24dfe886effed7d)) { $__slots1d26ee51e73641dad24dfe886effed7d = array_pop($__slotsStack1d26ee51e73641dad24dfe886effed7d); } ?>
<?php if (! empty($__dataStack1d26ee51e73641dad24dfe886effed7d)) { $__data1d26ee51e73641dad24dfe886effed7d = array_pop($__dataStack1d26ee51e73641dad24dfe886effed7d); } ?>
<?php $__blaze->popData(); ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/radio/group/variants/segmented.blade.php ENDPATH**/ ?>