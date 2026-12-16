<?php # [BlazeVersion]:{v3} ?>
<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="min-w-0">
        <h1 class="text-2xl font-semibold tracking-tight text-ink"><?php echo e(__('Internship confirmations')); ?></h1>
        <p class="mt-1.5 max-w-2xl text-sm text-muted">
            <?php echo e(__('Confirm matches before internship hours count toward weekly caps.')); ?>

        </p>
    </div>

    <?php if (isset($component)) { $__componentOriginal411237e6c56bc20b5d281130292e3852 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal411237e6c56bc20b5d281130292e3852 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table','data' => ['class' => 'w-full','paginator' => $pending,'searchPlaceholder' => __('Search student, job title, employer…'),'emptyTitle' => __('No internship matches awaiting confirmation'),'emptyDescription' => __('Clear search or check back when employers accept internship applications.')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-full','paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pending),'search-placeholder' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Search student, job title, employer…')),'empty-title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('No internship matches awaiting confirmation')),'empty-description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Clear search or check back when employers accept internship applications.'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

         <?php $__env->slot('emptyAction', null, []); ?> 
            <a
                href="<?php echo e(route('institute.vacancies')); ?>"
                wire:navigate
                class="inline-flex rounded-lg bg-ink px-3.5 py-2 font-mono text-[11px] text-paper"
            >
                <?php echo e(__('Browse vacancies')); ?>

            </a>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-th','data' => ['width' => '34%']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['width' => '34%']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(__('Placement')); ?> <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-th','data' => ['width' => '18%']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['width' => '18%']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(__('Decided')); ?> <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-th','data' => ['align' => 'right','width' => '20%']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'right','width' => '20%']); ?>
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
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $pending; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <tr class="transition-colors hover:bg-subtle" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'approval-internship-'.e($application->id).''; ?>wire:key="approval-internship-<?php echo e($application->id); ?>">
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
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($application->studentProfile): ?>
                                <?php if (isset($component)) { $__componentOriginal53c8ea1bcac87d7ec7770e05eb436303 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.entity-link','data' => ['href' => route('institute.students.show', $application->studentProfile),'class' => 'block truncate font-medium']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.entity-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('institute.students.show', $application->studentProfile)),'class' => 'block truncate font-medium']); ?>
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
                                <p class="truncate font-medium text-ink">—</p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <p class="mt-0.5 truncate text-xs text-muted"><?php echo e($application->studentProfile?->user?->email ?? '—'); ?></p>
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

                        <div class="min-w-0 pr-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($application->jobListing): ?>
                                <?php if (isset($component)) { $__componentOriginal53c8ea1bcac87d7ec7770e05eb436303 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.entity-link','data' => ['href' => route('institute.vacancies.show', $encoder->encode($application->jobListing->id)),'class' => 'block truncate text-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.entity-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('institute.vacancies.show', $encoder->encode($application->jobListing->id))),'class' => 'block truncate text-sm']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e($application->jobListing->title); ?> <?php echo $__env->renderComponent(); ?>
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
                                <p class="truncate text-sm text-ink">—</p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($application->jobListing?->employer): ?>
                                <?php if (isset($component)) { $__componentOriginal53c8ea1bcac87d7ec7770e05eb436303 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.entity-link','data' => ['href' => route('institute.employers.show', $application->jobListing->employer),'class' => 'mt-0.5 block truncate text-xs text-muted']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.entity-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('institute.employers.show', $application->jobListing->employer)),'class' => 'mt-0.5 block truncate text-xs text-muted']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e($application->jobListing->company_name); ?> <?php echo $__env->renderComponent(); ?>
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
                                <p class="mt-0.5 truncate text-xs text-muted"><?php echo e($application->jobListing?->company_name ?? '—'); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal37c09844b1b1544516d2964e12b2dac2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal37c09844b1b1544516d2964e12b2dac2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.job.facts','data' => ['listing' => $application->jobListing,'class' => 'mt-0.5 block truncate text-xs text-muted']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('job.facts'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['listing' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($application->jobListing),'class' => 'mt-0.5 block truncate text-xs text-muted']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-td','data' => ['muted' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['muted' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                        <span class="font-mono text-xs"><?php echo e($application->decided_at?->format('d M Y') ?? '—'); ?></span>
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

                        <?php if (isset($component)) { $__componentOriginalad8900b65d3b5b6fd7d8578b1465735c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.data-table-action','data' => ['type' => 'button','wire:click' => 'openDrawer('.e($application->id).')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.data-table-action'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','wire:click' => 'openDrawer('.e($application->id).')']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(__('Review')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c)): ?>
<?php $attributes = $__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c; ?>
<?php unset($__attributesOriginalad8900b65d3b5b6fd7d8578b1465735c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalad8900b65d3b5b6fd7d8578b1465735c)): ?>
<?php $component = $__componentOriginalad8900b65d3b5b6fd7d8578b1465735c; ?>
<?php unset($__componentOriginalad8900b65d3b5b6fd7d8578b1465735c); ?>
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

    <?php if (isset($component)) { $__componentOriginalfb374896f155a1b6a452d964f82f103f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfb374896f155a1b6a452d964f82f103f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.portal.drawer','data' => ['wire:model' => 'drawerOpen','title' => ''.e(__('Internship match review')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('portal.drawer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model' => 'drawerOpen','title' => ''.e(__('Internship match review')).'']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selected): ?>
            <div class="space-y-5 p-1">
                <div class="space-y-1">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selected->studentProfile): ?>
                        <?php if (isset($component)) { $__componentOriginal53c8ea1bcac87d7ec7770e05eb436303 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.entity-link','data' => ['href' => route('institute.students.show', $selected->studentProfile),'class' => 'text-lg font-semibold tracking-tight']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.entity-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('institute.students.show', $selected->studentProfile)),'class' => 'text-lg font-semibold tracking-tight']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e($selected->studentProfile->user?->name); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303)): ?>
<?php $attributes = $__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303; ?>
<?php unset($__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal53c8ea1bcac87d7ec7770e05eb436303)): ?>
<?php $component = $__componentOriginal53c8ea1bcac87d7ec7770e05eb436303; ?>
<?php unset($__componentOriginal53c8ea1bcac87d7ec7770e05eb436303); ?>
<?php endif; ?>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <p class="text-sm text-muted">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selected->jobListing): ?>
                            <?php if (isset($component)) { $__componentOriginal53c8ea1bcac87d7ec7770e05eb436303 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.entity-link','data' => ['href' => route('institute.vacancies.show', $encoder->encode($selected->jobListing->id)),'class' => 'text-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.entity-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('institute.vacancies.show', $encoder->encode($selected->jobListing->id))),'class' => 'text-sm']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e($selected->jobListing->title); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303)): ?>
