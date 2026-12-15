<?php # [BlazeVersion]:{v3} ?>
<div class="mx-auto w-full max-w-6xl space-y-6">
    <header class="space-y-1">
        <a href="<?php echo e(route('institute.employers')); ?>" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">← <?php echo e(__('Employers')); ?></a>
        <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-2xl font-semibold tracking-tight text-ink"><?php echo e($employer->company_name); ?></h1>
            <?php if (isset($component)) { $__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.badge','data' => ['tone' => $employer->approval_status === \App\Enums\EmployerApprovalStatus::Approved ? 'ink' : 'subtle']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($employer->approval_status === \App\Enums\EmployerApprovalStatus::Approved ? 'ink' : 'subtle')]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <?php echo e(strtoupper($employer->approval_status->label())); ?>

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
        </div>
        <p class="text-sm text-muted"><?php echo e($employer->user?->name); ?></p>
    </header>

    <section class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-hairline bg-paper px-4 py-3">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Email')); ?></p>
            <p class="mt-1 truncate text-sm text-ink"><?php echo e($employer->user?->email ?: '—'); ?></p>
        </div>
        <div class="rounded-xl border border-hairline bg-paper px-4 py-3">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Phone')); ?></p>
            <p class="mt-1 text-sm text-ink"><?php echo e($employer->phone ?: '—'); ?></p>
        </div>
        <div class="rounded-xl border border-hairline bg-paper px-4 py-3">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Registration')); ?></p>
            <p class="mt-1 text-sm text-ink"><?php echo e($employer->registration_id ?: '—'); ?></p>
        </div>
        <div class="rounded-xl border border-hairline bg-paper px-4 py-3">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Partnership')); ?></p>
            <p class="mt-1 text-sm text-ink"><?php echo e($partnership ? ucfirst($partnership->status->value) : __('No partnership')); ?></p>
        </div>
    </section>

    <section class="space-y-3">
        <h2 class="text-sm font-semibold text-ink"><?php echo e(__('Their vacancies')); ?></h2>
        <div class="overflow-hidden rounded-2xl border border-hairline bg-paper">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $listings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a
                    href="<?php echo e(route('institute.vacancies.show', $encoder->encode($listing->id))); ?>"
                    wire:navigate
                    class="flex items-center justify-between gap-3 border-b border-hairline px-4 py-3 last:border-b-0 hover:bg-subtle"
                >
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-medium text-ink"><?php echo e($listing->title); ?></span>
                        <span class="mt-0.5 block text-xs text-muted">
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
                            <?php echo e($listing->location ?: '—'); ?>

                        </span>
                    </span>
                    <span class="shrink-0 font-mono text-[11px] text-muted"><?php echo e(__(':hired of :places hired', ['hired' => $listing->hiredCount(), 'places' => $listing->positions_to_fill])); ?></span>
                </a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <p class="px-4 py-8 text-center text-sm text-muted"><?php echo e(__('No vacancies from this employer for your institution.')); ?></p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </section>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/institute/employer-show.blade.php ENDPATH**/ ?>