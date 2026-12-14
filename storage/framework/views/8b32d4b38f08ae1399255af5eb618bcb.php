<?php # [BlazeVersion]:{v3} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'heading' => null,
    'subheading' => null,
    'active' => null,
    'wide' => false,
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
    'heading' => null,
    'subheading' => null,
    'active' => null,
    'wide' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $items = [
        ['route' => 'profile.edit', 'label' => __('Profile'), 'key' => 'profile'],
        ['route' => 'security.edit', 'label' => __('Security'), 'key' => 'security'],
        ['route' => 'appearance.edit', 'label' => __('Appearance'), 'key' => 'appearance'],
    ];

    if (auth()->user()?->hasAnyRole(['student', 'alumni'])) {
        array_splice($items, 1, 0, [[
            'route' => 'settings.student-profile',
            'label' => __('Student profile'),
            'key' => 'student-profile',
        ]]);
    }

    $activeKey = $active;
    if ($activeKey === null) {
        $activeKey = match (true) {
            request()->routeIs('profile.edit') => 'profile',
            request()->routeIs('settings.student-profile') => 'student-profile',
            request()->routeIs('security.edit') => 'security',
            request()->routeIs('appearance.edit') => 'appearance',
            default => null,
        };
    }
?>

<div class="mx-auto w-full max-w-5xl space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-ink"><?php echo e(__('Account settings')); ?></h1>
            <p class="mt-1.5 max-w-2xl text-sm text-muted">
                <?php echo e(__('Manage your profile, security, and appearance preferences.')); ?>

            </p>
        </div>
    </div>

    <div class="inline-flex max-w-full gap-1 overflow-x-auto rounded-xl border border-hairline bg-paper p-1 shadow-card">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <?php $current = $activeKey === $item['key']; ?>
            <a
                href="<?php echo e(route($item['route'])); ?>"
                wire:navigate
                <?php if($current): ?> aria-current="page" <?php endif; ?>
                class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                    'shrink-0 rounded-lg px-3.5 py-2 text-sm font-medium transition-colors',
                    'bg-ink text-paper' => $current,
                    'text-muted hover:text-ink' => ! $current,
                ]); ?>"
                <?php if($current): ?>
                    style="background-color: #0a0a0a; color: #ffffff;"
                <?php endif; ?>
            >
                <?php echo e($item['label']); ?>

            </a>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>

    <section class="rounded-2xl border border-hairline bg-paper shadow-card">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($heading || $subheading): ?>
            <div class="border-b border-hairline px-5 py-4 sm:px-6">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($heading): ?>
                    <h2 class="text-base font-semibold tracking-tight text-ink"><?php echo e($heading); ?></h2>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($subheading): ?>
                    <p class="mt-1 text-sm text-muted"><?php echo e($subheading); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="px-5 py-5 sm:px-6 sm:py-6">
            <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['mx-auto w-full', 'max-w-lg' => ! $wide, 'max-w-3xl' => $wide]); ?>">
                <?php echo e($slot); ?>

            </div>
        </div>
    </section>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/components/settings/layout.blade.php ENDPATH**/ ?>