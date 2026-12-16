<?php # [BlazeVersion]:{v3} ?>
<div class="mx-auto w-full max-w-6xl space-y-6">
    <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0 space-y-1">
            <a href="<?php echo e(route('institute.vacancies')); ?>" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">← <?php echo e(__('Vacancies')); ?></a>
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-2xl font-semibold tracking-tight text-ink"><?php echo e($listing->title); ?></h1>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->isFilled()): ?>
                    <?php if (isset($component)) { $__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.badge','data' => ['tone' => 'ink']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => 'ink']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(__('Filled')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4)): ?>
<?php $attributes = $__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4; ?>
<?php unset($__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4)): ?>
<?php $component = $__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4; ?>
<?php unset($__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4); ?>
<?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.badge','data' => ['tone' => $listing->lifecycle_status === \App\Enums\JobListingLifecycleStatus::Published ? 'ink' : 'subtle']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($listing->lifecycle_status === \App\Enums\JobListingLifecycleStatus::Published ? 'ink' : 'subtle')]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                    <?php echo e(strtoupper($listing->lifecycle_status->label())); ?>

                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4)): ?>
<?php $attributes = $__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4; ?>
<?php unset($__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4)): ?>
<?php $component = $__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4; ?>
<?php unset($__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4); ?>
<?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showUnregistered): ?>
                    <?php if (isset($component)) { $__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.badge','data' => ['tone' => 'subtle']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => 'subtle']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(__('Not registered in portal')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4)): ?>
<?php $attributes = $__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4; ?>
<?php unset($__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4)): ?>
<?php $component = $__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4; ?>
<?php unset($__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4); ?>
<?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <p class="text-sm text-muted">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->employer): ?>
                    <?php if (isset($component)) { $__componentOriginal53c8ea1bcac87d7ec7770e05eb436303 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.entity-link','data' => ['href' => route('institute.employers.show', $listing->employer)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.entity-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('institute.employers.show', $listing->employer))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e($listing->company_name); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303)): ?>
<?php $attributes = $__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303; ?>
<?php unset($__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal53c8ea1bcac87d7ec7770e05eb436303)): ?>
<?php $component = $__componentOriginal53c8ea1bcac87d7ec7770e05eb436303; ?>
<?php unset($__componentOriginal53c8ea1bcac87d7ec7770e05eb436303); ?>
<?php endif; ?>
                <?php else: ?>
                    <?php echo e($listing->company_name); ?>

                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->location): ?>
                    <span class="opacity-40">·</span> <?php echo e($listing->location); ?>

                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <span class="opacity-40">·</span>
                <?php echo e(__('Posted by :name', ['name' => $listing->creator?->name ?? '—'])); ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->ends_on): ?>
                    <span class="opacity-40">·</span>
                    <?php echo e(__('Closes :date', ['date' => $listing->ends_on->format('d M Y')])); ?>

                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </p>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canEdit): ?>
            <a href="<?php echo e(route('institute.vacancies.edit', $hash)); ?>" wire:navigate class="inline-flex shrink-0 rounded-lg bg-ink px-3.5 py-2.5 font-mono text-xs text-paper"><?php echo e(__('Edit')); ?></a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </header>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->isFilled()): ?>
        <?php if (isset($component)) { $__componentOriginal092d3b18b293b8427eaf10b92a0471e0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal092d3b18b293b8427eaf10b92a0471e0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.job.filled-notice','data' => ['listing' => $listing,'audience' => 'institute']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('job.filled-notice'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['listing' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($listing),'audience' => 'institute']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal092d3b18b293b8427eaf10b92a0471e0)): ?>
<?php $attributes = $__attributesOriginal092d3b18b293b8427eaf10b92a0471e0; ?>
<?php unset($__attributesOriginal092d3b18b293b8427eaf10b92a0471e0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal092d3b18b293b8427eaf10b92a0471e0)): ?>
<?php $component = $__componentOriginal092d3b18b293b8427eaf10b92a0471e0; ?>
<?php unset($__componentOriginal092d3b18b293b8427eaf10b92a0471e0); ?>
<?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        <?php if (isset($component)) { $__componentOriginal01e87901d1d4257641ca1465090a996e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal01e87901d1d4257641ca1465090a996e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.stat','data' => ['label' => __('Applications'),'value' => $stats['applications']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Applications')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['applications'])]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal01e87901d1d4257641ca1465090a996e)): ?>
<?php $attributes = $__attributesOriginal01e87901d1d4257641ca1465090a996e; ?>
<?php unset($__attributesOriginal01e87901d1d4257641ca1465090a996e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal01e87901d1d4257641ca1465090a996e)): ?>
<?php $component = $__componentOriginal01e87901d1d4257641ca1465090a996e; ?>
<?php unset($__componentOriginal01e87901d1d4257641ca1465090a996e); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal01e87901d1d4257641ca1465090a996e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal01e87901d1d4257641ca1465090a996e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.stat','data' => ['label' => __('Viewed'),'value' => $stats['viewed'],'hint' => __('Opened by the employer')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Viewed')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['viewed']),'hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Opened by the employer'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal01e87901d1d4257641ca1465090a996e)): ?>
<?php $attributes = $__attributesOriginal01e87901d1d4257641ca1465090a996e; ?>
<?php unset($__attributesOriginal01e87901d1d4257641ca1465090a996e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal01e87901d1d4257641ca1465090a996e)): ?>
<?php $component = $__componentOriginal01e87901d1d4257641ca1465090a996e; ?>
<?php unset($__componentOriginal01e87901d1d4257641ca1465090a996e); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal01e87901d1d4257641ca1465090a996e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal01e87901d1d4257641ca1465090a996e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.stat','data' => ['label' => __('Shortlisted'),'value' => $stats['shortlisted']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Shortlisted')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['shortlisted'])]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal01e87901d1d4257641ca1465090a996e)): ?>
<?php $attributes = $__attributesOriginal01e87901d1d4257641ca1465090a996e; ?>
<?php unset($__attributesOriginal01e87901d1d4257641ca1465090a996e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal01e87901d1d4257641ca1465090a996e)): ?>
<?php $component = $__componentOriginal01e87901d1d4257641ca1465090a996e; ?>
<?php unset($__componentOriginal01e87901d1d4257641ca1465090a996e); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal01e87901d1d4257641ca1465090a996e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal01e87901d1d4257641ca1465090a996e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.stat','data' => ['label' => __('Offers'),'value' => $stats['offered']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Offers')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['offered'])]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal01e87901d1d4257641ca1465090a996e)): ?>
<?php $attributes = $__attributesOriginal01e87901d1d4257641ca1465090a996e; ?>
<?php unset($__attributesOriginal01e87901d1d4257641ca1465090a996e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal01e87901d1d4257641ca1465090a996e)): ?>
<?php $component = $__componentOriginal01e87901d1d4257641ca1465090a996e; ?>
<?php unset($__componentOriginal01e87901d1d4257641ca1465090a996e); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal01e87901d1d4257641ca1465090a996e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal01e87901d1d4257641ca1465090a996e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.stat','data' => ['label' => __('Accepted'),'value' => $stats['accepted'],'class' => 'col-span-2 sm:col-span-1']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Accepted')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['accepted']),'class' => 'col-span-2 sm:col-span-1']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal01e87901d1d4257641ca1465090a996e)): ?>
<?php $attributes = $__attributesOriginal01e87901d1d4257641ca1465090a996e; ?>
<?php unset($__attributesOriginal01e87901d1d4257641ca1465090a996e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal01e87901d1d4257641ca1465090a996e)): ?>
<?php $component = $__componentOriginal01e87901d1d4257641ca1465090a996e; ?>
<?php unset($__componentOriginal01e87901d1d4257641ca1465090a996e); ?>
<?php endif; ?>
    </div>

    <section class="rounded-2xl border border-hairline bg-paper px-5 py-4 text-sm text-muted">
        <p>
            <?php if (isset($component)) { $__componentOriginal37c09844b1b1544516d2964e12b2dac2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal37c09844b1b1544516d2964e12b2dac2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.job.facts','data' => ['listing' => $listing]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('job.facts'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['listing' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($listing)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal37c09844b1b1544516d2964e12b2dac2)): ?>
<?php $attributes = $__attributesOriginal37c09844b1b1544516d2964e12b2dac2; ?>
<?php unset($__attributesOriginal37c09844b1b1544516d2964e12b2dac2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal37c09844b1b1544516d2964e12b2dac2)): ?>
<?php $component = $__componentOriginal37c09844b1b1544516d2964e12b2dac2; ?>
<?php unset($__componentOriginal37c09844b1b1544516d2964e12b2dac2); ?>
<?php endif; ?>
            <span class="opacity-40">·</span>
            <?php echo e($listing->sector?->name ?? __('No sector')); ?>

            <span class="opacity-40">·</span>
            <?php echo e(__(':hired of :places hired', ['hired' => $listing->hiredCount(), 'places' => $listing->positions_to_fill])); ?>

            <span class="opacity-40">·</span>
            <?php echo e($listing->work_starts_at ? \Illuminate\Support\Str::substr((string) $listing->work_starts_at, 0, 5) : '—'); ?>

            –
            <?php echo e($listing->work_ends_at ? \Illuminate\Support\Str::substr((string) $listing->work_ends_at, 0, 5) : '—'); ?>

        </p>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->description): ?>
            <p class="mt-3 whitespace-pre-wrap leading-relaxed text-ink"><?php echo e($listing->description); ?></p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </section>

    <section class="space-y-3">
        <h2 class="text-sm font-semibold text-ink"><?php echo e(__('Applications')); ?></h2>

        <?php if (isset($component)) { $__componentOriginal411237e6c56bc20b5d281130292e3852 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal411237e6c56bc20b5d281130292e3852 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table','data' => ['class' => 'w-full','paginator' => $applications,'searchPlaceholder' => __('Search student name or email'),'emptyTitle' => __('No applications yet'),'emptyDescription' => __('Students who apply to this vacancy will appear here.')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-full','paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($applications),'search-placeholder' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Search student name or email')),'empty-title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('No applications yet')),'empty-description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Students who apply to this vacancy will appear here.'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

             <?php $__env->slot('filters', null, []); ?> 
                <div class="inline-flex max-w-full flex-wrap rounded-lg border border-hairline bg-paper p-0.5">
                    <button
                        type="button"
                        wire:click="$set('filter', 'all')"
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'rounded-md px-2.5 py-1.5 font-mono text-[10px] transition-colors',
                            'bg-ink text-paper' => $filter === 'all',
                            'text-muted hover:text-ink' => $filter !== 'all',
                        ]); ?>"
                    ><?php echo e(__('All')); ?></button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <button
                            type="button"
                            wire:click="$set('filter', '<?php echo e($status->value); ?>')"
                            class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                'rounded-md px-2.5 py-1.5 font-mono text-[10px] transition-colors',
                                'bg-ink text-paper' => $filter === $status->value,
                                'text-muted hover:text-ink' => $filter !== $status->value,
                            ]); ?>"
                        ><?php echo e(strtoupper($status->label())); ?></button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
             <?php $__env->endSlot(); ?>

             <?php $__env->slot('head', null, []); ?> 
                <?php if (isset($component)) { $__componentOriginalbb1ee756d1df50961f9a8340a2e875e7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb1ee756d1df50961f9a8340a2e875e7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-th','data' => ['width' => '28%']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['width' => '28%']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(__('Student')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb1ee756d1df50961f9a8340a2e875e7)): ?>
<?php $attributes = $__attributesOriginalbb1ee756d1df50961f9a8340a2e875e7; ?>
<?php unset($__attributesOriginalbb1ee756d1df50961f9a8340a2e875e7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb1ee756d1df50961f9a8340a2e875e7)): ?>
<?php $component = $__componentOriginalbb1ee756d1df50961f9a8340a2e875e7; ?>
<?php unset($__componentOriginalbb1ee756d1df50961f9a8340a2e875e7); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalbb1ee756d1df50961f9a8340a2e875e7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb1ee756d1df50961f9a8340a2e875e7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-th','data' => ['width' => '16%']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['width' => '16%']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(__('Status')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb1ee756d1df50961f9a8340a2e875e7)): ?>
<?php $attributes = $__attributesOriginalbb1ee756d1df50961f9a8340a2e875e7; ?>
<?php unset($__attributesOriginalbb1ee756d1df50961f9a8340a2e875e7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb1ee756d1df50961f9a8340a2e875e7)): ?>
<?php $component = $__componentOriginalbb1ee756d1df50961f9a8340a2e875e7; ?>
<?php unset($__componentOriginalbb1ee756d1df50961f9a8340a2e875e7); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalbb1ee756d1df50961f9a8340a2e875e7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb1ee756d1df50961f9a8340a2e875e7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-th','data' => ['width' => '16%']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['width' => '16%']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(__('Applied')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb1ee756d1df50961f9a8340a2e875e7)): ?>
<?php $attributes = $__attributesOriginalbb1ee756d1df50961f9a8340a2e875e7; ?>
<?php unset($__attributesOriginalbb1ee756d1df50961f9a8340a2e875e7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb1ee756d1df50961f9a8340a2e875e7)): ?>
<?php $component = $__componentOriginalbb1ee756d1df50961f9a8340a2e875e7; ?>
<?php unset($__componentOriginalbb1ee756d1df50961f9a8340a2e875e7); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalbb1ee756d1df50961f9a8340a2e875e7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb1ee756d1df50961f9a8340a2e875e7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-th','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(__('Note')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb1ee756d1df50961f9a8340a2e875e7)): ?>
<?php $attributes = $__attributesOriginalbb1ee756d1df50961f9a8340a2e875e7; ?>
<?php unset($__attributesOriginalbb1ee756d1df50961f9a8340a2e875e7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb1ee756d1df50961f9a8340a2e875e7)): ?>
<?php $component = $__componentOriginalbb1ee756d1df50961f9a8340a2e875e7; ?>
<?php unset($__componentOriginalbb1ee756d1df50961f9a8340a2e875e7); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalbb1ee756d1df50961f9a8340a2e875e7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb1ee756d1df50961f9a8340a2e875e7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-th','data' => ['width' => '10%']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['width' => '10%']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb1ee756d1df50961f9a8340a2e875e7)): ?>
<?php $attributes = $__attributesOriginalbb1ee756d1df50961f9a8340a2e875e7; ?>
<?php unset($__attributesOriginalbb1ee756d1df50961f9a8340a2e875e7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb1ee756d1df50961f9a8340a2e875e7)): ?>
<?php $component = $__componentOriginalbb1ee756d1df50961f9a8340a2e875e7; ?>
<?php unset($__componentOriginalbb1ee756d1df50961f9a8340a2e875e7); ?>
<?php endif; ?>
             <?php $__env->endSlot(); ?>

             <?php $__env->slot('body', null, []); ?> 
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php
                        $statusTone = match ($application->status) {
                            \App\Enums\ApplicationStatus::Accepted,
                            \App\Enums\ApplicationStatus::Offered => 'ink',
                            \App\Enums\ApplicationStatus::Shortlisted,
                            \App\Enums\ApplicationStatus::Viewed => 'default',
                            default => 'subtle',
                        };
                    ?>
                    <tr class="transition-colors hover:bg-subtle/80" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'vacancy-app-'.e($application->id).''; ?>wire:key="vacancy-app-<?php echo e($application->id); ?>">
                        <?php if (isset($component)) { $__componentOriginal948170e4c4bdebcc566c30e721786f29 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal948170e4c4bdebcc566c30e721786f29 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-td','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($application->studentProfile): ?>
                                <?php if (isset($component)) { $__componentOriginal53c8ea1bcac87d7ec7770e05eb436303 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.entity-link','data' => ['href' => route('institute.students.show', $application->studentProfile),'class' => 'font-medium']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.entity-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('institute.students.show', $application->studentProfile)),'class' => 'font-medium']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e($application->studentProfile->user?->name ?? '—'); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303)): ?>
<?php $attributes = $__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303; ?>
<?php unset($__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal53c8ea1bcac87d7ec7770e05eb436303)): ?>
<?php $component = $__componentOriginal53c8ea1bcac87d7ec7770e05eb436303; ?>
<?php unset($__componentOriginal53c8ea1bcac87d7ec7770e05eb436303); ?>
<?php endif; ?>
                            <?php else: ?>
                                <p class="font-medium text-ink">—</p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <p class="mt-0.5 truncate text-xs text-muted"><?php echo e($application->studentProfile?->user?->email); ?></p>
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal948170e4c4bdebcc566c30e721786f29)): ?>
<?php $attributes = $__attributesOriginal948170e4c4bdebcc566c30e721786f29; ?>
<?php unset($__attributesOriginal948170e4c4bdebcc566c30e721786f29); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal948170e4c4bdebcc566c30e721786f29)): ?>
<?php $component = $__componentOriginal948170e4c4bdebcc566c30e721786f29; ?>
<?php unset($__componentOriginal948170e4c4bdebcc566c30e721786f29); ?>
<?php endif; ?>
                        <?php if (isset($component)) { $__componentOriginal948170e4c4bdebcc566c30e721786f29 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal948170e4c4bdebcc566c30e721786f29 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-td','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                            <?php if (isset($component)) { $__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.badge','data' => ['tone' => $statusTone]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($statusTone)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(strtoupper($application->status->label())); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4)): ?>
<?php $attributes = $__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4; ?>
<?php unset($__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4)): ?>
<?php $component = $__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4; ?>
<?php unset($__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4); ?>
<?php endif; ?>
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal948170e4c4bdebcc566c30e721786f29)): ?>
<?php $attributes = $__attributesOriginal948170e4c4bdebcc566c30e721786f29; ?>
<?php unset($__attributesOriginal948170e4c4bdebcc566c30e721786f29); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal948170e4c4bdebcc566c30e721786f29)): ?>
<?php $component = $__componentOriginal948170e4c4bdebcc566c30e721786f29; ?>
<?php unset($__componentOriginal948170e4c4bdebcc566c30e721786f29); ?>
<?php endif; ?>
                        <?php if (isset($component)) { $__componentOriginal948170e4c4bdebcc566c30e721786f29 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal948170e4c4bdebcc566c30e721786f29 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-td','data' => ['muted' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['muted' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                            <span class="font-mono text-xs"><?php echo e($application->created_at?->timezone(config('app.business_timezone'))->format('d M Y, H:i') ?? '—'); ?></span>
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal948170e4c4bdebcc566c30e721786f29)): ?>
<?php $attributes = $__attributesOriginal948170e4c4bdebcc566c30e721786f29; ?>
<?php unset($__attributesOriginal948170e4c4bdebcc566c30e721786f29); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal948170e4c4bdebcc566c30e721786f29)): ?>
<?php $component = $__componentOriginal948170e4c4bdebcc566c30e721786f29; ?>
<?php unset($__componentOriginal948170e4c4bdebcc566c30e721786f29); ?>
<?php endif; ?>
                        <?php if (isset($component)) { $__componentOriginal948170e4c4bdebcc566c30e721786f29 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal948170e4c4bdebcc566c30e721786f29 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-td','data' => ['muted' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['muted' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                            <p class="line-clamp-2 text-xs"><?php echo e($application->note ?: '—'); ?></p>
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal948170e4c4bdebcc566c30e721786f29)): ?>
<?php $attributes = $__attributesOriginal948170e4c4bdebcc566c30e721786f29; ?>
<?php unset($__attributesOriginal948170e4c4bdebcc566c30e721786f29); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal948170e4c4bdebcc566c30e721786f29)): ?>
<?php $component = $__componentOriginal948170e4c4bdebcc566c30e721786f29; ?>
<?php unset($__componentOriginal948170e4c4bdebcc566c30e721786f29); ?>
<?php endif; ?>
                        <?php if (isset($component)) { $__componentOriginal948170e4c4bdebcc566c30e721786f29 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal948170e4c4bdebcc566c30e721786f29 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-td','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                            <button type="button" wire:click="openApplication(<?php echo e($application->id); ?>)" class="font-mono text-[11px] text-ink underline underline-offset-4">
                                <?php echo e(__('Review')); ?>

                            </button>
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal948170e4c4bdebcc566c30e721786f29)): ?>
<?php $attributes = $__attributesOriginal948170e4c4bdebcc566c30e721786f29; ?>
<?php unset($__attributesOriginal948170e4c4bdebcc566c30e721786f29); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal948170e4c4bdebcc566c30e721786f29)): ?>
<?php $component = $__componentOriginal948170e4c4bdebcc566c30e721786f29; ?>
<?php unset($__componentOriginal948170e4c4bdebcc566c30e721786f29); ?>
<?php endif; ?>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
             <?php $__env->endSlot(); ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal411237e6c56bc20b5d281130292e3852)): ?>
