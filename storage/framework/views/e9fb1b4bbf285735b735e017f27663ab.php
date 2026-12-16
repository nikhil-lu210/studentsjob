<?php # [BlazeVersion]:{v3} ?>
<?php
    $user = auth()->user();
    $title = $title ?? null;
    $portalLabel = $portalLabel ?? 'Portal';
    $breadcrumbPrefix = $breadcrumbPrefix ?? 'PORTAL';
    $breadcrumbParent = $breadcrumbParent ?? 'Overview';
    $breadcrumbChild = $breadcrumbChild ?? 'Dashboard Summary';
    $pill = $pill ?? null;
    $contextTitle = $contextTitle ?? null;
    $contextMeta = $contextMeta ?? null;
    $contextVariant = $contextVariant ?? 'default';
    $nav = $nav ?? [];
    $active = $active ?? null;
?>
<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <?php echo $__env->make('partials.head', ['title' => $title], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <style>[x-cloak]{display:none!important}</style>
</head>
<body
    class="min-h-screen bg-subtle text-ink font-sans antialiased overflow-x-hidden"
    x-data="{ sidebarOpen: false }"
>
    <div
        x-show="sidebarOpen"
        x-cloak
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-black/35 backdrop-blur-[1px] lg:hidden"
    ></div>

    <div class="min-h-screen flex">
        <?php if (isset($component)) { $__componentOriginal2d3df6335a20bad055c2319f151e56c6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2d3df6335a20bad055c2319f151e56c6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.portal.sidebar','data' => ['portalLabel' => $portalLabel,'contextTitle' => $contextTitle,'contextMeta' => $contextMeta,'contextVariant' => $contextVariant,'statusLabel' => $contextVariant === 'employer' ? $pill : null,'nav' => $nav,'active' => $active]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('portal.sidebar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['portal-label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($portalLabel),'context-title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($contextTitle),'context-meta' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($contextMeta),'context-variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($contextVariant),'status-label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($contextVariant === 'employer' ? $pill : null),'nav' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($nav),'active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($active)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2d3df6335a20bad055c2319f151e56c6)): ?>
<?php $attributes = $__attributesOriginal2d3df6335a20bad055c2319f151e56c6; ?>
<?php unset($__attributesOriginal2d3df6335a20bad055c2319f151e56c6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2d3df6335a20bad055c2319f151e56c6)): ?>
<?php $component = $__componentOriginal2d3df6335a20bad055c2319f151e56c6; ?>
<?php unset($__componentOriginal2d3df6335a20bad055c2319f151e56c6); ?>
<?php endif; ?>

        <div class="flex-1 flex flex-col min-w-0 lg:pl-72">
            <?php if (isset($component)) { $__componentOriginale211394f61f79264d26f7414101f5c32 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale211394f61f79264d26f7414101f5c32 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.portal.topbar','data' => ['breadcrumbPrefix' => $breadcrumbPrefix,'breadcrumbParent' => $breadcrumbParent,'breadcrumbChild' => $breadcrumbChild,'pill' => $pill,'userName' => $user?->name,'userEmail' => $user?->email,'userInitials' => $user?->initials() ?? 'U']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('portal.topbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['breadcrumb-prefix' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($breadcrumbPrefix),'breadcrumb-parent' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($breadcrumbParent),'breadcrumb-child' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($breadcrumbChild),'pill' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pill),'user-name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($user?->name),'user-email' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($user?->email),'user-initials' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($user?->initials() ?? 'U')]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale211394f61f79264d26f7414101f5c32)): ?>
<?php $attributes = $__attributesOriginale211394f61f79264d26f7414101f5c32; ?>
<?php unset($__attributesOriginale211394f61f79264d26f7414101f5c32); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale211394f61f79264d26f7414101f5c32)): ?>
<?php $component = $__componentOriginale211394f61f79264d26f7414101f5c32; ?>
<?php unset($__componentOriginale211394f61f79264d26f7414101f5c32); ?>
<?php endif; ?>

            <main class="flex-1 px-4 sm:px-6 py-6">
                <?php echo e($slot); ?>

            </main>
        </div>
    </div>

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

    <?php echo $__env->make('partials.form-enhanced-controls', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/layouts/portal.blade.php ENDPATH**/ ?>