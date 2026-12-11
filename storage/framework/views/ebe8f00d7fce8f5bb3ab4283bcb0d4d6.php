<?php # [BlazeVersion]:{v3} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'sidebar' => false,
]));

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

foreach (array_filter(([
    'sidebar' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sidebar): ?>
    <?php if (!function_exists('_615f50e533b725d8e8b2519d37310a47')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/sidebar/brand.blade.php'); } ?>
<?php if (isset($__slots615f50e533b725d8e8b2519d37310a47)) { $__slotsStack615f50e533b725d8e8b2519d37310a47[] = $__slots615f50e533b725d8e8b2519d37310a47; } ?>
<?php if (isset($__data615f50e533b725d8e8b2519d37310a47)) { $__dataStack615f50e533b725d8e8b2519d37310a47[] = $__data615f50e533b725d8e8b2519d37310a47; } ?>
<?php $__data615f50e533b725d8e8b2519d37310a47 = ['name' => config('app.name', 'Laravel'),'attributes' => $attributes]; ?>
<?php $__slots615f50e533b725d8e8b2519d37310a47 = []; ?>
<?php $__blaze->pushData($__data615f50e533b725d8e8b2519d37310a47); ?>
<?php ob_start(); ?>
         <?php ob_start(); ?>
            <?php if (isset($component)) { $__componentOriginal159d6670770cb479b1921cea6416c26c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal159d6670770cb479b1921cea6416c26c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-logo-icon','data' => ['class' => 'size-5 fill-current text-white dark:text-black']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-logo-icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'size-5 fill-current text-white dark:text-black']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal159d6670770cb479b1921cea6416c26c)): ?>
<?php $attributes = $__attributesOriginal159d6670770cb479b1921cea6416c26c; ?>
<?php unset($__attributesOriginal159d6670770cb479b1921cea6416c26c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal159d6670770cb479b1921cea6416c26c)): ?>
<?php $component = $__componentOriginal159d6670770cb479b1921cea6416c26c; ?>
<?php unset($__componentOriginal159d6670770cb479b1921cea6416c26c); ?>
<?php endif; ?>
        <?php $__slots615f50e533b725d8e8b2519d37310a47['logo'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), ['class' => 'flex aspect-square size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground']); ?>
    <?php $__slots615f50e533b725d8e8b2519d37310a47['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots615f50e533b725d8e8b2519d37310a47); ?>
<?php _615f50e533b725d8e8b2519d37310a47($__blaze, $__data615f50e533b725d8e8b2519d37310a47, $__blaze->mergeAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__data615f50e533b725d8e8b2519d37310a47['name']), 'attributes' => $__data615f50e533b725d8e8b2519d37310a47['attributes']]), $__slots615f50e533b725d8e8b2519d37310a47, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack615f50e533b725d8e8b2519d37310a47)) { $__slots615f50e533b725d8e8b2519d37310a47 = array_pop($__slotsStack615f50e533b725d8e8b2519d37310a47); } ?>
<?php if (! empty($__dataStack615f50e533b725d8e8b2519d37310a47)) { $__data615f50e533b725d8e8b2519d37310a47 = array_pop($__dataStack615f50e533b725d8e8b2519d37310a47); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php if (!function_exists('_2ca48673f5c0928a4255ec97866e879b')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/brand.blade.php'); } ?>
<?php if (isset($__slots2ca48673f5c0928a4255ec97866e879b)) { $__slotsStack2ca48673f5c0928a4255ec97866e879b[] = $__slots2ca48673f5c0928a4255ec97866e879b; } ?>
<?php if (isset($__data2ca48673f5c0928a4255ec97866e879b)) { $__dataStack2ca48673f5c0928a4255ec97866e879b[] = $__data2ca48673f5c0928a4255ec97866e879b; } ?>
<?php $__data2ca48673f5c0928a4255ec97866e879b = ['name' => config('app.name', 'Laravel'),'attributes' => $attributes]; ?>
<?php $__slots2ca48673f5c0928a4255ec97866e879b = []; ?>
<?php $__blaze->pushData($__data2ca48673f5c0928a4255ec97866e879b); ?>
<?php ob_start(); ?>
         <?php ob_start(); ?>
            <?php if (isset($component)) { $__componentOriginal159d6670770cb479b1921cea6416c26c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal159d6670770cb479b1921cea6416c26c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-logo-icon','data' => ['class' => 'size-5 fill-current text-white dark:text-black']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-logo-icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'size-5 fill-current text-white dark:text-black']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal159d6670770cb479b1921cea6416c26c)): ?>
<?php $attributes = $__attributesOriginal159d6670770cb479b1921cea6416c26c; ?>
<?php unset($__attributesOriginal159d6670770cb479b1921cea6416c26c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal159d6670770cb479b1921cea6416c26c)): ?>
<?php $component = $__componentOriginal159d6670770cb479b1921cea6416c26c; ?>
<?php unset($__componentOriginal159d6670770cb479b1921cea6416c26c); ?>
<?php endif; ?>
        <?php $__slots2ca48673f5c0928a4255ec97866e879b['logo'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), ['class' => 'flex aspect-square size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground']); ?>
    <?php $__slots2ca48673f5c0928a4255ec97866e879b['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots2ca48673f5c0928a4255ec97866e879b); ?>
<?php _2ca48673f5c0928a4255ec97866e879b($__blaze, $__data2ca48673f5c0928a4255ec97866e879b, $__blaze->mergeAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__data2ca48673f5c0928a4255ec97866e879b['name']), 'attributes' => $__data2ca48673f5c0928a4255ec97866e879b['attributes']]), $__slots2ca48673f5c0928a4255ec97866e879b, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack2ca48673f5c0928a4255ec97866e879b)) { $__slots2ca48673f5c0928a4255ec97866e879b = array_pop($__slotsStack2ca48673f5c0928a4255ec97866e879b); } ?>
<?php if (! empty($__dataStack2ca48673f5c0928a4255ec97866e879b)) { $__data2ca48673f5c0928a4255ec97866e879b = array_pop($__dataStack2ca48673f5c0928a4255ec97866e879b); } ?>
<?php $__blaze->popData(); ?>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/components/app-logo.blade.php ENDPATH**/ ?>