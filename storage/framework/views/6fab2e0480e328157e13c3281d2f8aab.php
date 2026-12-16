<?php # [BlazeVersion]:{v3} ?>
<div class="mx-auto w-full max-w-7xl space-y-5">
    <div class="min-w-0">
        <h1 class="text-2xl font-semibold tracking-tight text-ink"><?php echo e(__('Dashboard')); ?></h1>
        <p class="mt-1.5 max-w-2xl text-sm text-muted"><?php echo e(__('Institutes, students, employers, vacancies, and applications across the platform.')); ?></p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <a href="<?php echo e(route('admin.institutes')); ?>" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Institutes')); ?></p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink"><?php echo e($institutionCount); ?></p>
            <p class="mt-1 font-mono text-[11px] text-muted"><?php echo e(__(':count active', ['count' => $activeInstitutionCount])); ?></p>
        </a>
        <a href="<?php echo e(route('admin.students')); ?>" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Students')); ?></p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink"><?php echo e($studentCount); ?></p>
            <p class="mt-1 font-mono text-[11px] text-muted"><?php echo e(__(':count alumni', ['count' => $alumniCount])); ?></p>
        </a>
        <a href="<?php echo e(route('admin.employers', ['filter' => 'all'])); ?>" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Employers')); ?></p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink"><?php echo e($employerTotal); ?></p>
            <p class="mt-1 font-mono text-[11px] text-muted"><?php echo e(__(':count waiting', ['count' => $pendingEmployerCount])); ?></p>
        </a>
        <a href="<?php echo e(route('admin.jobs', ['filter' => 'all'])); ?>" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Vacancies')); ?></p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink"><?php echo e($jobTotal); ?></p>
            <p class="mt-1 font-mono text-[11px] text-muted"><?php echo e(__(':count active', ['count' => collect($jobCounts)->firstWhere('label', __('Active'))['value'] ?? 0])); ?></p>
        </a>
    </div>

    <?php if (isset($component)) { $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.card','data' => ['class' => 'space-y-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'space-y-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <div>
            <h2 class="text-sm font-semibold text-ink"><?php echo e(__('Applications')); ?></h2>
            <p class="mt-1 text-sm text-muted"><?php echo e(__(':count sent across every campus. The boxes are the current outcome of each one.', ['count' => $applicationStats['applied']])); ?></p>
        </div>
        <div class="grid gap-3" style="grid-template-columns: repeat(auto-fit, minmax(9rem, 1fr));">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $applicationStats['outcomes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="rounded-xl border border-hairline px-3 py-3">
                    <p class="inline-flex items-center gap-2 font-mono text-[10px] uppercase tracking-wider text-muted">
                        <span class="inline-block h-2 w-2 rounded-full" style="background: <?php echo e($item['color']); ?>"></span>
                        <?php echo e($item['label']); ?>

                    </p>
                    <p class="mt-1 text-xl font-semibold text-ink"><?php echo e($item['value']); ?></p>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
        <?php echo $__env->make('livewire.admin.partials.institution-student-stats', ['stats' => $applicationStats, 'section' => 'chart'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93)): ?>
<?php $attributes = $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93; ?>
<?php unset($__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldae4cd48acb67888a4631e1ba48f2f93)): ?>
<?php $component = $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93; ?>
<?php unset($__componentOriginaldae4cd48acb67888a4631e1ba48f2f93); ?>
<?php endif; ?>

    <div class="grid gap-4 lg:grid-cols-2">
        <?php if (isset($component)) { $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.card','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <h2 class="text-sm font-semibold text-ink"><?php echo e(__('Vacancies')); ?></h2>
            <div class="mt-4 space-y-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $jobCounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php $width = $jobTotal > 0 ? round($item['value'] / $jobTotal * 100) : 0; ?>
                    <a href="<?php echo e($item['url']); ?>" wire:navigate class="block rounded-xl border border-transparent px-1 py-1 hover:border-hairline">
                        <span class="flex items-center justify-between gap-3 text-sm">
                            <span class="text-ink"><?php echo e($item['label']); ?></span>
                            <span class="font-mono text-muted"><?php echo e($item['value']); ?></span>
                        </span>
                        <span class="mt-1 block h-2 overflow-hidden rounded-full bg-subtle">
                            <span class="block h-full rounded-full bg-ink" style="width: <?php echo e($width); ?>%"></span>
                        </span>
                    </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93)): ?>
