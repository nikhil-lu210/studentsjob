<?php # [BlazeVersion]:{v3} ?>
<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="light">
<head>
    <?php echo $__env->make('partials.head', ['title' => $title ?? __('Student onboarding')], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <style>[x-cloak]{display:none!important}</style>
    <script>
        window.Flux = window.Flux || {};
        window.Flux.appearance = 'light';
    </script>
</head>
<body class="min-h-screen bg-subtle text-ink font-sans antialiased flex flex-col overflow-x-hidden">
    <header class="sticky top-0 z-30 w-full bg-paper/90 backdrop-blur-md border-b border-hairline shadow-soft">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <?php if (isset($component)) { $__componentOriginal6328f0deb07a8bef5ad2cd5691beb925 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.brand','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('brand'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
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
            <div class="flex items-center gap-2 sm:gap-3">
                <span class="hidden sm:inline font-mono text-[11px] uppercase tracking-wider text-muted">
                    <?php echo e(__('Profile setup')); ?>

                </span>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-mono text-ink bg-paper border border-hairline rounded-lg shadow-soft hover:border-ink transition-all"
                    >
                        <?php echo e(\App\Support\Auth\Impersonation::logoutLabel(__('Log out'))); ?>

                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="flex-1 w-full">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
            <?php echo e($slot); ?>

        </div>
    </main>

    <footer class="border-t border-hairline bg-paper">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 font-mono text-[11px] text-muted">
            <span>studentsjob.work // Institute-Verified Career Network</span>
            <span><?php echo e(__('Secure onboarding')); ?></span>
        </div>
    </footer>

    <?php if (isset($component)) { $__componentOriginal8e0233ca3295cb0e08169491a107cf0b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8e0233ca3295cb0e08169491a107cf0b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.portal.toast','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('portal.toast'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8e0233ca3295cb0e08169491a107cf0b)): ?>
<?php $attributes = $__attributesOriginal8e0233ca3295cb0e08169491a107cf0b; ?>
<?php unset($__attributesOriginal8e0233ca3295cb0e08169491a107cf0b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8e0233ca3295cb0e08169491a107cf0b)): ?>
<?php $component = $__componentOriginal8e0233ca3295cb0e08169491a107cf0b; ?>
<?php unset($__componentOriginal8e0233ca3295cb0e08169491a107cf0b); ?>
<?php endif; ?>

    <?php app('livewire')->forceAssetInjection(); ?>
<?php echo app('flux')->scripts(); ?>

</body>
</html>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/layouts/onboarding.blade.php ENDPATH**/ ?>