<?php $attributes = $__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303; ?>
<?php unset($__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal53c8ea1bcac87d7ec7770e05eb436303)): ?>
<?php $component = $__componentOriginal53c8ea1bcac87d7ec7770e05eb436303; ?>
<?php unset($__componentOriginal53c8ea1bcac87d7ec7770e05eb436303); ?>
<?php endif; ?>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <span class="opacity-40">·</span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selected->jobListing?->employer): ?>
                            <?php if (isset($component)) { $__componentOriginal53c8ea1bcac87d7ec7770e05eb436303 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.entity-link','data' => ['href' => route('institute.employers.show', $selected->jobListing->employer),'class' => 'text-sm text-muted']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.entity-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('institute.employers.show', $selected->jobListing->employer)),'class' => 'text-sm text-muted']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e($selected->jobListing->company_name); ?> <?php echo $__env->renderComponent(); ?>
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
                            <?php echo e($selected->jobListing?->company_name); ?>

                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <span class="opacity-40">·</span>
                        <?php if (isset($component)) { $__componentOriginal37c09844b1b1544516d2964e12b2dac2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal37c09844b1b1544516d2964e12b2dac2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.job.facts','data' => ['listing' => $selected->jobListing,'class' => 'text-sm text-muted']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('job.facts'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['listing' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($selected->jobListing),'class' => 'text-sm text-muted']); ?>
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
                    </p>
                </div>

                <button
                    type="button"
                    wire:click="confirm(<?php echo e($selected->id); ?>)"
                    class="w-full rounded-xl bg-ink px-4 py-2.5 font-mono text-xs text-paper"
                >
                    <?php echo e(__('Confirm match')); ?>

                </button>

                <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                    <?php if (isset($component)) { $__componentOriginal306f477fe089d4f950325a3d0a498c1c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal306f477fe089d4f950325a3d0a498c1c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.label','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(__('Rejection reason')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal306f477fe089d4f950325a3d0a498c1c)): ?>
<?php $attributes = $__attributesOriginal306f477fe089d4f950325a3d0a498c1c; ?>
<?php unset($__attributesOriginal306f477fe089d4f950325a3d0a498c1c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal306f477fe089d4f950325a3d0a498c1c)): ?>
<?php $component = $__componentOriginal306f477fe089d4f950325a3d0a498c1c; ?>
<?php unset($__componentOriginal306f477fe089d4f950325a3d0a498c1c); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginalcd97a59301ba78d56b3ed60dd41409ab = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd97a59301ba78d56b3ed60dd41409ab = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.textarea','data' => ['wire:model' => 'rejectReason','rows' => '4','placeholder' => ''.e(__('Optional note if rejecting this match…')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.textarea'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model' => 'rejectReason','rows' => '4','placeholder' => ''.e(__('Optional note if rejecting this match…')).'']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcd97a59301ba78d56b3ed60dd41409ab)): ?>
<?php $attributes = $__attributesOriginalcd97a59301ba78d56b3ed60dd41409ab; ?>
<?php unset($__attributesOriginalcd97a59301ba78d56b3ed60dd41409ab); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcd97a59301ba78d56b3ed60dd41409ab)): ?>
<?php $component = $__componentOriginalcd97a59301ba78d56b3ed60dd41409ab; ?>
<?php unset($__componentOriginalcd97a59301ba78d56b3ed60dd41409ab); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginal8a61cf4ce6144d9e2012fbc98db0155f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8a61cf4ce6144d9e2012fbc98db0155f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.error','data' => ['name' => 'reason']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'reason']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8a61cf4ce6144d9e2012fbc98db0155f)): ?>
<?php $attributes = $__attributesOriginal8a61cf4ce6144d9e2012fbc98db0155f; ?>
<?php unset($__attributesOriginal8a61cf4ce6144d9e2012fbc98db0155f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8a61cf4ce6144d9e2012fbc98db0155f)): ?>
<?php $component = $__componentOriginal8a61cf4ce6144d9e2012fbc98db0155f; ?>
<?php unset($__componentOriginal8a61cf4ce6144d9e2012fbc98db0155f); ?>
<?php endif; ?>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $attributes = $__attributesOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__attributesOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $component = $__componentOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__componentOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>

                <section class="flex flex-col gap-2">
                    <button
                        type="button"
                        wire:click="reject(<?php echo e($selected->id); ?>)"
                        class="w-full rounded-xl border border-hairline px-4 py-2.5 font-mono text-xs"
                    >
                        <?php echo e(__('Reject match')); ?>

                    </button>
                    <button
                        type="button"
                        wire:click="closeDrawer"
                        class="w-full rounded-xl border border-hairline px-4 py-2.5 font-mono text-xs text-muted"
                    >
                        <?php echo e(__('Cancel')); ?>

                    </button>
                </section>
            </div>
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
</div><?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/institute/approvals/internships.blade.php ENDPATH**/ ?>