<?php $attributes = $__attributesOriginal411237e6c56bc20b5d281130292e3852; ?>
<?php unset($__attributesOriginal411237e6c56bc20b5d281130292e3852); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal411237e6c56bc20b5d281130292e3852)): ?>
<?php $component = $__componentOriginal411237e6c56bc20b5d281130292e3852; ?>
<?php unset($__componentOriginal411237e6c56bc20b5d281130292e3852); ?>
<?php endif; ?>
    </section>

    <?php if (isset($component)) { $__componentOriginalfb374896f155a1b6a452d964f82f103f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfb374896f155a1b6a452d964f82f103f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.portal.drawer','data' => ['wire:model' => 'drawerOpen','title' => ''.e(__('Application')).'','width' => 'max-w-lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('portal.drawer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model' => 'drawerOpen','title' => ''.e(__('Application')).'','width' => 'max-w-lg']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selected): ?>
            <?php if (isset($component)) { $__componentOriginal1e1715ce5301b79cb6c786f6c7f0b232 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1e1715ce5301b79cb6c786f6c7f0b232 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.application.review-panel','data' => ['selected' => $selected,'brief' => $brief,'officeCanAct' => $officeCanAct,'rejectTemplate' => $rejectTemplate,'offerStartsOn' => $offerStartsOn,'rejectTemplates' => $rejectTemplates]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('application.review-panel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['selected' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($selected),'brief' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($brief),'office-can-act' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($officeCanAct),'reject-template' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($rejectTemplate),'offer-starts-on' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($offerStartsOn),'reject-templates' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($rejectTemplates)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1e1715ce5301b79cb6c786f6c7f0b232)): ?>
<?php $attributes = $__attributesOriginal1e1715ce5301b79cb6c786f6c7f0b232; ?>
<?php unset($__attributesOriginal1e1715ce5301b79cb6c786f6c7f0b232); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1e1715ce5301b79cb6c786f6c7f0b232)): ?>
<?php $component = $__componentOriginal1e1715ce5301b79cb6c786f6c7f0b232; ?>
<?php unset($__componentOriginal1e1715ce5301b79cb6c786f6c7f0b232); ?>
<?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfb374896f155a1b6a452d964f82f103f)): ?>
<?php $attributes = $__attributesOriginalfb374896f155a1b6a452d964f82f103f; ?>
<?php unset($__attributesOriginalfb374896f155a1b6a452d964f82f103f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfb374896f155a1b6a452d964f82f103f)): ?>
<?php $component = $__componentOriginalfb374896f155a1b6a452d964f82f103f; ?>
<?php unset($__componentOriginalfb374896f155a1b6a452d964f82f103f); ?>
<?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/institute/vacancy-show.blade.php ENDPATH**/ ?>