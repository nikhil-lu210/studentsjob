<?php # [BlazeVersion]:{v3} ?>
<?php
    use App\Enums\DocumentsStatus;

    $documentsApproved = ($studentProfile?->documents_status ?? null) === DocumentsStatus::Approved;
    $userName = auth()->user()?->name ?? __('Student');
?>

<div class="mx-auto w-full max-w-7xl space-y-5">
    <?php if (isset($component)) { $__componentOriginal124497ebd69895fa034b71d1447d658e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal124497ebd69895fa034b71d1447d658e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.student.documents-apply-gate','data' => ['profile' => $studentProfile]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('student.documents-apply-gate'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['profile' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($studentProfile)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal124497ebd69895fa034b71d1447d658e)): ?>
<?php $attributes = $__attributesOriginal124497ebd69895fa034b71d1447d658e; ?>
<?php unset($__attributesOriginal124497ebd69895fa034b71d1447d658e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal124497ebd69895fa034b71d1447d658e)): ?>
<?php $component = $__componentOriginal124497ebd69895fa034b71d1447d658e; ?>
<?php unset($__componentOriginal124497ebd69895fa034b71d1447d658e); ?>
<?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($studentProfile?->documents_status ?? null) === DocumentsStatus::Rejected && filled($studentProfile?->documents_rejection_reason)): ?>
        <?php if (isset($component)) { $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.card','data' => ['class' => 'border-amber-200 bg-amber-50/80']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'border-amber-200 bg-amber-50/80']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <p class="font-mono text-[11px] uppercase tracking-wider text-amber-900"><?php echo e(__('Identity documents rejected')); ?></p>
            <p class="mt-2 text-sm leading-relaxed text-amber-950"><?php echo e($studentProfile->documents_rejection_reason); ?></p>
            <p class="mt-2 text-xs text-amber-900/80"><?php echo e(__('Update your passport or residence documents and resubmit for review.')); ?></p>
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
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-ink"><?php echo e(__('Welcome back, :name', ['name' => $userName])); ?></h1>
            <p class="mt-1.5 max-w-2xl text-sm text-muted">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($documentsApproved): ?>
                    <?php echo e($campusName
                        ? __('Your documents are approved at :campus. You can apply to roles that fit your hours.', ['campus' => $campusName])
                        : __('Your documents are approved. You can apply to roles that fit your hours.')); ?>

                <?php else: ?>
                    <?php echo e(__('You can browse roles. New applications stay locked until your documents are approved.')); ?>

                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </p>
        </div>
        <a href="<?php echo e(route('student.jobs')); ?>" wire:navigate class="inline-flex h-10 shrink-0 items-center rounded-xl bg-ink px-4 font-mono text-[11px] text-paper"><?php echo e(__('Browse jobs')); ?></a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <a href="<?php echo e(route('student.jobs')); ?>" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Open roles')); ?></p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink"><?php echo e($eligibleCount); ?></p>
            <p class="mt-1 font-mono text-[11px] text-muted"><?php echo e(__('Within your hours and campus')); ?></p>
        </a>
        <a href="<?php echo e(route('student.applications')); ?>" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Applications')); ?></p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink"><?php echo e($applicationStats['applied']); ?></p>
            <p class="mt-1 font-mono text-[11px] text-muted"><?php echo e(__(':count still open', ['count' => $activeApplicationCount])); ?></p>
        </a>
        <a href="<?php echo e(route('student.offers')); ?>" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Open offers')); ?></p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink"><?php echo e($openOfferCount); ?></p>
            <p class="mt-1 font-mono text-[11px] text-muted"><?php echo e(__('Waiting for your answer')); ?></p>
        </a>
        <a href="<?php echo e(route('student.credentials')); ?>" wire:navigate class="block rounded-2xl border border-hairline bg-paper p-4 shadow-soft transition-colors hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Work cap')); ?></p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink"><?php echo e($hoursLabel); ?></p>
            <p class="mt-1 font-mono text-[11px] text-muted"><?php echo e($hoursHint); ?></p>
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
            <p class="mt-1 text-sm text-muted"><?php echo e(__(':count sent. The boxes are where each one stands now.', ['count' => $applicationStats['applied']])); ?></p>
        </div>
        <div class="grid gap-3" style="grid-template-columns: repeat(auto-fit, minmax(9rem, 1fr));">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $applicationStats['outcomes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a href="<?php echo e(route('student.applications', ['filter' => $item['key']])); ?>" wire:navigate class="rounded-xl border border-hairline px-3 py-3 hover:border-ink">
                    <p class="inline-flex items-center gap-2 font-mono text-[10px] uppercase tracking-wider text-muted">
                        <span class="inline-block h-2 w-2 rounded-full" style="background: <?php echo e($item['color']); ?>"></span>
                        <?php echo e($item['label']); ?>

                    </p>
                    <p class="mt-1 text-xl font-semibold text-ink"><?php echo e($item['value']); ?></p>
                </a>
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
        <div class="space-y-3">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-sm font-semibold text-ink"><?php echo e(__('Recommended roles')); ?></h2>
                <a href="<?php echo e(route('student.jobs')); ?>" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink"><?php echo e(__('Browse all jobs')); ?></a>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $jobs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a
                    href="<?php echo e(route('student.jobs.show', ['hash' => $job->hash])); ?>"
                    wire:navigate
                    class="block rounded-2xl border border-hairline bg-paper p-5 shadow-soft hover:border-ink"
                    data-test="overview-job-<?php echo e($job->id); ?>"
                >
                    <p class="font-mono text-[11px] text-muted"><?php echo e(__(':hours hrs/wk', ['hours' => $job->scheduled_hours_per_week])); ?></p>
                    <h3 class="mt-1 text-base font-semibold text-ink"><?php echo e($job->title); ?></h3>
                    <p class="mt-0.5 text-xs text-muted"><?php echo e($job->company_name); ?> · <?php echo e($job->location); ?></p>
                </a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <?php if (isset($component)) { $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.card','data' => ['class' => 'space-y-3 text-center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'space-y-3 text-center']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                    <p class="font-mono text-xs text-muted"><?php echo e(__('No recommended jobs right now.')); ?></p>
                    <a href="<?php echo e(route('student.jobs')); ?>" wire:navigate class="inline-block font-mono text-xs text-ink underline underline-offset-4"><?php echo e(__('Browse all jobs')); ?></a>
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
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
                <h2 class="text-sm font-semibold text-ink"><?php echo e(__('Recent applications')); ?></h2>
                <a href="<?php echo e(route('student.applications')); ?>" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink"><?php echo e(__('See all')); ?></a>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recentApplications === []): ?>
                <p class="mt-3 text-sm text-muted"><?php echo e(__('You have not applied yet.')); ?></p>
            <?php else: ?>
                <ul class="mt-4 divide-y divide-hairline">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $recentApplications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <li class="flex items-center justify-between gap-3 py-3">
                            <div class="min-w-0">
                                <a href="<?php echo e($application['url']); ?>" wire:navigate class="block truncate text-sm font-medium text-ink hover:underline"><?php echo e($application['title']); ?></a>
                                <p class="mt-0.5 truncate text-xs text-muted"><?php echo e($application['company']); ?></p>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="text-xs font-medium text-ink"><?php echo e($application['status']); ?></p>
                                <p class="mt-0.5 font-mono text-[10px] text-muted"><?php echo e($application['updated']); ?></p>
                            </div>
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
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/student/overview.blade.php ENDPATH**/ ?>