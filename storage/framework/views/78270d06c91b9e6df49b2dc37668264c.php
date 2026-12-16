<?php # [BlazeVersion]:{v3} ?>
<div class="w-full">
    <h2 class="sr-only"><?php echo e(__('Appearance settings')); ?></h2>

    <?php if (isset($component)) { $__componentOriginal951a5936e8413b65cd052beecc1fba57 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal951a5936e8413b65cd052beecc1fba57 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.settings.layout','data' => ['active' => 'appearance','heading' => __('Appearance'),'subheading' => __('Choose how StudentsJob looks for you.')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('settings.layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['active' => 'appearance','heading' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Appearance')),'subheading' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Choose how StudentsJob looks for you.'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <div
            class="space-y-4"
            x-data="{ appearance: $flux.appearance }"
            x-effect="$flux.appearance = appearance"
        >
            <p class="text-sm text-muted">
                <?php echo e(__('Light is recommended for Career Office and campus portals. Your choice applies immediately — no save needed.')); ?>

            </p>

            <div class="grid gap-2" role="radiogroup" aria-label="<?php echo e(__('Appearance')); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                    'light' => ['label' => __('Light'), 'hint' => __('Clean paper surfaces')],
                    'dark' => ['label' => __('Dark'), 'hint' => __('Dimmed workspace')],
                    'system' => ['label' => __('System'), 'hint' => __('Match your device')],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <label
                        class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border px-4 py-3 transition-colors"
                        :class="appearance === '<?php echo e($value); ?>' ? 'border-ink bg-subtle' : 'border-hairline bg-paper hover:border-ink'"
                    >
                        <span>
                            <span class="block text-sm font-medium text-ink"><?php echo e($meta['label']); ?></span>
                            <span class="mt-0.5 block text-xs text-muted"><?php echo e($meta['hint']); ?></span>
                        </span>
                        <input
                            type="radio"
                            name="appearance"
                            value="<?php echo e($value); ?>"
                            x-model="appearance"
                            class="rounded-full border-hairline text-ink focus:ring-ink"
                        />
                    </label>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>

            <p class="rounded-lg border border-hairline bg-subtle px-3.5 py-2.5 text-xs text-muted">
                <?php echo e(__('To update your name, email, or password, open the Profile or Security tabs.')); ?>

            </p>
        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal951a5936e8413b65cd052beecc1fba57)): ?>
<?php $attributes = $__attributesOriginal951a5936e8413b65cd052beecc1fba57; ?>
<?php unset($__attributesOriginal951a5936e8413b65cd052beecc1fba57); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal951a5936e8413b65cd052beecc1fba57)): ?>
<?php $component = $__componentOriginal951a5936e8413b65cd052beecc1fba57; ?>
<?php unset($__componentOriginal951a5936e8413b65cd052beecc1fba57); ?>
<?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/settings/appearance.blade.php ENDPATH**/ ?>