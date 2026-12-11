<?php # [BlazeVersion]:{v3} ?>
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="font-mono text-xs text-muted uppercase tracking-wider"><?php echo e(__('Your listing')); ?></span>
            <h1 class="text-2xl font-semibold tracking-tight mt-1 text-ink"><?php echo e($listing->title); ?></h1>
            <p class="text-sm text-muted mt-1"><?php echo e(__('Applicants')); ?> · <?php echo e($listing->scheduled_hours_per_week); ?><?php echo e(__('h / week')); ?></p>
        </div>
        <a href="<?php echo e(route('employer.jobs')); ?>" wire:navigate class="font-mono text-xs underline underline-offset-4"><?php echo e(__('Back to jobs')); ?></a>
    </div>

    <div class="flex flex-wrap gap-2">
        <button type="button" wire:click="$set('filter', 'all')" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['px-3 py-1.5 text-xs font-mono rounded-lg border', 'bg-ink text-paper border-ink' => $filter === 'all', 'border-hairline' => $filter !== 'all']); ?>">ALL</button>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <button type="button" wire:click="$set('filter', '<?php echo e($status->value); ?>')" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['px-3 py-1.5 text-xs font-mono rounded-lg border', 'bg-ink text-paper border-ink' => $filter === $status->value, 'border-hairline' => $filter !== $status->value]); ?>">
                <?php echo e(strtoupper($status->label())); ?>

            </button>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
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
                    <th class="py-3 px-4"><?php echo e(__('Name')); ?></th>
                    <th class="py-3 px-4"><?php echo e(__('Status group')); ?></th>
                    <th class="py-3 px-4"><?php echo e(__('Pipeline')); ?></th>
                    <th class="py-3 px-4 text-right"><?php echo e(__('Open')); ?></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $applicants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $applicant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td class="py-3 px-4 font-medium text-ink"><?php echo e($applicant->studentProfile?->user?->name); ?></td>
                        <td class="py-3 px-4 text-xs text-muted"><?php echo e($applicant->studentProfile?->student_status?->value); ?></td>
                        <td class="py-3 px-4"><?php if (isset($component)) { $__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4 = $component; } ?>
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
<?php echo e(strtoupper($applicant->status->label())); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4)): ?>
<?php $attributes = $__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4; ?>
<?php unset($__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4)): ?>
<?php $component = $__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4; ?>
<?php unset($__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4); ?>
<?php endif; ?></td>
                        <td class="py-3 px-4 text-right">
                            <button type="button" wire:click="openSummary(<?php echo e($applicant->id); ?>)" class="font-mono text-xs underline"><?php echo e(__('Summary')); ?></button>
                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr><td colspan="4" class="py-10 text-center text-muted"><?php echo e(__('No applicants in this filter.')); ?></td></tr>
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

    <?php if (isset($component)) { $__componentOriginalfb374896f155a1b6a452d964f82f103f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfb374896f155a1b6a452d964f82f103f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.portal.drawer','data' => ['wire:model' => 'drawerOpen','title' => ''.e(__('Applicant summary')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('portal.drawer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model' => 'drawerOpen','title' => ''.e(__('Applicant summary')).'']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selected): ?>
            <div class="space-y-4 p-1">
                <div>
                    <p class="text-lg font-semibold text-ink"><?php echo e($selected->studentProfile?->user?->name); ?></p>
                    <p class="text-xs text-muted mt-1"><?php echo e(__('Status group')); ?>: <?php echo e($selected->studentProfile?->student_status?->value); ?></p>
                    <p class="text-xs text-muted"><?php echo e(__('Pipeline')); ?>: <?php echo e($selected->status->label()); ?></p>
                </div>
                <div>
                    <p class="font-mono text-[10px] uppercase text-muted"><?php echo e(__('Note')); ?></p>
                    <p class="text-sm text-ink mt-1"><?php echo e($selected->note); ?></p>
                </div>
                <p class="text-[11px] text-muted"><?php echo e(__('Identity documents and ID numbers are not shown to employers.')); ?></p>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (! ($selected->status->isTerminal() || $selected->status === \App\Enums\ApplicationStatus::Offered)): ?>
                    <button type="button" wire:click="shortlist(<?php echo e($selected->id); ?>)" class="w-full px-4 py-2.5 text-xs font-mono border border-hairline rounded-xl"><?php echo e(__('Shortlist')); ?></button>

                    <div class="space-y-2">
                        <label class="font-mono text-[11px] uppercase text-muted"><?php echo e(__('Reject reason')); ?></label>
                        <select wire:model="rejectTemplate" class="w-full px-3 py-2 text-sm border border-hairline rounded-lg">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $rejectTemplates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($key); ?>"><?php echo e($label); ?></option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                        <textarea wire:model="rejectNote" rows="2" class="w-full px-3 py-2 text-sm border border-hairline rounded-lg" placeholder="<?php echo e(__('Optional note')); ?>"></textarea>
                        <button type="button" wire:click="reject(<?php echo e($selected->id); ?>)" class="w-full px-4 py-2.5 text-xs font-mono border border-hairline rounded-xl"><?php echo e(__('Reject')); ?></button>
                    </div>

                    <div class="space-y-2 border-t border-hairline pt-4">
                        <label class="font-mono text-[11px] uppercase text-muted"><?php echo e(__('Offer weekly hours')); ?></label>
                        <input type="number" min="1" wire:model="offerHours" class="w-full px-3 py-2 text-sm border border-hairline rounded-lg" />
                        <label class="font-mono text-[11px] uppercase text-muted"><?php echo e(__('Start date')); ?></label>
                        <input type="date" wire:model="offerStartsOn" class="w-full px-3 py-2 text-sm border border-hairline rounded-lg" />
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['offered_hours_per_week'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['offer_starts_on'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <button type="button" wire:click="offer(<?php echo e($selected->id); ?>)" class="w-full px-4 py-2.5 text-xs font-mono bg-ink text-paper rounded-xl"><?php echo e(__('Make offer')); ?></button>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views\livewire\employer\applicants.blade.php ENDPATH**/ ?>