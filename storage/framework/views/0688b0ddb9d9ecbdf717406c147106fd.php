<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_23995c3d3421bae3c0dc1fb2d2bed8aa')):
function _23995c3d3421bae3c0dc1fb2d2bed8aa($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
$__env = $__blaze->env;
$errors = $__blaze->errors;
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
    'name' => $attributes->whereStartsWith('wire:model')->first(),
    'resize' => 'vertical',
    'invalid' => null,
    'rows' => 4,
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
$resize ??= $attributes['resize'] ?? $__defaults['resize']; unset($attributes['resize']);
$invalid ??= $attributes['invalid'] ?? $__defaults['invalid']; unset($attributes['invalid']);
$rows ??= $attributes['rows'] ?? $__defaults['rows']; unset($attributes['rows']);
unset($__defaults);
?>

<?php
$classes = Flux::classes()
    ->add('block p-3 w-full')
    ->add('shadow-xs disabled:shadow-none border rounded-lg')
    ->add('bg-white dark:bg-white/10 dark:disabled:bg-white/[7%]')
    ->add($resize ? match ($resize) {
        'none' => 'resize-none',
        'both' => 'resize',
        'horizontal' => 'resize-x',
        'vertical' => 'resize-y',
        default => 'resize-y',
    } : 'resize-none')
    ->add($rows === 'auto' ? 'field-sizing-content' : '')
    ->add('text-base sm:text-sm text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500')
    ->add('border-zinc-200 border-b-zinc-300/80 dark:border-white/10')
    ->add('data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500')
    ;
?>

<?php if (!function_exists('_1d26ee51e73641dad24dfe886effed7d')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/with-field.blade.php'); } ?>
<?php if (isset($__slots1d26ee51e73641dad24dfe886effed7d)) { $__slotsStack1d26ee51e73641dad24dfe886effed7d[] = $__slots1d26ee51e73641dad24dfe886effed7d; } ?>
<?php if (isset($__data1d26ee51e73641dad24dfe886effed7d)) { $__dataStack1d26ee51e73641dad24dfe886effed7d[] = $__data1d26ee51e73641dad24dfe886effed7d; } ?>
<?php $__data1d26ee51e73641dad24dfe886effed7d = ['attributes' => $attributes]; ?>
<?php $__slots1d26ee51e73641dad24dfe886effed7d = []; ?>
<?php $__blaze->pushData($__data1d26ee51e73641dad24dfe886effed7d); ?>
<?php ob_start(); ?>
    <textarea
        <?php echo e($attributes->class($classes)); ?>

        rows="<?php echo e($rows); ?>"
        <?php if(isset($name)): ?> name="<?php echo e($name); ?>" <?php endif; ?>
        <?php $__getScope = fn($scope = []) => $scope; ?><?php if (isset($scope)) $__scope = $scope; ?><?php $scope = $__getScope(scope: ['name' => $name ?? null, 'invalid' => $invalid ?? false]); ?>
        <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
        aria-invalid="true" data-invalid
        <?php endif; ?>
        <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
        data-flux-control
        data-flux-textarea
    ><?php echo e($slot); ?></textarea>
<?php $__slots1d26ee51e73641dad24dfe886effed7d['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots1d26ee51e73641dad24dfe886effed7d); ?>
<?php _1d26ee51e73641dad24dfe886effed7d($__blaze, $__data1d26ee51e73641dad24dfe886effed7d, $__blaze->mergeAttributes(['attributes' => $__data1d26ee51e73641dad24dfe886effed7d['attributes']]), $__slots1d26ee51e73641dad24dfe886effed7d, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack1d26ee51e73641dad24dfe886effed7d)) { $__slots1d26ee51e73641dad24dfe886effed7d = array_pop($__slotsStack1d26ee51e73641dad24dfe886effed7d); } ?>
<?php if (! empty($__dataStack1d26ee51e73641dad24dfe886effed7d)) { $__data1d26ee51e73641dad24dfe886effed7d = array_pop($__dataStack1d26ee51e73641dad24dfe886effed7d); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\textarea.blade.php ENDPATH**/ ?>