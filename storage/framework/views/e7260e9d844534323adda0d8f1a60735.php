<?php # [BlazeVersion]:{v3} ?>
<?php # [BlazeFolded]:{flux::container}:{C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/container.blade.php}:{1795012154} ?>
<?php
if (!function_exists('_c9d5dcb3148920e31135899de749ccee')):
function _c9d5dcb3148920e31135899de749ccee($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
    'container' => null,
];
$container ??= $attributes['container'] ?? $__defaults['container']; unset($attributes['container']);
unset($__defaults);
?>

<?php if ($container): ?>
    <?php ob_start(); ?><div class="mx-auto w-full [:where(&amp;)]:max-w-7xl px-6 lg:px-8 <?php echo $attributes->get('class'); ?>" data-flux-container>
    <?php ob_start(); ?>
        <?php echo e($slot); ?>

    <?php echo trim(ob_get_clean()); ?>

</div>
<?php echo ltrim(ob_get_clean()); ?>
<?php else: ?>
    <?php echo e($slot); ?>

<?php endif; ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\with-container.blade.php ENDPATH**/ ?>