<?php $attributes = $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93; ?>
<?php unset($__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldae4cd48acb67888a4631e1ba48f2f93)): ?>
<?php $component = $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93; ?>
<?php unset($__componentOriginaldae4cd48acb67888a4631e1ba48f2f93); ?>
<?php endif; ?>

        <?php if (isset($component)) { $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.card','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <h2 class="text-sm font-semibold text-ink"><?php echo e(__('Employers')); ?></h2>
            <div class="mt-4 space-y-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employerCounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php $width = $employerTotal > 0 ? round($item['value'] / $employerTotal * 100) : 0; ?>
                    <a href="<?php echo e($item['url']); ?>" wire:navigate class="block rounded-xl border border-transparent px-1 py-1 hover:border-hairline">
                        <span class="flex items-center justify-between gap-3 text-sm">
                            <span class="text-ink"><?php echo e($item['label']); ?></span>
                            <span class="font-mono text-muted"><?php echo e($item['value']); ?></span>
                        </span>
                        <span class="mt-1 block h-2 overflow-hidden rounded-full bg-subtle">
                            <span class="block h-full rounded-full bg-ink" style="width: <?php echo e($width); ?>%"></span>
                        </span>
                    </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93)): ?>
<?php $attributes = $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93; ?>
<?php unset($__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldae4cd48acb67888a4631e1ba48f2f93)): ?>
<?php $component = $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93; ?>
<?php unset($__componentOriginaldae4cd48acb67888a4631e1ba48f2f93); ?>
<?php endif; ?>
    </div>

    <?php if (isset($component)) { $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.card','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <div class="flex items-center justify-between gap-3">
            <h2 class="text-sm font-semibold text-ink"><?php echo e(__('Employers waiting for approval')); ?></h2>
            <a href="<?php echo e(route('admin.employers', ['filter' => 'pending'])); ?>" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink"><?php echo e(__('Review all')); ?></a>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingEmployers->isEmpty()): ?>
            <p class="mt-3 text-sm text-muted"><?php echo e(__('No employers are waiting.')); ?></p>
        <?php else: ?>
            <ul class="mt-4 divide-y divide-hairline">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $pendingEmployers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <li class="flex items-center justify-between gap-3 py-3" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'pending-employer-'.e($employer->id).''; ?>wire:key="pending-employer-<?php echo e($employer->id); ?>">
                        <div class="min-w-0">
                            <?php if (isset($component)) { $__componentOriginal53c8ea1bcac87d7ec7770e05eb436303 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.entity-link','data' => ['href' => route('admin.employers.show', $employer),'class' => 'truncate text-sm font-medium']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.entity-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.employers.show', $employer)),'class' => 'truncate text-sm font-medium']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e($employer->company_name); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303)): ?>
<?php $attributes = $__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303; ?>
<?php unset($__attributesOriginal53c8ea1bcac87d7ec7770e05eb436303); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal53c8ea1bcac87d7ec7770e05eb436303)): ?>
<?php $component = $__componentOriginal53c8ea1bcac87d7ec7770e05eb436303; ?>
<?php unset($__componentOriginal53c8ea1bcac87d7ec7770e05eb436303); ?>
<?php endif; ?>
                            <p class="mt-0.5 truncate text-xs text-muted"><?php echo e($employer->user?->email); ?></p>
                        </div>
                        <a href="<?php echo e(route('admin.employers.show', $employer)); ?>" wire:navigate class="shrink-0 font-mono text-[11px] text-ink underline decoration-hairline underline-offset-2"><?php echo e(__('Review')); ?></a>
                    </li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </ul>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93)): ?>
<?php $attributes = $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93; ?>
<?php unset($__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldae4cd48acb67888a4631e1ba48f2f93)): ?>
<?php $component = $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93; ?>
<?php unset($__componentOriginaldae4cd48acb67888a4631e1ba48f2f93); ?>
<?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/admin/overview.blade.php ENDPATH**/ ?>