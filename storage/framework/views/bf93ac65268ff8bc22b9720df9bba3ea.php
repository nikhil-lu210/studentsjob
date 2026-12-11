<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_14c5fa92cbb230fd24524e73dd032746')):
function _14c5fa92cbb230fd24524e73dd032746($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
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
    'direction' => null,
    'sortable' => false,
    'sorted' => false,
    'align' => 'start',
    'sticky' => false,
];
$direction ??= $attributes['direction'] ?? $__defaults['direction']; unset($attributes['direction']);
$sortable ??= $attributes['sortable'] ?? $__defaults['sortable']; unset($attributes['sortable']);
$sorted ??= $attributes['sorted'] ?? $__defaults['sorted']; unset($attributes['sorted']);
$align ??= $attributes['align'] ?? $__defaults['align']; unset($attributes['align']);
$sticky ??= $attributes['sticky'] ?? $__defaults['sticky']; unset($attributes['sticky']);
unset($__defaults);
?>

<?php
$classes = Flux::classes()
    ->add('py-3 px-3 first:ps-0 last:pe-0')
    ->add('text-start text-sm font-medium text-zinc-800 dark:text-white')
    ->add('border-b border-zinc-800/10 dark:border-white/20')
    ->add(match($align) {
        'center' => 'group/center-align',
        'end' => 'group/end-align',
        // Right is @deprecated but needed for backwards compatibility...
        'right' => 'group/end-align',
        default => '',
    })
    ->add($sortable ? 'group/sortable' : '')
    ->add($sticky ? [
        'z-10',
        'first:sticky first:left-0',
        'last:sticky last:right-0',
        'first:after:w-8 first:after:absolute first:after:inset-y-0 first:after:right-0 first:after:translate-x-full first:after:pointer-events-none',
        'last:after:w-8 last:after:absolute last:after:inset-y-0 last:after:left-0 last:after:-translate-x-full last:after:pointer-events-none',
        'in-data-scrolled-right:first:after:inset-shadow-[8px_0px_8px_-8px_rgba(0,0,0,0.05)]',
        'in-data-scrolled-left:last:after:inset-shadow-[-8px_0px_8px_-8px_rgba(0,0,0,0.05)]',
    ]: '')
    // If the last column is sortable, remove the right negative margin that the sortable applies to itself, as the
    // negative margin caused the last column to overflow the table creating an unnecessary horizontal scrollbar...
    ->add('**:data-flux-table-sortable:last:me-0')
    ;
?>

<th <?php echo e($attributes->class($classes)); ?> data-flux-column>
    <?php if ($sortable): ?>
        <div class="flex in-[.group\/center-align]:justify-center in-[.group\/end-align]:justify-end">
            <?php if (!function_exists('_ee6a8a3ae52aed2f5b1d04c74e0af91b')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/table/sortable.blade.php'); } ?>
<?php if (isset($__slotsee6a8a3ae52aed2f5b1d04c74e0af91b)) { $__slotsStackee6a8a3ae52aed2f5b1d04c74e0af91b[] = $__slotsee6a8a3ae52aed2f5b1d04c74e0af91b; } ?>
<?php if (isset($__dataee6a8a3ae52aed2f5b1d04c74e0af91b)) { $__dataStackee6a8a3ae52aed2f5b1d04c74e0af91b[] = $__dataee6a8a3ae52aed2f5b1d04c74e0af91b; } ?>
<?php $__dataee6a8a3ae52aed2f5b1d04c74e0af91b = ['sorted' => $sorted,'direction' => $direction]; ?>
<?php $__slotsee6a8a3ae52aed2f5b1d04c74e0af91b = []; ?>
<?php $__blaze->pushData($__dataee6a8a3ae52aed2f5b1d04c74e0af91b); ?>
<?php ob_start(); ?>
                <div><?php echo e($slot); ?></div>
            <?php $__slotsee6a8a3ae52aed2f5b1d04c74e0af91b['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsee6a8a3ae52aed2f5b1d04c74e0af91b); ?>
<?php _ee6a8a3ae52aed2f5b1d04c74e0af91b($__blaze, $__dataee6a8a3ae52aed2f5b1d04c74e0af91b, ['sorted' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__dataee6a8a3ae52aed2f5b1d04c74e0af91b['sorted']), 'direction' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__dataee6a8a3ae52aed2f5b1d04c74e0af91b['direction'])], $__slotsee6a8a3ae52aed2f5b1d04c74e0af91b, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackee6a8a3ae52aed2f5b1d04c74e0af91b)) { $__slotsee6a8a3ae52aed2f5b1d04c74e0af91b = array_pop($__slotsStackee6a8a3ae52aed2f5b1d04c74e0af91b); } ?>
<?php if (! empty($__dataStackee6a8a3ae52aed2f5b1d04c74e0af91b)) { $__dataee6a8a3ae52aed2f5b1d04c74e0af91b = array_pop($__dataStackee6a8a3ae52aed2f5b1d04c74e0af91b); } ?>
<?php $__blaze->popData(); ?>
        </div>
    <?php else: ?>
        <div class="flex in-[.group\/center-align]:justify-center in-[.group\/end-align]:justify-end"><?php echo e($slot); ?></div>
    <?php endif; ?>
</th>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\table\column.blade.php ENDPATH**/ ?>