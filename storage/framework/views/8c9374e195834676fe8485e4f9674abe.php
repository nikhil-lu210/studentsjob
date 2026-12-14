<?php # [BlazeVersion]:{v3} ?>
<div class="max-w-xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-semibold"><?php echo e(__('Institution profile')); ?></h1>
        <p class="text-sm text-muted mt-2"><?php echo e(__('Public-facing name and Career Office contact details.')); ?></p>
    </div>
    <?php if (isset($component)) { $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.card','data' => ['class' => 'space-y-3']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'space-y-3']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <input wire:model="name" class="w-full border border-hairline rounded-lg px-3 py-2 text-sm" placeholder="<?php echo e(__('Institution name')); ?>" />
        <input wire:model="supportEmail" type="email" class="w-full border border-hairline rounded-lg px-3 py-2 text-sm" placeholder="<?php echo e(__('Support email')); ?>" />
        <input wire:model="supportLabel" class="w-full border border-hairline rounded-lg px-3 py-2 text-sm" placeholder="<?php echo e(__('Support label')); ?>" />
        <button type="button" wire:click="save" class="px-4 py-2 text-xs font-mono bg-ink text-paper rounded-xl"><?php echo e(__('Save profile')); ?></button>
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
</div><?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/institute/settings/profile.blade.php ENDPATH**/ ?>