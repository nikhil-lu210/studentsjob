<?php # [BlazeVersion]:{v3} ?>
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <span class="font-mono text-xs text-muted uppercase tracking-wider"><?php echo e(__('Career Office')); ?></span>
        <h1 class="text-2xl font-semibold tracking-tight mt-1 text-ink"><?php echo e(__('First-semester status')); ?></h1>
        <p class="text-sm text-muted mt-2"><?php echo e(__('Only the Career Office sets this flag. Students see it as read-only on their timetable.')); ?></p>
    </div>

    <?php if (isset($component)) { $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.card','data' => ['padding' => false,'class' => 'overflow-hidden']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['padding' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false),'class' => 'overflow-hidden']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <table class="w-full text-left text-sm">
            <thead class="bg-subtle font-mono text-[11px] uppercase text-muted border-b border-hairline">
                <tr>
                    <th class="py-3 px-4"><?php echo e(__('Student')); ?></th>
                    <th class="py-3 px-4"><?php echo e(__('Email')); ?></th>
                    <th class="py-3 px-4"><?php echo e(__('Flag')); ?></th>
                    <th class="py-3 px-4 text-right"><?php echo e(__('Action')); ?></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td class="py-3 px-4 font-medium text-ink"><?php echo e($student->user?->name); ?></td>
                        <td class="py-3 px-4 text-xs text-muted"><?php echo e($student->user?->email); ?></td>
                        <td class="py-3 px-4"><?php echo e($student->is_first_semester ? __('Yes') : __('No')); ?></td>
                        <td class="py-3 px-4 text-right">
                            <button type="button" wire:click="toggle(<?php echo e($student->id); ?>)" class="font-mono text-xs underline">
                                <?php echo e($student->is_first_semester ? __('Clear') : __('Mark first semester')); ?>

                            </button>
                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr><td colspan="4" class="py-10 text-center text-muted"><?php echo e(__('No completed student profiles yet.')); ?></td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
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
<?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/institute/first-semester.blade.php ENDPATH**/ ?>