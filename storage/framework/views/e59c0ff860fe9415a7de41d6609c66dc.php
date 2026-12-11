<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_ac7f531f3384375b19da411bc0f2550e')):
function _ac7f531f3384375b19da411bc0f2550e($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
$__env = $__blaze->env;
$__slots['slot'] ??= new \Illuminate\View\ComponentSlot('');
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
<?php $iconTrailing ??= $attributes->pluck('icon:trailing'); ?>
<?php $iconVariant ??= $attributes->pluck('icon:variant'); ?>

<?php
$__defaults = [
    'tooltipPosition' => 'right',
    'tooltipKbd' => null,
    'tooltip' => null,
    'iconVariant' => 'outline',
    'iconTrailing' => null,
    'badgeColor' => null,
    'iconDot' => null,
    'accent' => true,
    'badge' => null,
    'icon' => null,
];
$tooltipPosition ??= $attributes['tooltip-position'] ?? $attributes['tooltipPosition'] ?? $__defaults['tooltipPosition']; unset($attributes['tooltipPosition'], $attributes['tooltip-position']);
$tooltipKbd ??= $attributes['tooltip-kbd'] ?? $attributes['tooltipKbd'] ?? $__defaults['tooltipKbd']; unset($attributes['tooltipKbd'], $attributes['tooltip-kbd']);
$tooltip ??= $attributes['tooltip'] ?? $__defaults['tooltip']; unset($attributes['tooltip']);
$iconVariant ??= $attributes['icon-variant'] ?? $attributes['iconVariant'] ?? $__defaults['iconVariant']; unset($attributes['iconVariant'], $attributes['icon-variant']);
$iconTrailing ??= $attributes['icon-trailing'] ?? $attributes['iconTrailing'] ?? $__defaults['iconTrailing']; unset($attributes['iconTrailing'], $attributes['icon-trailing']);
$badgeColor ??= $attributes['badge-color'] ?? $attributes['badgeColor'] ?? $__defaults['badgeColor']; unset($attributes['badgeColor'], $attributes['badge-color']);
$iconDot ??= $attributes['icon-dot'] ?? $attributes['iconDot'] ?? $__defaults['iconDot']; unset($attributes['iconDot'], $attributes['icon-dot']);
$accent ??= $attributes['accent'] ?? $__defaults['accent']; unset($attributes['accent']);
$badge ??= $attributes['badge'] ?? $__defaults['badge']; unset($attributes['badge']);
$icon ??= $attributes['icon'] ?? $__defaults['icon']; unset($attributes['icon']);
unset($__defaults);
?>

<?php
// Slots contain rendered HTML (including conditional comments) and encoded entities.
// Tooltips should mirror only the visible text.
$tooltip ??= $slot->isNotEmpty()
    ? trim(html_entity_decode(strip_tags((string) $slot), ENT_QUOTES | ENT_HTML5, 'UTF-8'))
    : null;

// Size-up icons in square/icon-only buttons...
$iconClasses = Flux::classes('size-4')
    ->add('in-data-flux-sidebar-group-dropdown:text-zinc-400! dark:in-data-flux-sidebar-group-dropdown:text-white/80!')
    ->add('[[data-flux-sidebar-item]:hover_&]:text-current!')
    ->add('[[data-flux-sidebar-item][data-active]_&]:text-current!');

$classes = Flux::classes()
    ->add('h-8 in-data-flux-sidebar-on-mobile:h-10 relative flex items-center gap-3 rounded-lg')
    ->add('in-data-flux-sidebar-collapsed-desktop:w-10 in-data-flux-sidebar-collapsed-desktop:justify-center')
    ->add('py-0 text-start w-full px-3 has-data-flux-navlist-badge:not-in-data-flux-sidebar-collapsed-desktop:pe-1.5 my-px')
    ->add('text-zinc-500 dark:text-white/80')
    ->add(match ($accent) {
        true => [
            'data-current:text-(--color-accent-content) hover:data-current:text-(--color-accent-content)',
            'data-current:bg-white dark:data-current:bg-white/[7%] data-current:border data-current:border-zinc-200 dark:data-current:border-transparent',
            'hover:text-zinc-800 dark:hover:text-white dark:hover:bg-white/[7%] hover:bg-zinc-800/5 ',
            // Keep the hover treatment while a popover this item triggers, or one inside it, is open...
            'not-data-current:data-open:text-zinc-800 dark:not-data-current:data-open:text-white dark:not-data-current:data-open:bg-white/[7%] not-data-current:data-open:bg-zinc-800/5',
            'not-data-current:has-data-open:text-zinc-800 dark:not-data-current:has-data-open:text-white dark:not-data-current:has-data-open:bg-white/[7%] not-data-current:has-data-open:bg-zinc-800/5',
            'border border-transparent',
        ],
        false => [
            'data-current:text-zinc-800 dark:data-current:text-zinc-100 data-current:border-zinc-200',
            'data-current:bg-white dark:data-current:bg-white/10 data-current:border data-current:border-zinc-200 dark:data-current:border-white/10 data-current:shadow-xs',
            'hover:text-zinc-800 dark:hover:text-white',
            // Keep the hover treatment while a popover this item triggers, or one inside it, is open...
            'not-data-current:data-open:text-zinc-800 dark:not-data-current:data-open:text-white',
            'not-data-current:has-data-open:text-zinc-800 dark:not-data-current:has-data-open:text-white',
        ],
    })
    // Override the default styles to match dropdowns for when the item is inside a collapsed group dropdown...
    ->add('in-data-flux-sidebar-group-dropdown:w-auto! in-data-flux-sidebar-group-dropdown:px-2!')
    ->add('in-data-flux-sidebar-group-dropdown:focus:outline-hidden!')
    ->add('in-data-flux-sidebar-group-dropdown:text-zinc-800! in-data-flux-sidebar-group-dropdown:bg-white! in-data-flux-sidebar-group-dropdown:hover:bg-zinc-50!')
    ->add('in-data-flux-sidebar-group-dropdown:data-active:bg-zinc-50!')
    ->add('dark:in-data-flux-sidebar-group-dropdown:text-white! dark:in-data-flux-sidebar-group-dropdown:bg-transparent! dark:in-data-flux-sidebar-group-dropdown:hover:bg-zinc-600! dark:in-data-flux-sidebar-group-dropdown:data-active:bg-zinc-600!')
    ;
?>

<?php if (!function_exists('_c5b50bfad6b7380ab8c9adb36b6f94d6')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/tooltip/index.blade.php'); } ?>
<?php if (isset($__slotsc5b50bfad6b7380ab8c9adb36b6f94d6)) { $__slotsStackc5b50bfad6b7380ab8c9adb36b6f94d6[] = $__slotsc5b50bfad6b7380ab8c9adb36b6f94d6; } ?>
<?php if (isset($__datac5b50bfad6b7380ab8c9adb36b6f94d6)) { $__dataStackc5b50bfad6b7380ab8c9adb36b6f94d6[] = $__datac5b50bfad6b7380ab8c9adb36b6f94d6; } ?>
<?php $__datac5b50bfad6b7380ab8c9adb36b6f94d6 = ['position' => $tooltipPosition,'class' => 'block min-w-0']; ?>
<?php $__slotsc5b50bfad6b7380ab8c9adb36b6f94d6 = []; ?>
<?php $__blaze->pushData($__datac5b50bfad6b7380ab8c9adb36b6f94d6); ?>
<?php ob_start(); ?>
    <?php if (!function_exists('_6a03bd58fe2d127af2a8a46a84502d8c')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/button-or-link.blade.php'); } ?>
<?php if (isset($__slots6a03bd58fe2d127af2a8a46a84502d8c)) { $__slotsStack6a03bd58fe2d127af2a8a46a84502d8c[] = $__slots6a03bd58fe2d127af2a8a46a84502d8c; } ?>
<?php if (isset($__data6a03bd58fe2d127af2a8a46a84502d8c)) { $__dataStack6a03bd58fe2d127af2a8a46a84502d8c[] = $__data6a03bd58fe2d127af2a8a46a84502d8c; } ?>
<?php $__data6a03bd58fe2d127af2a8a46a84502d8c = ['attributes' => $attributes->class($classes),'dataFluxSidebarItem' => true]; ?>
<?php $__slots6a03bd58fe2d127af2a8a46a84502d8c = []; ?>
<?php $__blaze->pushData($__data6a03bd58fe2d127af2a8a46a84502d8c); ?>
<?php ob_start(); ?>
        <?php if ($icon): ?>
            <div class="relative">
                <?php if (is_string($icon) && $icon !== ''): ?>
                    <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['icon' => $icon, 'variant' => $iconVariant, 'class' => $iconClasses]); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_34a7158c581d209f026a927f772730ed')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['icon' => $icon,'variant' => $iconVariant,'class' => $iconClasses]; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _34a7158c581d209f026a927f772730ed($__blaze, $__componentData, ['icon' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__componentData['icon']), 'variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__componentData['variant']), 'class' => $__componentData['class']], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                <?php else: ?>
                    <?php echo e($icon); ?>

                <?php endif; ?>

                <?php if ($iconDot): ?>
                    <div class="absolute top-[-2px] end-[-2px]">
                        <div class="size-[6px] rounded-full bg-zinc-500 dark:bg-zinc-400"></div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($slot->isNotEmpty()): ?>
            <div class="
                in-data-flux-sidebar-collapsed-desktop:not-in-data-flux-sidebar-group-dropdown:hidden
                flex-1 text-sm font-medium truncate [[data-nav-footer]_&]:hidden [[data-nav-sidebar]_[data-nav-footer]_&]:block" data-content><?php echo e($slot); ?></div>
        <?php endif; ?>

        <?php if (is_string($iconTrailing) && $iconTrailing !== ''): ?>
            <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['icon' => $iconTrailing, 'variant' => $iconVariant, 'class' => 'in-data-flux-sidebar-collapsed-desktop:not-in-data-flux-sidebar-group-dropdown:hidden size-4!']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_34a7158c581d209f026a927f772730ed')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['icon' => $iconTrailing,'variant' => $iconVariant,'class' => 'in-data-flux-sidebar-collapsed-desktop:not-in-data-flux-sidebar-group-dropdown:hidden size-4!']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _34a7158c581d209f026a927f772730ed($__blaze, $__componentData, ['icon' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__componentData['icon']), 'variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__componentData['variant']), 'class' => 'in-data-flux-sidebar-collapsed-desktop:not-in-data-flux-sidebar-group-dropdown:hidden size-4!'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
        <?php elseif ($iconTrailing): ?>
            <?php echo e($iconTrailing); ?>

        <?php endif; ?>

        <?php if (isset($badge) && $badge !== ''): ?>
            <?php $badgeAttributes = Flux::attributesAfter('badge:', $attributes, ['color' => $badgeColor]); ?>
            <?php if (!function_exists('_c591efa6777842fadbc1031714c981d5')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/navlist/badge.blade.php'); } ?>
<?php if (isset($__slotsc591efa6777842fadbc1031714c981d5)) { $__slotsStackc591efa6777842fadbc1031714c981d5[] = $__slotsc591efa6777842fadbc1031714c981d5; } ?>
<?php if (isset($__datac591efa6777842fadbc1031714c981d5)) { $__dataStackc591efa6777842fadbc1031714c981d5[] = $__datac591efa6777842fadbc1031714c981d5; } ?>
<?php $__datac591efa6777842fadbc1031714c981d5 = ['attributes' => $badgeAttributes,'class' => 'in-data-flux-sidebar-collapsed-desktop:not-in-data-flux-sidebar-group-dropdown:hidden']; ?>
<?php $__slotsc591efa6777842fadbc1031714c981d5 = []; ?>
<?php $__blaze->pushData($__datac591efa6777842fadbc1031714c981d5); ?>
<?php ob_start(); ?><?php echo e($badge); ?><?php $__slotsc591efa6777842fadbc1031714c981d5['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsc591efa6777842fadbc1031714c981d5); ?>
<?php _c591efa6777842fadbc1031714c981d5($__blaze, $__datac591efa6777842fadbc1031714c981d5, $__blaze->mergeAttributes(['attributes' => $__datac591efa6777842fadbc1031714c981d5['attributes'], 'class' => 'in-data-flux-sidebar-collapsed-desktop:not-in-data-flux-sidebar-group-dropdown:hidden']), $__slotsc591efa6777842fadbc1031714c981d5, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackc591efa6777842fadbc1031714c981d5)) { $__slotsc591efa6777842fadbc1031714c981d5 = array_pop($__slotsStackc591efa6777842fadbc1031714c981d5); } ?>
<?php if (! empty($__dataStackc591efa6777842fadbc1031714c981d5)) { $__datac591efa6777842fadbc1031714c981d5 = array_pop($__dataStackc591efa6777842fadbc1031714c981d5); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>
    <?php $__slots6a03bd58fe2d127af2a8a46a84502d8c['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots6a03bd58fe2d127af2a8a46a84502d8c); ?>
<?php _6a03bd58fe2d127af2a8a46a84502d8c($__blaze, $__data6a03bd58fe2d127af2a8a46a84502d8c, $__blaze->mergeAttributes(['attributes' => $__data6a03bd58fe2d127af2a8a46a84502d8c['attributes'], 'data-flux-sidebar-item' => true]), $__slots6a03bd58fe2d127af2a8a46a84502d8c, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack6a03bd58fe2d127af2a8a46a84502d8c)) { $__slots6a03bd58fe2d127af2a8a46a84502d8c = array_pop($__slotsStack6a03bd58fe2d127af2a8a46a84502d8c); } ?>
<?php if (! empty($__dataStack6a03bd58fe2d127af2a8a46a84502d8c)) { $__data6a03bd58fe2d127af2a8a46a84502d8c = array_pop($__dataStack6a03bd58fe2d127af2a8a46a84502d8c); } ?>
<?php $__blaze->popData(); ?>

    <?php if (!function_exists('_2049400abb03a97117f276c8268275c0')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/tooltip/content.blade.php'); } ?>
<?php if (isset($__slots2049400abb03a97117f276c8268275c0)) { $__slotsStack2049400abb03a97117f276c8268275c0[] = $__slots2049400abb03a97117f276c8268275c0; } ?>
<?php if (isset($__data2049400abb03a97117f276c8268275c0)) { $__dataStack2049400abb03a97117f276c8268275c0[] = $__data2049400abb03a97117f276c8268275c0; } ?>
<?php $__data2049400abb03a97117f276c8268275c0 = ['kbd' => $tooltipKbd,'class' => 'not-in-data-flux-sidebar-collapsed-desktop:hidden in-data-flux-sidebar-group-dropdown:hidden cursor-default']; ?>
<?php $__slots2049400abb03a97117f276c8268275c0 = []; ?>
<?php $__blaze->pushData($__data2049400abb03a97117f276c8268275c0); ?>
<?php ob_start(); ?>
        <?php echo e($tooltip); ?>

    <?php $__slots2049400abb03a97117f276c8268275c0['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots2049400abb03a97117f276c8268275c0); ?>
<?php _2049400abb03a97117f276c8268275c0($__blaze, $__data2049400abb03a97117f276c8268275c0, ['kbd' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__data2049400abb03a97117f276c8268275c0['kbd']), 'class' => 'not-in-data-flux-sidebar-collapsed-desktop:hidden in-data-flux-sidebar-group-dropdown:hidden cursor-default'], $__slots2049400abb03a97117f276c8268275c0, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack2049400abb03a97117f276c8268275c0)) { $__slots2049400abb03a97117f276c8268275c0 = array_pop($__slotsStack2049400abb03a97117f276c8268275c0); } ?>
<?php if (! empty($__dataStack2049400abb03a97117f276c8268275c0)) { $__data2049400abb03a97117f276c8268275c0 = array_pop($__dataStack2049400abb03a97117f276c8268275c0); } ?>
<?php $__blaze->popData(); ?>
<?php $__slotsc5b50bfad6b7380ab8c9adb36b6f94d6['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsc5b50bfad6b7380ab8c9adb36b6f94d6); ?>
<?php _c5b50bfad6b7380ab8c9adb36b6f94d6($__blaze, $__datac5b50bfad6b7380ab8c9adb36b6f94d6, ['position' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__datac5b50bfad6b7380ab8c9adb36b6f94d6['position']), 'class' => 'block min-w-0'], $__slotsc5b50bfad6b7380ab8c9adb36b6f94d6, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackc5b50bfad6b7380ab8c9adb36b6f94d6)) { $__slotsc5b50bfad6b7380ab8c9adb36b6f94d6 = array_pop($__slotsStackc5b50bfad6b7380ab8c9adb36b6f94d6); } ?>
<?php if (! empty($__dataStackc5b50bfad6b7380ab8c9adb36b6f94d6)) { $__datac5b50bfad6b7380ab8c9adb36b6f94d6 = array_pop($__dataStackc5b50bfad6b7380ab8c9adb36b6f94d6); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/sidebar/item.blade.php ENDPATH**/ ?>