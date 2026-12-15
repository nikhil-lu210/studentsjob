<?php # [BlazeVersion]:{v3} ?>
<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-ink"><?php echo e(__('Vacancies')); ?></h1>
            <p class="mt-1.5 max-w-2xl text-sm text-muted"><?php echo e(__('Roles you have posted. Open a job to review who applied, or pause it when you are no longer hiring.')); ?></p>
        </div>
        <a
            href="<?php echo e(route('employer.jobs.create')); ?>"
            wire:navigate
            class="inline-flex shrink-0 items-center justify-center rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper shadow-soft transition-opacity hover:opacity-90"
        >
            <?php echo e(__('Post a job')); ?>

        </a>
    </div>

    <?php if (isset($component)) { $__componentOriginal411237e6c56bc20b5d281130292e3852 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal411237e6c56bc20b5d281130292e3852 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table','data' => ['class' => 'w-full','paginator' => $listings,'searchPlaceholder' => __('Search title, location, company…'),'emptyTitle' => __('No vacancies in this tab'),'emptyDescription' => __('Try another status filter, clear search, or post a job.')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-full','paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($listings),'search-placeholder' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Search title, location, company…')),'empty-title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('No vacancies in this tab')),'empty-description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Try another status filter, clear search, or post a job.'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

         <?php $__env->slot('filters', null, []); ?> 
            <div class="inline-flex flex-wrap rounded-lg border border-hairline bg-paper p-0.5">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                    'all' => __('All'),
                    'draft' => __('Draft'),
                    'published' => __('Active'),
                    'paused' => __('Paused'),
                    'closed' => __('Closed'),
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <button
                        type="button"
                        wire:click="$set('filter', '<?php echo e($key); ?>')"
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'rounded-md px-3 py-1.5 font-mono text-[11px] transition-colors',
                            'bg-ink text-paper' => $filter === $key,
                            'text-muted hover:text-ink' => $filter !== $key,
                        ]); ?>"
                    ><?php echo e($label); ?></button>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
         <?php $__env->endSlot(); ?>

         <?php $__env->slot('emptyAction', null, []); ?> 
            <a href="<?php echo e(route('employer.jobs.create')); ?>" wire:navigate class="inline-flex rounded-lg bg-ink px-3.5 py-2 font-mono text-[11px] text-paper">
                <?php echo e(__('Post a job')); ?>

            </a>
         <?php $__env->endSlot(); ?>

         <?php $__env->slot('head', null, []); ?> 
            <?php if (isset($component)) { $__componentOriginalbb1ee756d1df50961f9a8340a2e875e7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb1ee756d1df50961f9a8340a2e875e7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-th','data' => ['width' => '36%']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['width' => '36%']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(__('Job')); ?> <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-th','data' => ['width' => '14%']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['width' => '14%']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(__('Applications')); ?> <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-th','data' => ['width' => '14%']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['width' => '14%']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-th','data' => ['width' => '14%']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['width' => '14%']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(__('Deadline')); ?> <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-th','data' => ['align' => 'right','width' => '22%']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'right','width' => '22%']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(__('Actions')); ?> <?php echo $__env->renderComponent(); ?>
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
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $listings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php $hash = $encoder->encode($listing->id); ?>
                <tr class="transition-colors hover:bg-subtle" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'employer-job-'.e($listing->id).''; ?>wire:key="employer-job-<?php echo e($listing->id); ?>">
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

                        <div class="min-w-0 pr-2">
                            <?php if (isset($component)) { $__componentOriginal53c8ea1bcac87d7ec7770e05eb436303 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.entity-link','data' => ['href' => route('employer.jobs.show', $hash),'class' => 'block truncate font-medium']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.entity-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('employer.jobs.show', $hash)),'class' => 'block truncate font-medium']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e($listing->title); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303)): ?>
<?php $attributes = $__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303; ?>
<?php unset($__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal53c8ea1bcac87d7ec7770e05eb436303)): ?>
<?php $component = $__componentOriginal53c8ea1bcac87d7ec7770e05eb436303; ?>
<?php unset($__componentOriginal53c8ea1bcac87d7ec7770e05eb436303); ?>
<?php endif; ?>
                            <p class="mt-0.5 truncate text-xs text-muted">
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

                                <span class="opacity-40">·</span>
                                <?php echo e(__(':hired of :places hired', ['hired' => $listing->hiredCount(), 'places' => $listing->positions_to_fill])); ?>

                            </p>
                        </div>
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

                        <button
                            type="button"
                            wire:click="openApplicationStats(<?php echo e($listing->id); ?>)"
                            class="inline-flex items-center justify-center rounded-md border border-hairline bg-paper px-2 py-0.5 font-mono text-xs text-ink transition-colors hover:border-ink"
                            style="min-width: 2rem"
                            aria-label="<?php echo e(__('Application stats for :name', ['name' => $listing->title])); ?>"
                        ><?php echo e((int) ($listing->applications_count ?? 0)); ?></button>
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

                        <span class="font-mono text-xs"><?php echo e($listing->ends_on?->format('d M Y') ?? '—'); ?></span>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-td','data' => ['align' => 'right']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'right']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                        <div class="inline-flex flex-nowrap items-center justify-end gap-1">
                            <?php if (isset($component)) { $__componentOriginalad8900b65d3b5b6fd7d8578b1465735c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-action','data' => ['as' => 'a','href' => route('employer.jobs.show', $hash),'wire:navigate' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-action'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['as' => 'a','href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('employer.jobs.show', $hash)),'wire:navigate' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(__('View')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c)): ?>
<?php $attributes = $__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c; ?>
<?php unset($__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalad8900b65d3b5b6fd7d8578b1465735c)): ?>
<?php $component = $__componentOriginalad8900b65d3b5b6fd7d8578b1465735c; ?>
<?php unset($__componentOriginalad8900b65d3b5b6fd7d8578b1465735c); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginalad8900b65d3b5b6fd7d8578b1465735c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-action','data' => ['as' => 'a','href' => route('employer.jobs.edit', $hash),'wire:navigate' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-action'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['as' => 'a','href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('employer.jobs.edit', $hash)),'wire:navigate' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(__('Edit')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c)): ?>
<?php $attributes = $__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c; ?>
<?php unset($__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalad8900b65d3b5b6fd7d8578b1465735c)): ?>
<?php $component = $__componentOriginalad8900b65d3b5b6fd7d8578b1465735c; ?>
<?php unset($__componentOriginalad8900b65d3b5b6fd7d8578b1465735c); ?>
<?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->lifecycle_status !== \App\Enums\JobListingLifecycleStatus::Published && $listing->lifecycle_status !== \App\Enums\JobListingLifecycleStatus::Closed): ?>
                                <?php if (isset($component)) { $__componentOriginalad8900b65d3b5b6fd7d8578b1465735c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-action','data' => ['tone' => 'primary','wire:click' => 'publish(\''.e($hash).'\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-action'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => 'primary','wire:click' => 'publish(\''.e($hash).'\')']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(__('Publish')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c)): ?>
<?php $attributes = $__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c; ?>
<?php unset($__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalad8900b65d3b5b6fd7d8578b1465735c)): ?>
<?php $component = $__componentOriginalad8900b65d3b5b6fd7d8578b1465735c; ?>
<?php unset($__componentOriginalad8900b65d3b5b6fd7d8578b1465735c); ?>
<?php endif; ?>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->lifecycle_status === \App\Enums\JobListingLifecycleStatus::Published): ?>
                                <?php if (isset($component)) { $__componentOriginalad8900b65d3b5b6fd7d8578b1465735c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-action','data' => ['wire:click' => 'pause(\''.e($hash).'\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-action'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'pause(\''.e($hash).'\')']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(__('Pause')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c)): ?>
