<?php # [BlazeVersion]:{v3} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'portalLabel' => 'Portal',
    'contextTitle' => null,
    'contextMeta' => null,
    'contextVariant' => 'default',
    'statusLabel' => null,
    'nav' => [],
    'active' => null,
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
    'portalLabel' => 'Portal',
    'contextTitle' => null,
    'contextMeta' => null,
    'contextVariant' => 'default',
    'statusLabel' => null,
    'nav' => [],
    'active' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $contextCardClass = $contextVariant === 'root'
        ? 'p-3.5 rounded-xl bg-ink text-paper border border-ink shadow-soft space-y-2'
        : 'p-3.5 rounded-xl bg-subtle border border-hairline shadow-soft space-y-2';
?>

<aside
    id="sidebar"
    x-bind:class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    aria-label="Primary Sidebar Navigation"
    class="fixed inset-y-0 left-0 z-50 w-72 bg-paper border-r border-hairline shadow-card lg:shadow-none flex flex-col justify-between transform transition-transform duration-200 ease-out"
>
    <div class="flex flex-col flex-1 overflow-y-auto">
        <div class="h-16 px-5 border-b border-hairline flex items-center justify-between shrink-0">
            <?php if (isset($component)) { $__componentOriginal6328f0deb07a8bef5ad2cd5691beb925 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.brand','data' => ['subtitle' => $portalLabel,'size' => 'sm','class' => 'min-w-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('brand'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($portalLabel),'size' => 'sm','class' => 'min-w-0']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925)): ?>
<?php $attributes = $__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925; ?>
<?php unset($__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6328f0deb07a8bef5ad2cd5691beb925)): ?>
<?php $component = $__componentOriginal6328f0deb07a8bef5ad2cd5691beb925; ?>
<?php unset($__componentOriginal6328f0deb07a8bef5ad2cd5691beb925); ?>
<?php endif; ?>
            <button
                type="button"
                @click="sidebarOpen = false"
                aria-label="Close Sidebar"
                class="lg:hidden p-2 rounded-lg border border-hairline text-muted hover:text-ink hover:border-ink transition-colors"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contextTitle || $contextMeta): ?>
            <div class="p-4 border-b border-hairline">
                <div class="<?php echo e($contextCardClass); ?>">
                    <div class="flex items-center justify-between gap-2">
                        <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'font-mono text-[10px] uppercase tracking-wider',
                            'text-white/70' => $contextVariant === 'root',
                            'text-muted' => $contextVariant !== 'root',
                        ]); ?>">
                            <?php echo e(match ($contextVariant) {
                                'root' => 'Master Clearance',
                                'employer' => 'Employer',
                                default => 'Institute Verified',
                            }); ?>

                        </span>
                        <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'inline-flex items-center gap-1.5 font-mono text-[10px] px-2 py-0.5 rounded',
                            'bg-paper text-ink' => $contextVariant === 'root',
                            'bg-ink text-paper' => $contextVariant !== 'root',
                        ]); ?>">
                            <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                'w-1.5 h-1.5 rounded-full',
                                'bg-ink' => $contextVariant === 'root',
                                'bg-paper' => $contextVariant !== 'root',
                            ]); ?>"></span>
                            <?php echo e($statusLabel ?: 'ACTIVE'); ?>

                        </span>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contextTitle): ?>
                        <p class="text-xs font-semibold truncate"><?php echo e($contextTitle); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contextMeta): ?>
                        <p class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'font-mono text-[11px] truncate',
                            'text-white/70' => $contextVariant === 'root',
                            'text-muted' => $contextVariant !== 'root',
                        ]); ?>"><?php echo e($contextMeta); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <nav class="p-3.5 space-y-1.5 flex-1">
            <div class="px-2.5 pb-1 font-mono text-[10px] uppercase tracking-widest text-muted">
                Navigation
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalf076ba7c976229aebdcbf189d2489f5f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf076ba7c976229aebdcbf189d2489f5f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.portal.nav-item','data' => ['item' => $item,'active' => $active]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('portal.nav-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['item' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item),'active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($active)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf076ba7c976229aebdcbf189d2489f5f)): ?>
<?php $attributes = $__attributesOriginalf076ba7c976229aebdcbf189d2489f5f; ?>
<?php unset($__attributesOriginalf076ba7c976229aebdcbf189d2489f5f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf076ba7c976229aebdcbf189d2489f5f)): ?>
<?php $component = $__componentOriginalf076ba7c976229aebdcbf189d2489f5f; ?>
<?php unset($__componentOriginalf076ba7c976229aebdcbf189d2489f5f); ?>
<?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </nav>
    </div>

    <div class="p-4 border-t border-hairline space-y-3">
        <div class="px-1 font-mono text-[10px] text-muted uppercase tracking-wider">Session</div>
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium text-ink border border-hairline hover:border-ink transition-all">
                <span><?php echo e(\App\Support\Auth\Impersonation::logoutLabel()); ?></span>
                <span class="font-mono text-[10px] text-muted">ESC</span>
            </button>
        </form>
    </div>
</aside>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/components/portal/sidebar.blade.php ENDPATH**/ ?>