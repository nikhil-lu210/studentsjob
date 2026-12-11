<?php # [BlazeVersion]:{v3} ?>
<?php
    $stageLabel = fn (string $stage) => match ($stage) {
        'new' => 'New Verified CV',
        'shortlisted' => 'Shortlisted',
        'interview' => 'Interview Stage',
        default => ucfirst($stage),
    };

    $pillClass = fn (string $key) => $filter === $key
        ? 'px-3.5 py-2 text-xs font-mono rounded-lg bg-ink text-paper border border-ink shadow-soft'
        : 'px-3.5 py-2 text-xs font-mono rounded-lg bg-paper text-ink border border-hairline shadow-soft hover:border-ink';

    $filtered = $candidates->filter(function (array $candidate) use ($filter) {
        if ($filter === 'all') {
            return true;
        }

        return $candidate['stage'] === $filter;
    });

    $counts = [
        'all' => $candidates->count(),
        'new' => $candidates->where('stage', 'new')->count(),
        'shortlisted' => $candidates->where('stage', 'shortlisted')->count(),
        'interview' => $candidates->where('stage', 'interview')->count(),
    ];

    $selected = $selectedId ? $candidates->firstWhere('id', $selectedId) : null;
?>

<div class="max-w-7xl mx-auto space-y-6">
    <div class="space-y-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="font-mono text-xs text-muted uppercase tracking-wider">Registrar-verified talent</span>
                <h1 class="text-2xl font-semibold tracking-tight mt-1 text-ink">Eligible CV inbox</h1>
            </div>

            <div class="flex flex-wrap gap-2">
                <button type="button" wire:click="$set('filter', 'all')" class="<?php echo \Illuminate\Support\Arr::toCssClasses([$pillClass('all')]); ?>">
                    ALL (<?php echo e($counts['all']); ?>)
                </button>
                <button type="button" wire:click="$set('filter', 'new')" class="<?php echo \Illuminate\Support\Arr::toCssClasses([$pillClass('new')]); ?>">
                    NEW (<?php echo e($counts['new']); ?>)
                </button>
                <button type="button" wire:click="$set('filter', 'shortlisted')" class="<?php echo \Illuminate\Support\Arr::toCssClasses([$pillClass('shortlisted')]); ?>">
                    SHORTLISTED (<?php echo e($counts['shortlisted']); ?>)
                </button>
                <button type="button" wire:click="$set('filter', 'interview')" class="<?php echo \Illuminate\Support\Arr::toCssClasses([$pillClass('interview')]); ?>">
                    INTERVIEWS (<?php echo e($counts['interview']); ?>)
                </button>
            </div>
        </div>

        <div class="p-4 bg-paper border border-hairline rounded-2xl shadow-soft flex flex-col sm:flex-row gap-3 items-stretch sm:items-center justify-between">
            <div class="relative flex-1 flex items-center">
                <svg class="w-4 h-4 text-muted ml-2 mr-2.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="11" cy="11" r="8" />
                    <path d="M21 21l-4.35-4.35" stroke-linecap="round" />
                </svg>
                <input
                    type="search"
                    placeholder="Search candidates, programs, or work-right seals…"
                    class="w-full text-sm bg-transparent placeholder:text-muted focus:outline-none"
                    disabled
                />
            </div>
            <div class="flex items-center gap-2 font-mono text-[11px] text-ink bg-subtle px-3 py-2 rounded-lg border border-hairline shrink-0">
                <span class="w-1.5 h-1.5 rounded-full bg-ink"></span>
                <span>100% STATUTORY WORK-RIGHT VERIFIED</span>
            </div>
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

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-subtle border-b border-hairline font-mono text-[11px] uppercase text-muted">
                            <th class="py-3.5 px-5">Candidate</th>
                            <th class="py-3.5 px-5">Program</th>
                            <th class="py-3.5 px-5">Work-right seal</th>
                            <th class="py-3.5 px-5">Stage</th>
                            <th class="py-3.5 px-5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-hairline text-sm">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $filtered; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $candidate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr
                                <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'candidate-'.e($candidate['id']).''; ?>wire:key="candidate-<?php echo e($candidate['id']); ?>"
                                wire:click="openDrawer('<?php echo e($candidate['id']); ?>')"
                                class="hover:bg-subtle/70 transition-colors cursor-pointer"
                            >
                                <td class="py-4 px-5">
                                    <p class="font-semibold text-ink text-xs sm:text-sm"><?php echo e($candidate['name']); ?></p>
                                    <p class="text-xs text-muted mt-0.5 font-mono"><?php echo e($candidate['id']); ?></p>
                                </td>
                                <td class="py-4 px-5 text-xs text-ink"><?php echo e($candidate['program']); ?></td>
                                <td class="py-4 px-5">
                                    <?php if (isset($component)) { $__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4 = $component; } ?>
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
✓ <?php echo e($candidate['seal']); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4)): ?>
<?php $attributes = $__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4; ?>
<?php unset($__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4)): ?>
<?php $component = $__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4; ?>
<?php unset($__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4); ?>
<?php endif; ?>
                                </td>
                                <td class="py-4 px-5">
                                    <?php if (isset($component)) { $__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.badge','data' => ['tone' => $candidate['stage'] === 'interview' ? 'ink' : 'subtle']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($candidate['stage'] === 'interview' ? 'ink' : 'subtle')]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                        <?php echo e(strtoupper($stageLabel($candidate['stage']))); ?>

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
                                </td>
                                <td class="py-4 px-5 text-right">
                                    <button
                                        type="button"
                                        wire:click.stop="openDrawer('<?php echo e($candidate['id']); ?>')"
                                        class="font-mono text-[11px] px-3 py-1.5 bg-paper border border-hairline rounded-lg hover:border-ink transition-colors"
                                    >
                                        VIEW CV →
                                    </button>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <tr>
                                <td colspan="5" class="py-10 px-5 text-center font-mono text-xs text-muted">
                                    No verified candidates match this filter.
                                </td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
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

    <?php if (isset($component)) { $__componentOriginalfb374896f155a1b6a452d964f82f103f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfb374896f155a1b6a452d964f82f103f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.portal.drawer','data' => ['wire:model' => 'drawerOpen','width' => 'max-w-lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('portal.drawer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model' => 'drawerOpen','width' => 'max-w-lg']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selected): ?>
             <?php $__env->slot('header', null, []); ?> 
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <?php if (isset($component)) { $__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.badge','data' => ['tone' => 'ink']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => 'ink']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(strtoupper($stageLabel($selected['stage']))); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4)): ?>
<?php $attributes = $__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4; ?>
<?php unset($__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4)): ?>
<?php $component = $__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4; ?>
<?php unset($__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4); ?>
<?php endif; ?>
                        <span class="font-mono text-xs text-muted"><?php echo e($selected['id']); ?></span>
                    </div>
                    <h2 class="text-lg font-semibold text-ink"><?php echo e($selected['name']); ?></h2>
                </div>
             <?php $__env->endSlot(); ?>

            <div class="space-y-5">
                <p class="font-mono text-xs text-muted uppercase tracking-wider"><?php echo e($selected['program']); ?></p>

                <div class="p-5 bg-subtle border border-hairline rounded-xl shadow-soft space-y-3 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-muted">LEGAL WORK RIGHT</span>
                        <span class="font-mono font-medium text-ink text-right"><?php echo e($selected['seal']); ?></span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-muted">MATCH SCORE</span>
                        <span class="font-mono font-medium text-ink"><?php echo e($selected['match']); ?></span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-muted">REGISTRAR STATUS</span>
                        <span class="font-mono font-semibold text-ink">✓ AUTHENTICATED</span>
                    </div>
                </div>

                <p class="text-sm text-ink/90 leading-relaxed">
                    Institute-stamped CV available for download. All eligibility checks passed before delivery to your inbox.
                </p>
            </div>

             <?php $__env->slot('footer', null, []); ?> 
                <div class="flex flex-col sm:flex-row gap-3 w-full">
                    <button type="button" wire:click="$set('drawerOpen', false)" class="flex-1 py-3 px-4 bg-paper border border-hairline rounded-xl text-xs font-mono hover:border-ink">
                        SHORTLIST
                    </button>
                    <button type="button" wire:click="$set('drawerOpen', false)" class="flex-1 py-3 px-4 bg-ink text-paper text-xs font-mono rounded-xl hover:bg-neutral-800">
                        INVITE TO INTERVIEW →
                    </button>
                </div>
             <?php $__env->endSlot(); ?>
        <?php else: ?>
            <p class="font-mono text-xs text-muted">Select a row to inspect the verified CV.</p>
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
</div><?php /**PATH C:\laragon\www\studentsjob\resources\views\livewire\employer\candidates.blade.php ENDPATH**/ ?>