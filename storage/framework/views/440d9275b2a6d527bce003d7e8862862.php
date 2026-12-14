<?php # [BlazeVersion]:{v3} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['application']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['application']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $pipeline = $application->pipeline();
?>

<div class="space-y-4">
    <ol class="flex">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $pipeline['steps']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <li class="relative flex-1">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (! ($loop->first)): ?>
                    <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                        'absolute left-0 right-1/2 top-3.5 h-px',
                        'bg-ink' => in_array($pipeline['steps'][$loop->index - 1]['state'], ['done', 'current'], true) && $step['state'] !== 'upcoming',
                        'bg-hairline' => ! (in_array($pipeline['steps'][$loop->index - 1]['state'], ['done', 'current'], true) && $step['state'] !== 'upcoming'),
                    ]); ?>"></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (! ($loop->last)): ?>
                    <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                        'absolute left-1/2 right-0 top-3.5 h-px',
                        'bg-ink' => $step['state'] === 'done',
                        'bg-hairline' => $step['state'] !== 'done',
                    ]); ?>"></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="relative flex flex-col items-center px-1">
                    <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                        'flex h-7 w-7 items-center justify-center rounded-full text-[11px] font-semibold',
                        'bg-ink text-paper' => in_array($step['state'], ['done', 'current'], true),
                        'ring-4 ring-ink/10' => $step['state'] === 'current',
                        'border border-hairline bg-paper text-muted' => $step['state'] === 'upcoming',
                        'bg-red-700 text-paper' => $step['state'] === 'stopped',
                    ]); ?>">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($step['state'] === 'done'): ?>
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-7.2 7.2a1 1 0 0 1-1.4 0L3.3 9.1a1 1 0 1 1 1.4-1.4l4.1 4.1 6.5-6.5a1 1 0 0 1 1.4 0Z" clip-rule="evenodd" />
                            </svg>
                        <?php elseif($step['state'] === 'stopped'): ?>
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.3 5.3a1 1 0 0 1 1.4 0L10 8.6l3.3-3.3a1 1 0 1 1 1.4 1.4L11.4 10l3.3 3.3a1 1 0 0 1-1.4 1.4L10 11.4l-3.3 3.3a1 1 0 0 1-1.4-1.4L8.6 10 5.3 6.7a1 1 0 0 1 0-1.4Z" clip-rule="evenodd" />
                            </svg>
                        <?php else: ?>
                            <?php echo e($loop->iteration); ?>

                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </span>
                    <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                        'mt-2 text-center text-[10px] font-medium leading-tight sm:text-xs',
                        'text-ink' => $step['state'] !== 'upcoming',
                        'text-muted' => $step['state'] === 'upcoming',
                    ]); ?>"><?php echo e($step['label']); ?></span>
                </div>
            </li>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </ol>

    <div class="grid gap-3 rounded-xl bg-subtle/70 px-4 py-3 sm:grid-cols-2">
        <div>
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Now')); ?></p>
            <p class="mt-1 text-sm font-medium text-ink"><?php echo e($pipeline['now']); ?></p>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pipeline['viewed_on'] && $application->status->value !== 'submitted'): ?>
                <p class="mt-1 text-xs text-muted"><?php echo e(__('Employer viewed :when', ['when' => $pipeline['viewed_on']])); ?></p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div>
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Next')); ?></p>
            <p class="mt-1 text-sm text-ink"><?php echo e($pipeline['next']); ?></p>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/components/student/application-pipeline.blade.php ENDPATH**/ ?>