<?php $attributes = $__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c; ?>
<?php unset($__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalad8900b65d3b5b6fd7d8578b1465735c)): ?>
<?php $component = $__componentOriginalad8900b65d3b5b6fd7d8578b1465735c; ?>
<?php unset($__componentOriginalad8900b65d3b5b6fd7d8578b1465735c); ?>
<?php endif; ?>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->lifecycle_status !== \App\Enums\JobListingLifecycleStatus::Closed): ?>
                                <?php if (isset($component)) { $__componentOriginalad8900b65d3b5b6fd7d8578b1465735c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-action','data' => ['wire:click' => 'close(\''.e($hash).'\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-action'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'close(\''.e($hash).'\')']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(__('Close')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c)): ?>
<?php $attributes = $__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c; ?>
<?php unset($__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalad8900b65d3b5b6fd7d8578b1465735c)): ?>
<?php $component = $__componentOriginalad8900b65d3b5b6fd7d8578b1465735c; ?>
<?php unset($__componentOriginalad8900b65d3b5b6fd7d8578b1465735c); ?>
<?php endif; ?>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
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

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicationStats): ?>
        <?php if (isset($component)) { $__componentOriginald2dd5680f95acb63f2bf356a716472a8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald2dd5680f95acb63f2bf356a716472a8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.portal.modal','data' => ['wire:model' => 'statsOpen','title' => $applicationStats['name'],'maxWidth' => 'max-w-xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('portal.modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model' => 'statsOpen','title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($applicationStats['name']),'maxWidth' => 'max-w-xl']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <p class="text-sm text-muted"><?php echo e($applicationStats['intro']); ?></p>
            <div class="mt-4 grid gap-3" style="grid-template-columns: repeat(4, minmax(0, 1fr))">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $applicationStats['counts']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <button type="button" wire:click="openApplicationList('<?php echo e($item['key']); ?>')" class="rounded-xl border border-hairline px-3 py-3 text-left transition-colors hover:border-ink">
                        <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e($item['label']); ?></p>
                        <p class="mt-1 text-xl font-semibold text-ink"><?php echo e($item['value']); ?></p>
                    </button>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
            <div class="mt-5 space-y-5 border-t border-hairline pt-4">
                <div>
                    <h3 class="text-sm font-semibold text-ink"><?php echo e(__('Working now')); ?></h3>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicationStats['current'] === []): ?>
                        <p class="mt-2 text-sm text-muted"><?php echo e(__('No one is working in this role right now.')); ?></p>
                    <?php else: ?>
                        <ul class="mt-3 space-y-3">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $applicationStats['current']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $placement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li class="rounded-xl border border-hairline px-3 py-3">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($placement['profileUrl']): ?>
                                        <a href="<?php echo e($placement['profileUrl']); ?>" wire:navigate class="text-sm font-medium text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink"><?php echo e($placement['name']); ?></a>
                                    <?php else: ?>
                                        <p class="text-sm font-medium text-ink"><?php echo e($placement['name']); ?></p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <p class="mt-0.5 text-xs text-muted"><?php echo e($placement['detail']); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($placement['when']): ?> · <?php echo e(__('Joined :date', ['date' => $placement['when']])); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></p>
                                </li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </ul>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicationStats['upcoming'] !== []): ?>
                    <div>
                        <h3 class="text-sm font-semibold text-ink"><?php echo e(__('Starting soon')); ?></h3>
                        <ul class="mt-3 space-y-3">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $applicationStats['upcoming']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $placement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li class="rounded-xl border border-hairline px-3 py-3">
                                    <p class="text-sm font-medium text-ink"><?php echo e($placement['name']); ?></p>
                                    <p class="mt-0.5 text-xs text-muted"><?php echo e(__('Starts :date', ['date' => $placement['when']])); ?></p>
                                </li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </ul>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald2dd5680f95acb63f2bf356a716472a8)): ?>
