<?php # [BlazeVersion]:{v3} ?>
<?php # [BlazeFolded]:{flux::icon}:{C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/icon/index.blade.php}:{1795012154} ?>
<?php
if (!function_exists('_4230df0a67c4f6d9cd6af7f32a2cb867')):
function _4230df0a67c4f6d9cd6af7f32a2cb867($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
$__env = $__blaze->env;

if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP);
$attributes = new \Livewire\Blaze\Runtime\BlazeAttributeBag($__attributes);
unset($__data, $__attributes);
ob_start();
?>


<?php $tooltipPosition = $tooltipPosition ??= $attributes->pluck('tooltip:position'); ?>
<?php $tooltipKbd = $tooltipKbd ??= $attributes->pluck('tooltip:kbd'); ?>
<?php $tooltip = $tooltip ??= $attributes->pluck('tooltip'); ?>

<?php
$__defaults = [
    'tooltipPosition' => 'right',
    'placeholder' => __('Search...'),
    'tooltipKbd' => null,
    'tooltip' => null,
    'kbd' => null,
];
$tooltipPosition ??= $attributes['tooltip-position'] ?? $attributes['tooltipPosition'] ?? $__defaults['tooltipPosition']; unset($attributes['tooltipPosition'], $attributes['tooltip-position']);
$placeholder ??= $attributes['placeholder'] ?? $__defaults['placeholder']; unset($attributes['placeholder']);
$tooltipKbd ??= $attributes['tooltip-kbd'] ?? $attributes['tooltipKbd'] ?? $__defaults['tooltipKbd']; unset($attributes['tooltipKbd'], $attributes['tooltip-kbd']);
$tooltip ??= $attributes['tooltip'] ?? $__defaults['tooltip']; unset($attributes['tooltip']);
$kbd ??= $attributes['kbd'] ?? $__defaults['kbd']; unset($attributes['kbd']);
unset($__defaults);
?>

<?php
$tooltip = $tooltip ?? $placeholder;

$tooltipKbd ??= $kbd;

$tooltipClasses = Flux::classes()
    ->add('w-full')
    ->add('in-data-flux-sidebar-header:in-data-flux-sidebar-collapsed-desktop:in-data-flux-sidebar-active:hidden')
    ;

$classes = Flux::classes()
    ->add('h-10 py-2 px-3 w-full rounded-lg disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm leading-[1.375rem] bg-zinc-800/5 dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 placeholder-zinc-500 disabled:placeholder-zinc-400 dark:text-zinc-200 dark:placeholder-white/60 dark:disabled:placeholder-white/40 border-0 relative flex items-center gap-3')
    ->add('in-data-flux-sidebar-on-mobile:h-10 in-data-flux-sidebar-collapsed-desktop:px-3')
    ->add('in-data-flux-sidebar-header:in-data-flux-sidebar-collapsed-desktop:in-data-flux-sidebar-active:hidden')
    ;
?>

