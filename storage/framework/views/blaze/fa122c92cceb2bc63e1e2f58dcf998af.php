<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('__1960f418812668af13ccdf50749bb82e')):
function __1960f418812668af13ccdf50749bb82e($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
    'length' => null,
    'private' => false,
];
$length ??= $attributes['length'] ?? $__defaults['length']; unset($attributes['length']);
$private ??= $attributes['private'] ?? $__defaults['private']; unset($attributes['private']);
unset($__defaults);
?>

<?php
    $classes = Flux::classes()
        ->add('flex items-center gap-2 isolate w-fit')
        ->add('[&_[data-flux-input-group]]:w-auto')
?>

<?php if (!function_exists('__1d26ee51e73641dad24dfe886effed7d')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/with-field.blade.php'); } ?>
<?php if (isset($__slots1d26ee51e73641dad24dfe886effed7d)) { $__slotsStack1d26ee51e73641dad24dfe886effed7d[] = $__slots1d26ee51e73641dad24dfe886effed7d; } ?>
<?php if (isset($__data1d26ee51e73641dad24dfe886effed7d)) { $__dataStack1d26ee51e73641dad24dfe886effed7d[] = $__data1d26ee51e73641dad24dfe886effed7d; } ?>
<?php $__data1d26ee51e73641dad24dfe886effed7d = ['attributes' => $attributes]; ?>
<?php $__slots1d26ee51e73641dad24dfe886effed7d = []; ?>
<?php $__blaze->pushData($__data1d26ee51e73641dad24dfe886effed7d); ?>
<?php ob_start(); ?>
    <ui-otp
        <?php echo e($attributes->class($classes)); ?>

        data-flux-otp
        data-flux-control
        role="group"
        data-flux-input-aria-label="<?php echo e(__('Character {current} of {total}')); ?>"
    >
        <?php if($slot->isEmpty() && $length): ?>
            <?php for($i = 0; $i < $length; $i++): ?>
                <?php if (!function_exists('__1b0a56e14ff5a8cfad6130c4c77730ff')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/otp/input.blade.php'); } ?>
<?php $__componentData = []; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php __1b0a56e14ff5a8cfad6130c4c77730ff($__blaze, $__componentData, [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
            <?php endfor; ?>
        <?php else: ?>
            <?php echo e($slot); ?>

        <?php endif; ?>
    </ui-otp>
<?php $__slots1d26ee51e73641dad24dfe886effed7d['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots1d26ee51e73641dad24dfe886effed7d); ?>
<?php __1d26ee51e73641dad24dfe886effed7d($__blaze, $__data1d26ee51e73641dad24dfe886effed7d, $__blaze->mergeAttributes(['attributes' => $__data1d26ee51e73641dad24dfe886effed7d['attributes']]), $__slots1d26ee51e73641dad24dfe886effed7d, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack1d26ee51e73641dad24dfe886effed7d)) { $__slots1d26ee51e73641dad24dfe886effed7d = array_pop($__slotsStack1d26ee51e73641dad24dfe886effed7d); } ?>
<?php if (! empty($__dataStack1d26ee51e73641dad24dfe886effed7d)) { $__data1d26ee51e73641dad24dfe886effed7d = array_pop($__dataStack1d26ee51e73641dad24dfe886effed7d); } ?>
<?php $__blaze->popData(); ?><?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/otp/index.blade.php ENDPATH**/ ?>