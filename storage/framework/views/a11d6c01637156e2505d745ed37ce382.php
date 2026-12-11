<?php # [BlazeVersion]:{v3} ?>
<?php
    use Filament\Support\Enums\IconSize;
    use Filament\Support\Facades\FilamentAsset;
    use Filament\Support\Icons\Heroicon;
    use Illuminate\Support\Js;

    $renderer = $this->getRenderer();
    $rendererConfiguration = $this->getRendererConfiguration();
?>

<?php if (isset($component)) { $__componentOriginalb525200bfa976483b4eaa0b7685c6e24 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb525200bfa976483b4eaa0b7685c6e24 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament-widgets::components.widget','data' => ['class' => 'fi-wi-js']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament-widgets::widget'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'fi-wi-js']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <?php if (isset($component)) { $__componentOriginalee08b1367eba38734199cf7829b1d1e9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee08b1367eba38734199cf7829b1d1e9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.section.index','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <div
            <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = ''.e($this->getId() . '.renderer.' . md5((string) $renderer)).'.loading'; ?>wire:key="<?php echo e($this->getId() . '.renderer.' . md5((string) $renderer)); ?>.loading"
            x-data="{ isLoading: true }"
            x-on:async-component-ready.stop="isLoading = false"
            x-bind:data-loading="isLoading"
            data-loading="true"
            class="fi-async-component"
        >
            <div
                x-show="isLoading"
                role="status"
                aria-live="polite"
                aria-busy="true"
                x-bind:aria-busy="isLoading ? 'true' : 'false'"
                class="fi-async-component-loading"
            >
                <span class="fi-sr-only">
                    <?php echo e(__('filament::loading.label')); ?>

                </span>

                <div aria-hidden="true" class="fi-loading-placeholder-content">
                    <?php echo e($this->getLoadingPlaceholder() ?? view('filament::components.loading-placeholder')); ?>

                </div>
            </div>
            <div
                <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = ''.e($this->getId() . '.renderer.' . md5((string) $renderer)).''; ?>wire:key="<?php echo e($this->getId() . '.renderer.' . md5((string) $renderer)); ?>"
                x-bind:inert="isLoading"
                x-bind:aria-hidden="isLoading"
                inert
                aria-hidden="true"
                class="fi-async-component-content"
                x-load
                x-load-src="<?php echo e(FilamentAsset::getAlpineComponentSrc('js-widget', 'filament/widgets')); ?>"
                x-data="jsWidgetComponent({
                            renderer: <?php echo e((string) Js::from($renderer)); ?>,
                            rendererConfiguration: JSON.parse(
                                $el.querySelector('[data-renderer-configuration]').dataset
                                    .rendererConfiguration,
                            ),
                        })"
            >
                
                <span
                    hidden
                    <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = ''.e($this->getId() . '.renderer-configuration.' . md5(json_encode($rendererConfiguration))).''; ?>wire:key="<?php echo e($this->getId() . '.renderer-configuration.' . md5(json_encode($rendererConfiguration))); ?>"
                    data-renderer-configuration="<?php echo e(json_encode($rendererConfiguration)); ?>"
                    x-init="updateRendererConfiguration(JSON.parse($el.dataset.rendererConfiguration))"
                ></span>
                <div wire:ignore x-ref="host"></div>
                <p
                    x-cloak
                    x-show="hasError"
                    role="alert"
                    class="fi-async-component-error"
                >
                    <?php echo e(\Filament\Support\generate_icon_html(Heroicon::ExclamationCircle, size: IconSize::Small)); ?>

                    <span>
                        <?php echo e(__('filament::loading.error')); ?>

                    </span>
                </p>
            </div>
        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalee08b1367eba38734199cf7829b1d1e9)): ?>
<?php $attributes = $__attributesOriginalee08b1367eba38734199cf7829b1d1e9; ?>
<?php unset($__attributesOriginalee08b1367eba38734199cf7829b1d1e9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalee08b1367eba38734199cf7829b1d1e9)): ?>
<?php $component = $__componentOriginalee08b1367eba38734199cf7829b1d1e9; ?>
<?php unset($__componentOriginalee08b1367eba38734199cf7829b1d1e9); ?>
<?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb525200bfa976483b4eaa0b7685c6e24)): ?>
<?php $attributes = $__attributesOriginalb525200bfa976483b4eaa0b7685c6e24; ?>
<?php unset($__attributesOriginalb525200bfa976483b4eaa0b7685c6e24); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb525200bfa976483b4eaa0b7685c6e24)): ?>
<?php $component = $__componentOriginalb525200bfa976483b4eaa0b7685c6e24; ?>
<?php unset($__componentOriginalb525200bfa976483b4eaa0b7685c6e24); ?>
<?php endif; ?>
<?php /**PATH C:\laragon\www\studentsjob\vendor\filament\widgets\resources\views\js-widget.blade.php ENDPATH**/ ?>