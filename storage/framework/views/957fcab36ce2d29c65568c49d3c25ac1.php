<?php # [BlazeVersion]:{v3} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'breadcrumbPrefix' => 'PORTAL',
    'breadcrumbParent' => 'Overview',
    'breadcrumbChild' => 'Dashboard Summary',
    'pill' => null,
    'userName' => null,
    'userEmail' => null,
    'userInitials' => 'U',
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
    'breadcrumbPrefix' => 'PORTAL',
    'breadcrumbParent' => 'Overview',
    'breadcrumbChild' => 'Dashboard Summary',
    'pill' => null,
    'userName' => null,
    'userEmail' => null,
    'userInitials' => 'U',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<header class="sticky top-0 z-30 bg-paper/95 backdrop-blur-md border-b border-hairline shadow-soft">
    <div class="h-16 px-4 sm:px-6 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <button
                type="button"
                class="lg:hidden p-2.5 rounded-lg border border-hairline bg-paper shadow-soft text-ink"
                @click="sidebarOpen = true"
                aria-label="Open Sidebar"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>

            <div class="min-w-0">
                <div class="font-mono text-[10px] uppercase tracking-widest text-muted"><?php echo e($breadcrumbPrefix); ?></div>
                <div class="flex items-center gap-2 min-w-0">
                    <span class="font-medium text-ink truncate"><?php echo e($breadcrumbParent); ?></span>
                    <span class="text-hairline hidden sm:inline">/</span>
                    <span class="font-mono text-xs text-muted hidden md:inline truncate"><?php echo e($breadcrumbChild); ?></span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2 sm:gap-3">
            <?php
                $searchUser = auth()->user();
                $searchAction = match (true) {
                    $searchUser?->hasRole('superadmin') => route('admin.students'),
                    $searchUser?->hasRole('institute') => route('institute.students'),
                    $searchUser?->hasRole('employer') && $searchUser->employer?->isApproved() => route('employer.jobs'),
                    $searchUser?->hasAnyRole(['student', 'alumni']) => route('student.jobs'),
                    default => null,
                };
            ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($searchAction): ?>
                <form method="GET" action="<?php echo e($searchAction); ?>" class="hidden md:block">
                    <input
                        type="search"
                        name="search"
                        placeholder="<?php echo e(__('Search…')); ?>"
                        class="w-56 lg:w-72 h-10 rounded-lg border border-hairline bg-paper px-3 text-sm shadow-soft focus:outline-none focus:border-ink"
                    />
                </form>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pill): ?>
                <span class="hidden sm:inline-flex font-mono text-[10px] px-2.5 py-1 rounded-lg border border-hairline bg-subtle text-ink">
                    <?php echo e($pill); ?>

                </span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('portal.notification-menu', []);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-2942041412-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>

            <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                <button type="button" class="flex items-center gap-2 px-2 py-1.5 rounded-lg border border-hairline bg-paper shadow-soft" @click="open = !open">
                    <div class="w-7 h-7 rounded-lg bg-ink text-paper font-mono text-xs font-semibold flex items-center justify-center">
                        <?php echo e($userInitials); ?>

                    </div>
                    <div class="hidden sm:block text-left min-w-0">
                        <span class="block text-xs font-semibold leading-none text-ink truncate max-w-[120px]"><?php echo e($userName); ?></span>
                    </div>
                </button>
                <div x-show="open" x-cloak class="absolute right-0 mt-2 w-64 bg-paper border border-hairline rounded-xl shadow-dropdown overflow-hidden">
                    <div class="px-4 py-3 border-b border-hairline">
                        <p class="text-sm font-semibold text-ink"><?php echo e($userName); ?></p>
                        <p class="font-mono text-[11px] text-muted truncate"><?php echo e($userEmail); ?></p>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()?->hasAnyRole(['student', 'alumni'])): ?>
                        <a href="<?php echo e(route('settings.student-profile')); ?>" wire:navigate class="block px-4 py-3 text-sm hover:bg-subtle"><?php echo e(__('My profile')); ?></a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <a href="<?php echo e(route('profile.edit')); ?>" wire:navigate class="block px-4 py-3 text-sm hover:bg-subtle">Account settings</a>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full text-left px-4 py-3 text-sm hover:bg-subtle border-t border-hairline"><?php echo e(\App\Support\Auth\Impersonation::logoutLabel()); ?></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/components/portal/topbar.blade.php ENDPATH**/ ?>