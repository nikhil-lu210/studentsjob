<?php # [BlazeVersion]:{v3} ?>
<?php
    $partner = $institutes->firstWhere('status', 'active') ?? $institutes->first();
?>

<div class="max-w-7xl mx-auto space-y-6">
    <div class="space-y-6">
        <div>
            <span class="font-mono text-xs text-muted uppercase tracking-wider">University partnerships</span>
            <h1 class="text-2xl font-semibold tracking-tight mt-1 text-ink">Institute career office desk</h1>
            <p class="text-xs text-muted mt-2 max-w-2xl leading-relaxed">
                Liaison channel with partner registrars and career coordinators. Messaging and event scheduling will connect here.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <?php if (isset($component)) { $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.card','data' => ['padding' => false,'class' => 'lg:col-span-7 overflow-hidden flex flex-col min-h-[22rem]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['padding' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false),'class' => 'lg:col-span-7 overflow-hidden flex flex-col min-h-[22rem]']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <div class="px-6 py-4 bg-subtle border-b border-hairline flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-semibold text-ink"><?php echo e($partner['name'] ?? 'Partner institute'); ?> — employer relations</h2>
                        <p class="font-mono text-[11px] text-muted">Verified liaison desk • placeholder thread</p>
                    </div>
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
VERIFIED CHANNEL <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4)): ?>
<?php $attributes = $__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4; ?>
<?php unset($__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4)): ?>
<?php $component = $__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4; ?>
<?php unset($__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4); ?>
<?php endif; ?>
                </div>

                <div class="flex-1 p-6 space-y-4 overflow-y-auto bg-paper">
                    <div class="p-4 bg-subtle border border-hairline rounded-xl space-y-1.5">
                        <div class="flex items-center justify-between font-mono text-[10px] text-muted">
                            <span class="text-ink font-semibold">CAREER OFFICE (SYSTEM)</span>
                            <span>PLACEHOLDER</span>
                        </div>
                        <p class="text-xs text-ink leading-relaxed">
                            Welcome to the institute career office desk. Verified role postings and candidate CVs are coordinated through this channel once messaging is enabled.
                        </p>
                    </div>

                    <div class="p-8 border border-dashed border-hairline rounded-xl text-center">
                        <p class="font-mono text-[11px] text-muted uppercase tracking-wider">Desk placeholder</p>
                        <p class="text-xs text-muted mt-2">Compose messages, attach role briefs, and schedule campus events from this workspace.</p>
                    </div>
                </div>

                <form class="p-4 bg-subtle border-t border-hairline flex gap-2.5" wire:submit.prevent>
                    <input
                        type="text"
                        disabled
                        placeholder="Message university career office coordinators…"
                        class="flex-1 px-3.5 py-2.5 text-xs bg-paper border border-hairline rounded-xl shadow-soft opacity-60 cursor-not-allowed"
                    />
                    <button
                        type="button"
                        disabled
                        class="px-4 py-2.5 bg-ink/50 text-paper text-xs font-mono rounded-xl shrink-0 cursor-not-allowed"
                    >
                        SEND →
                    </button>
                </form>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.card','data' => ['class' => 'lg:col-span-5 self-start space-y-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'lg:col-span-5 self-start space-y-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <span class="font-mono text-xs font-semibold uppercase text-ink">Campus recruitment events</span>
                <p class="text-xs text-muted leading-relaxed">
                    Reserve a verified employer booth or interview room on partner campuses.
                </p>
                <div class="space-y-2.5 text-xs font-mono">
                    <div class="p-3 bg-subtle border border-hairline rounded-xl flex items-center justify-between gap-2">
                        <span class="text-muted">WINTER TECH SYMPOSIUM</span>
                        <button type="button" wire:click="openModal" class="px-3 py-1 bg-ink text-paper rounded-lg hover:bg-neutral-800">
                            RESERVE
                        </button>
                    </div>
                    <div class="p-3 bg-subtle border border-hairline rounded-xl flex items-center justify-between gap-2">
                        <span class="text-muted">GRADUATE SPONSOR FAIR</span>
                        <button type="button" wire:click="openModal" class="px-3 py-1 bg-ink text-paper rounded-lg hover:bg-neutral-800">
                            RESERVE
                        </button>
                    </div>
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
    </div>

    <?php if (isset($component)) { $__componentOriginald2dd5680f95acb63f2bf356a716472a8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald2dd5680f95acb63f2bf356a716472a8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.portal.modal','data' => ['wire:model' => 'modalOpen','title' => 'Campus event reservation','maxWidth' => 'max-w-md']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('portal.modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model' => 'modalOpen','title' => 'Campus event reservation','maxWidth' => 'max-w-md']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <p class="text-xs text-muted leading-relaxed">
            Event reservations are sent to the partner institute career office for confirmation. This is a UI placeholder until booking is wired.
        </p>
         <?php $__env->slot('footer', null, []); ?> 
            <div class="flex justify-end gap-3">
                <button type="button" wire:click="$set('modalOpen', false)" class="px-4 py-2 text-xs font-mono border border-hairline rounded-xl hover:border-ink">
                    CLOSE
                </button>
                <button type="button" wire:click="$set('modalOpen', false)" class="px-4 py-2 text-xs font-mono bg-ink text-paper rounded-xl hover:bg-neutral-800">
                    REQUEST BOOTH →
                </button>
            </div>
         <?php $__env->endSlot(); ?>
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
</div><?php /**PATH C:\laragon\www\studentsjob\resources\views\livewire\employer\office.blade.php ENDPATH**/ ?>