<?php $attributes = $__attributesOriginald2dd5680f95acb63f2bf356a716472a8; ?>
<?php unset($__attributesOriginald2dd5680f95acb63f2bf356a716472a8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald2dd5680f95acb63f2bf356a716472a8)): ?>
<?php $component = $__componentOriginald2dd5680f95acb63f2bf356a716472a8; ?>
<?php unset($__componentOriginald2dd5680f95acb63f2bf356a716472a8); ?>
<?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicationList): ?>
        <?php if (isset($component)) { $__componentOriginald2dd5680f95acb63f2bf356a716472a8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald2dd5680f95acb63f2bf356a716472a8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.portal.modal','data' => ['wire:model' => 'listOpen','title' => $applicationList['title'],'maxWidth' => 'max-w-xl','layer' => 'top']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('portal.modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model' => 'listOpen','title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($applicationList['title']),'maxWidth' => 'max-w-xl','layer' => 'top']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($applicationList['rows'] === []): ?>
                <p class="text-sm text-muted"><?php echo e(__('No applications in this group.')); ?></p>
            <?php else: ?>
                <ul class="divide-y divide-hairline">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $applicationList['rows']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <li class="flex items-start gap-3 py-3">
                            <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-ink font-mono text-xs text-paper"><?php echo e($row['initials']); ?></span>
                            <div class="min-w-0 flex-1">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($row['profileUrl']): ?>
                                    <a href="<?php echo e($row['profileUrl']); ?>" wire:navigate class="block truncate text-sm font-medium text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink"><?php echo e($row['name']); ?></a>
                                <?php else: ?>
                                    <p class="truncate text-sm font-medium text-ink"><?php echo e($row['name']); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($row['institution']): ?>
                                    <p class="mt-0.5 truncate text-sm text-ink">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($row['institutionUrl']): ?>
                                            <a href="<?php echo e($row['institutionUrl']); ?>" wire:navigate class="underline decoration-hairline underline-offset-2 hover:decoration-ink"><?php echo e($row['institution']); ?></a>
                                        <?php else: ?>
                                            <?php echo e($row['institution']); ?>

                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <p class="mt-0.5 text-xs text-muted">
                                    <?php echo e($row['programme']); ?>

                                    <span class="opacity-40">·</span>
                                    <?php echo e($row['semester']); ?>

                                </p>
                                <p class="mt-0.5 font-mono text-[11px] text-ink"><?php echo e($row['hours']); ?></p>
                            </div>
                            <p class="shrink-0 font-mono text-xs text-muted"><?php echo e($row['appliedAt']); ?></p>
                        </li>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </ul>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald2dd5680f95acb63f2bf356a716472a8)): ?>
<?php $attributes = $__attributesOriginald2dd5680f95acb63f2bf356a716472a8; ?>
<?php unset($__attributesOriginald2dd5680f95acb63f2bf356a716472a8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald2dd5680f95acb63f2bf356a716472a8)): ?>
<?php $component = $__componentOriginald2dd5680f95acb63f2bf356a716472a8; ?>
<?php unset($__componentOriginald2dd5680f95acb63f2bf356a716472a8); ?>
<?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/employer/jobs.blade.php ENDPATH**/ ?>