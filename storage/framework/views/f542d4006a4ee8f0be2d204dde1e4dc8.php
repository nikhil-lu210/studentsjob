<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_85d00a25d5ec94f3edc8a7bb93e7efbf')):
function _85d00a25d5ec94f3edc8a7bb93e7efbf($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
    'external' => null,
];
$external ??= $attributes['external'] ?? $__defaults['external']; unset($attributes['external']);
unset($__defaults);
?>

<?php
$classes = Flux::classes()
    ->add('inline font-medium')
    ->add('underline underline-offset-[6px] hover:decoration-current')
    ->add('decoration-zinc-800/20 dark:decoration-white/20')
    ;
?>

<a <?php echo e($attributes->class($classes)); ?> <?php if ($external) : ?>target="_blank"<?php endif; ?>><?php echo e($slot); ?></a><?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\callout\link.blade.php ENDPATH**/ ?>