<?php if (!function_exists('_c5b50bfad6b7380ab8c9adb36b6f94d6')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/tooltip/index.blade.php'); } ?>
<?php if (isset($__slotsc5b50bfad6b7380ab8c9adb36b6f94d6)) { $__slotsStackc5b50bfad6b7380ab8c9adb36b6f94d6[] = $__slotsc5b50bfad6b7380ab8c9adb36b6f94d6; } ?>
<?php if (isset($__datac5b50bfad6b7380ab8c9adb36b6f94d6)) { $__dataStackc5b50bfad6b7380ab8c9adb36b6f94d6[] = $__datac5b50bfad6b7380ab8c9adb36b6f94d6; } ?>
<?php $__datac5b50bfad6b7380ab8c9adb36b6f94d6 = ['position' => $tooltipPosition,'class' => $tooltipClasses]; ?>
<?php $__slotsc5b50bfad6b7380ab8c9adb36b6f94d6 = []; ?>
<?php $__blaze->pushData($__datac5b50bfad6b7380ab8c9adb36b6f94d6); ?>
<?php ob_start(); ?>
    <button
        <?php echo e($attributes->class($classes)); ?>

        type="button"
        data-flux-sidebar-search
    >
        <div class="flex items-center justify-center text-xs text-zinc-400/75 start-0">
            <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
        </div>

        <div class="in-data-flux-sidebar-collapsed-desktop:hidden block self-center text-start flex-1 font-medium text-zinc-400 dark:text-white/40">
            <?php echo e($placeholder); ?>

        </div>

        <?php if ($kbd): ?>
            <div class="in-data-flux-sidebar-collapsed-desktop:hidden absolute top-0 bottom-0 flex items-center justify-center text-xs text-zinc-400/75 pe-4 end-0">
                <?php echo e($kbd); ?>

            </div>
        <?php endif; ?>
    </button>

    <?php if (!function_exists('_2049400abb03a97117f276c8268275c0')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/tooltip/content.blade.php'); } ?>
<?php if (isset($__slots2049400abb03a97117f276c8268275c0)) { $__slotsStack2049400abb03a97117f276c8268275c0[] = $__slots2049400abb03a97117f276c8268275c0; } ?>
<?php if (isset($__data2049400abb03a97117f276c8268275c0)) { $__dataStack2049400abb03a97117f276c8268275c0[] = $__data2049400abb03a97117f276c8268275c0; } ?>
<?php $__data2049400abb03a97117f276c8268275c0 = ['kbd' => $tooltipKbd,'class' => 'not-in-data-flux-sidebar-collapsed-desktop:hidden cursor-default']; ?>
<?php $__slots2049400abb03a97117f276c8268275c0 = []; ?>
<?php $__blaze->pushData($__data2049400abb03a97117f276c8268275c0); ?>
<?php ob_start(); ?>
        <?php echo e($tooltip); ?>

    <?php $__slots2049400abb03a97117f276c8268275c0['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots2049400abb03a97117f276c8268275c0); ?>
<?php _2049400abb03a97117f276c8268275c0($__blaze, $__data2049400abb03a97117f276c8268275c0, ['kbd' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__data2049400abb03a97117f276c8268275c0['kbd']), 'class' => 'not-in-data-flux-sidebar-collapsed-desktop:hidden cursor-default'], $__slots2049400abb03a97117f276c8268275c0, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack2049400abb03a97117f276c8268275c0)) { $__slots2049400abb03a97117f276c8268275c0 = array_pop($__slotsStack2049400abb03a97117f276c8268275c0); } ?>
<?php if (! empty($__dataStack2049400abb03a97117f276c8268275c0)) { $__data2049400abb03a97117f276c8268275c0 = array_pop($__dataStack2049400abb03a97117f276c8268275c0); } ?>
<?php $__blaze->popData(); ?>
<?php $__slotsc5b50bfad6b7380ab8c9adb36b6f94d6['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsc5b50bfad6b7380ab8c9adb36b6f94d6); ?>
<?php _c5b50bfad6b7380ab8c9adb36b6f94d6($__blaze, $__datac5b50bfad6b7380ab8c9adb36b6f94d6, ['position' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__datac5b50bfad6b7380ab8c9adb36b6f94d6['position']), 'class' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__datac5b50bfad6b7380ab8c9adb36b6f94d6['class'])], $__slotsc5b50bfad6b7380ab8c9adb36b6f94d6, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackc5b50bfad6b7380ab8c9adb36b6f94d6)) { $__slotsc5b50bfad6b7380ab8c9adb36b6f94d6 = array_pop($__slotsStackc5b50bfad6b7380ab8c9adb36b6f94d6); } ?>
<?php if (! empty($__dataStackc5b50bfad6b7380ab8c9adb36b6f94d6)) { $__datac5b50bfad6b7380ab8c9adb36b6f94d6 = array_pop($__dataStackc5b50bfad6b7380ab8c9adb36b6f94d6); } ?>
<?php $__blaze->popData(); ?><?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\sidebar\search.blade.php ENDPATH**/ ?>