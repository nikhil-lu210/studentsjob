<?php # [BlazeVersion]:{v3} ?>
<div class="space-y-5">
    <div class="grid gap-3 sm:grid-cols-3">
        <button type="button" wire:click="showTab('institutes')" class="rounded-2xl border border-hairline bg-paper p-4 text-left shadow-soft hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Partners')); ?></p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink"><?php echo e($partnerCount); ?></p>
            <p class="mt-1 font-mono text-[11px] text-muted"><?php echo e(__('Accepted campuses')); ?></p>
        </button>
        <button type="button" wire:click="showTab('openings')" class="rounded-2xl border border-hairline bg-paper p-4 text-left shadow-soft hover:border-ink sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Openings')); ?></p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink"><?php echo e($openingCount); ?></p>
            <p class="mt-1 font-mono text-[11px] text-muted"><?php echo e(__('Job posts from this company')); ?></p>
        </button>
        <div class="rounded-2xl border border-hairline bg-paper p-4 shadow-soft sm:p-5">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Applications')); ?></p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-ink"><?php echo e($applicationCount); ?></p>
            <p class="mt-1 font-mono text-[11px] text-muted"><?php echo e(__('Sent to this company')); ?></p>
        </div>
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

        <h2 class="text-sm font-semibold text-ink"><?php echo e(__('Company')); ?></h2>
        <dl class="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
                <dt class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Registration ID')); ?></dt>
                <dd class="mt-1 text-sm text-ink"><?php echo e($employer->registration_id ?: '—'); ?></dd>
            </div>
            <div>
                <dt class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Phone')); ?></dt>
                <dd class="mt-1 text-sm text-ink"><?php echo e($employer->phone ?: '—'); ?></dd>
            </div>
            <div>
                <dt class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Login')); ?></dt>
                <dd class="mt-1 text-sm text-ink"><?php echo e($employer->user?->name ?: '—'); ?></dd>
            </div>
            <div>
                <dt class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Email')); ?></dt>
                <dd class="mt-1 text-sm text-ink"><?php echo e($employer->user?->email ?: '—'); ?></dd>
            </div>
        </dl>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($employer->rejection_reason): ?>
            <p class="mt-4 text-sm text-muted"><?php echo e($employer->rejection_reason); ?></p>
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

    <div class="grid gap-4 lg:grid-cols-3">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
            __('Campuses') => $collaborationBars,
            __('Openings') => $openingBars,
            __('Applications') => $outcomeBars,
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $heading => $bars): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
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

                <h2 class="text-sm font-semibold text-ink"><?php echo e($heading); ?></h2>
                <?php $barTotal = max(1, collect($bars)->sum('value')); ?>
                <div class="mt-4 space-y-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $bars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div>
                            <div class="flex items-center justify-between gap-3 text-xs">
                                <span class="inline-flex items-center gap-2 text-ink">
                                    <span class="inline-block h-2 w-2 rounded-full" style="background: <?php echo e($item['color']); ?>"></span>
                                    <?php echo e($item['label']); ?>

                                </span>
                                <span class="font-mono text-muted"><?php echo e($item['value']); ?></span>
                            </div>
                            <div class="mt-1 h-2 overflow-hidden rounded-full bg-subtle">
                                <div class="h-2 rounded-full" style="width: <?php echo e(round($item['value'] / $barTotal * 100)); ?>%; background: <?php echo e($item['color']); ?>"></div>
                            </div>
                        </div>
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
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/admin/partials/employer-overview.blade.php ENDPATH**/ ?>