<?php # [BlazeVersion]:{v3} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'compact' => false,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'compact' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $user = auth()->user();
?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user): ?>
    <div <?php echo e($attributes->class('relative')); ?> x-data="{ open: false }" @click.outside="open = false">
        <button
            type="button"
            @click="open = !open"
            class="flex items-center gap-2.5 px-2 py-1.5 rounded-lg border border-hairline bg-paper shadow-soft hover:border-ink transition-all"
            aria-haspopup="menu"
            :aria-expanded="open"
        >
            <div class="w-8 h-8 rounded-lg bg-ink text-paper font-mono text-xs font-semibold flex items-center justify-center shrink-0">
                <?php echo e($user->initials()); ?>

            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (! ($compact)): ?>
                <div class="hidden sm:block text-left min-w-0">
                    <span class="block text-xs font-semibold leading-none text-ink truncate max-w-[140px]"><?php echo e($user->name); ?></span>
                    <span class="block font-mono text-[10px] text-muted mt-1 truncate max-w-[140px]"><?php echo e($user->email); ?></span>
                </div>
                <svg class="hidden sm:block w-3.5 h-3.5 text-muted shrink-0 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </button>

        <div
            x-show="open"
            x-cloak
            x-transition
            class="absolute right-0 mt-2 w-64 bg-paper border border-hairline rounded-xl shadow-dropdown overflow-hidden z-50"
            role="menu"
        >
            <div class="px-4 py-3 border-b border-hairline">
                <p class="text-sm font-semibold text-ink truncate"><?php echo e($user->name); ?></p>
                <p class="font-mono text-[11px] text-muted truncate"><?php echo e($user->email); ?></p>
            </div>
            <a href="<?php echo e(route('dashboard')); ?>" class="block px-4 py-3 text-sm text-ink hover:bg-subtle" role="menuitem">
                Go to dashboard
            </a>
            <a href="<?php echo e(route('profile.edit')); ?>" class="block px-4 py-3 text-sm text-ink hover:bg-subtle" role="menuitem">
                Account settings
            </a>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="w-full text-left px-4 py-3 text-sm text-ink hover:bg-subtle border-t border-hairline" role="menuitem">
                    <?php echo e(\App\Support\Auth\Impersonation::logoutLabel()); ?>

                </button>
            </form>
        </div>
    </div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/components/user-menu.blade.php ENDPATH**/ ?>