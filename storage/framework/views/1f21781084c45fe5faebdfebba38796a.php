<?php # [BlazeVersion]:{v3} ?>
<div class="mx-auto w-full max-w-3xl space-y-5">
    <div class="min-w-0">
        <a href="<?php echo e(route('employer.candidates')); ?>" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink"><?php echo e(__('Candidates')); ?></a>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-ink"><?php echo e($institution->name); ?></h1>
        <p class="mt-1.5 text-sm text-muted"><?php echo e(__('The career office that verified students from this institution.')); ?></p>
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

        <dl class="space-y-3 text-sm">
            <div class="flex justify-between gap-3">
                <dt class="text-muted"><?php echo e(__('Domain')); ?></dt>
                <dd class="text-ink"><?php echo e($institution->domain ?: '—'); ?></dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="text-muted"><?php echo e(__('Career office')); ?></dt>
                <dd class="text-ink"><?php echo e($institution->support_email ?: '—'); ?></dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="text-muted"><?php echo e(__('Partnership')); ?></dt>
                <dd class="text-ink"><?php echo e($partnershipLabel ?? __('No partnership on file')); ?></dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="text-muted"><?php echo e(__('Your applicants')); ?></dt>
                <dd class="text-ink"><?php echo e($applicants); ?></dd>
            </div>
        </dl>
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
<?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/employer/institute-show.blade.php ENDPATH**/ ?>