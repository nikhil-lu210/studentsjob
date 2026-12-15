<?php # [BlazeVersion]:{v3} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['user']));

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

foreach (array_filter((['user']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php if (isset($component)) { $__componentOriginald2dd5680f95acb63f2bf356a716472a8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald2dd5680f95acb63f2bf356a716472a8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.portal.modal','data' => ['wire:model' => 'impersonateOpen','title' => __('Login as :name', ['name' => $user->name]),'maxWidth' => 'max-w-md']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('portal.modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model' => 'impersonateOpen','title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Login as :name', ['name' => $user->name])),'maxWidth' => 'max-w-md']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <p class="text-sm leading-relaxed text-ink"><?php echo e(__('Are you sure you want to log in as :name?', ['name' => $user->name])); ?></p>
    <p class="mt-2 text-sm leading-relaxed text-muted"><?php echo e(__('You will use this account until you log out and return to Super Admin.')); ?></p>
     <?php $__env->slot('footer', null, []); ?> 
        <div class="flex flex-wrap justify-end gap-2">
            <button type="button" wire:click="$set('impersonateOpen', false)" class="rounded-lg border border-hairline bg-paper px-3.5 py-2 font-mono text-[11px] hover:border-ink"><?php echo e(__('Cancel')); ?></button>
            <form method="POST" action="<?php echo e(route('admin.impersonate', $user)); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="rounded-lg bg-ink px-3.5 py-2 font-mono text-[11px] text-paper"><?php echo e(__('Yes')); ?></button>
            </form>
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
<?php /**PATH C:\laragon\www\studentsjob\resources\views/components/admin/impersonate-modal.blade.php ENDPATH**/ ?>