<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_5e245a6c9df7f8ab21bbd4449f273b7d')):
function _5e245a6c9df7f8ab21bbd4449f273b7d($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
    'size' => 'base',
    'accent' => false,
    'level' => null,
];
$size ??= $attributes['size'] ?? $__defaults['size']; unset($attributes['size']);
$accent ??= $attributes['accent'] ?? $__defaults['accent']; unset($attributes['accent']);
$level ??= $attributes['level'] ?? $__defaults['level']; unset($attributes['level']);
unset($__defaults);
?>

<?php
$attributes = $attributes->merge([
    // Long words and addresses wrap rather than run under the actions...
    'class' => 'col-start-2 row-start-2 min-w-0 break-words',
    'data-flux-item-heading' => '',
]);
?>

<?php if (!function_exists('_249e4cdc6300dc9aed3a6cfd03037d05')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/heading.blade.php'); } ?>
<?php if (isset($__slots249e4cdc6300dc9aed3a6cfd03037d05)) { $__slotsStack249e4cdc6300dc9aed3a6cfd03037d05[] = $__slots249e4cdc6300dc9aed3a6cfd03037d05; } ?>
<?php if (isset($__data249e4cdc6300dc9aed3a6cfd03037d05)) { $__dataStack249e4cdc6300dc9aed3a6cfd03037d05[] = $__data249e4cdc6300dc9aed3a6cfd03037d05; } ?>
<?php $__data249e4cdc6300dc9aed3a6cfd03037d05 = ['attributes' => $attributes,'size' => $size,'accent' => $accent,'level' => $level]; ?>
<?php $__slots249e4cdc6300dc9aed3a6cfd03037d05 = []; ?>
<?php $__blaze->pushData($__data249e4cdc6300dc9aed3a6cfd03037d05); ?>
<?php ob_start(); ?>
    <?php echo e($slot); ?>

<?php $__slots249e4cdc6300dc9aed3a6cfd03037d05['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots249e4cdc6300dc9aed3a6cfd03037d05); ?>
<?php _249e4cdc6300dc9aed3a6cfd03037d05($__blaze, $__data249e4cdc6300dc9aed3a6cfd03037d05, $__blaze->mergeAttributes(['attributes' => $__data249e4cdc6300dc9aed3a6cfd03037d05['attributes'], 'size' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__data249e4cdc6300dc9aed3a6cfd03037d05['size']), 'accent' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__data249e4cdc6300dc9aed3a6cfd03037d05['accent']), 'level' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__data249e4cdc6300dc9aed3a6cfd03037d05['level'])]), $__slots249e4cdc6300dc9aed3a6cfd03037d05, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack249e4cdc6300dc9aed3a6cfd03037d05)) { $__slots249e4cdc6300dc9aed3a6cfd03037d05 = array_pop($__slotsStack249e4cdc6300dc9aed3a6cfd03037d05); } ?>
<?php if (! empty($__dataStack249e4cdc6300dc9aed3a6cfd03037d05)) { $__data249e4cdc6300dc9aed3a6cfd03037d05 = array_pop($__dataStack249e4cdc6300dc9aed3a6cfd03037d05); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\item\heading.blade.php ENDPATH**/ ?>