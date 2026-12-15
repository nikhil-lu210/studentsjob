<?php # [BlazeVersion]:{v3} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['listing', 'audience' => 'student']));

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

foreach (array_filter((['listing', 'audience' => 'student']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->isFilled()): ?>
    <section <?php echo e($attributes->class('rounded-2xl border border-hairline bg-paper px-5 py-4 text-sm shadow-card')); ?>>
        <p class="font-semibold text-ink"><?php echo e(__('This role is full')); ?></p>
        <p class="mt-1 text-muted">
            <?php echo e(__(':hired of :places people have accepted, so no places are left.', [
                'hired' => $listing->hiredCount(),
                'places' => $listing->positions_to_fill,
            ])); ?>

        </p>
        <ul class="mt-3 space-y-1.5 text-ink">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($audience === 'employer'): ?>
                <li><?php echo e(__('Students can open this page and read that it is full.')); ?></li>
                <li><?php echo e(__('You can review people who already applied, and you can turn an application down.')); ?></li>
                <li><?php echo e(__('You cannot send another offer until a place opens.')); ?></li>
            <?php elseif($audience === 'institute'): ?>
                <li><?php echo e(__('Students can open this page. They cannot apply.')); ?></li>
                <li><?php echo e(__('Someone who already has an offer cannot accept it.')); ?></li>
                <li><?php echo e(__('The employer cannot send another offer until a place opens.')); ?></li>
            <?php else: ?>
                <li><?php echo e(__('You can read this role.')); ?></li>
                <li><?php echo e(__('You cannot apply.')); ?></li>
                <li><?php echo e(__('If you already have an offer, you cannot accept it. You can decline it.')); ?></li>
                <li><?php echo e(__('If you are already hired, your place stays.')); ?></li>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </ul>
    </section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/components/job/filled-notice.blade.php ENDPATH**/ ?>