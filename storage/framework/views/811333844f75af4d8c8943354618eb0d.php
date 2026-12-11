<?php # [BlazeVersion]:{v3} ?>
<?php
    $totalSteps = 6;
    $inputClass = 'w-full px-3.5 py-2.5 text-sm text-ink bg-paper border border-hairline rounded-lg shadow-soft placeholder:text-neutral-400 focus:border-ink focus:outline-none transition-colors';
    $selectClass = 'w-full px-3.5 py-2.5 text-sm text-ink bg-paper border border-hairline rounded-lg shadow-soft focus:border-ink focus:outline-none transition-colors';
    $checkboxClass = 'rounded border-hairline text-ink focus:ring-ink';
?>

<div class="space-y-5">
    <div class="space-y-2">
        <p class="font-mono text-[11px] uppercase tracking-wider text-muted">
            <?php echo e(__('Step :current of :total', ['current' => $onboardingStep, 'total' => $totalSteps])); ?>

            · <?php echo e($progressPercent); ?>%
        </p>
        <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-ink">
            <?php echo e(__('Complete your student profile')); ?>

        </h1>
        <p class="text-sm text-muted max-w-xl leading-relaxed">
            <?php echo e(__('Finish each step to unlock the student portal. You can save a draft and come back anytime.')); ?>

        </p>
    </div>

    
    <div class="space-y-3" data-test="onboarding-step-nav">
        <div class="h-1.5 w-full overflow-hidden rounded-full bg-hairline">
            <div class="h-full rounded-full bg-ink transition-all duration-300" style="width: <?php echo e($progressPercent); ?>%"></div>
        </div>
        <div class="flex flex-wrap gap-1.5">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $stepLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <button
                    type="button"
                    wire:click="goToStep(<?php echo e($step); ?>)"
                    class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                        'inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-mono transition-all',
                        'border-ink bg-ink text-paper' => $onboardingStep === $step,
                        'border-hairline bg-paper text-ink hover:border-ink' => $onboardingStep !== $step && $onboardingStep > $step,
                        'border-hairline bg-subtle text-muted' => $onboardingStep < $step,
                    ]); ?>"
                    data-test="onboarding-step-<?php echo e($step); ?>"
                >
                    <span><?php echo e(str_pad((string) $step, 2, '0', STR_PAD_LEFT)); ?></span>
                    <span class="hidden sm:inline"><?php echo e($label); ?></span>
                </button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['onboarding'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900"><?php echo e($message); ?></div>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="bg-paper border border-hairline rounded-2xl shadow-card overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-hairline bg-subtle/80">
            <h2 class="text-base font-semibold tracking-tight text-ink">
                <?php echo e($stepLabels[$onboardingStep] ?? ''); ?>

            </h2>
            <p class="mt-1 text-sm text-muted leading-relaxed">
                <?php echo e($stepDescriptions[$onboardingStep] ?? ''); ?>

            </p>
        </div>

        <div class="px-5 sm:px-6 py-5 space-y-5">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($onboardingStep === 1): ?>
                <div class="space-y-4" data-test="onboarding-identity-step">
                    <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('Student status'),'hint' => __('This decides which residence document you need to upload.'),'error' => $errors->first('student_status')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Student status')),'hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('This decides which residence document you need to upload.')),'error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('student_status'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                        <select wire:model.live="student_status" data-test="student-status" class="<?php echo \Illuminate\Support\Arr::toCssClasses([$selectClass, 'border-red-500' => $errors->has('student_status')]); ?>">
                            <option value=""><?php echo e(__('Select status')); ?></option>
                            <option value="cypriot"><?php echo e(__('Cypriot')); ?></option>
                            <option value="eu"><?php echo e(__('EU / EEA')); ?></option>
                            <option value="third_country"><?php echo e(__('Third country')); ?></option>
                        </select>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __($identityFieldLabels['passport_no'] ?? 'Passport or national ID number'),'error' => $errors->first('passport_no')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__($identityFieldLabels['passport_no'] ?? 'Passport or national ID number')),'error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('passport_no'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                            <input
                                type="text"
                                wire:model="passport_no"
                                data-test="passport-no"
                                placeholder="AB1234567"
                                class="<?php echo \Illuminate\Support\Arr::toCssClasses([$inputClass, 'border-red-500' => $errors->has('passport_no')]); ?>"
                            />
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>

                        <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __($identityFieldLabels['student_id'] ?? 'Student ID'),'error' => $errors->first('student_id')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__($identityFieldLabels['student_id'] ?? 'Student ID')),'error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('student_id'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                            <input
                                type="text"
                                wire:model="student_id"
                                data-test="student-id"
                                placeholder="STU-2026-0001"
                                class="<?php echo \Illuminate\Support\Arr::toCssClasses([$inputClass, 'border-red-500' => $errors->has('student_id')]); ?>"
                            />
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('Degree type'),'error' => $errors->first('degree_type_id')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Degree type')),'error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('degree_type_id'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                            <select
                                wire:model.live="degree_type_id"
                                data-test="degree-type"
                                class="<?php echo \Illuminate\Support\Arr::toCssClasses([$inputClass, 'border-red-500' => $errors->has('degree_type_id')]); ?>"
                            >
                                <option value=""><?php echo e(__('Select degree')); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $degreeTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $degree): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($degree->id); ?>"><?php echo e($degree->name); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>

                        <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('Program'),'error' => $errors->first('program_id')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Program')),'error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('program_id'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                            <select
                                wire:model.live="program_id"
                                data-test="program"
                                class="<?php echo \Illuminate\Support\Arr::toCssClasses([$inputClass, 'border-red-500' => $errors->has('program_id')]); ?>"
                            >
                                <option value=""><?php echo e(__('Select program')); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $program): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($program->id); ?>"><?php echo e($program->name); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>

                        <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('Starting session'),'error' => $errors->first('academic_session_id')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Starting session')),'error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('academic_session_id'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                            <select
                                wire:model="academic_session_id"
                                data-test="academic-session"
                                class="<?php echo \Illuminate\Support\Arr::toCssClasses([$inputClass, 'border-red-500' => $errors->has('academic_session_id')]); ?>"
                            >
                                <option value=""><?php echo e(__('Select session')); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $academicSessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($session->id); ?>"><?php echo e($session->name); ?> (<?php echo e($session->rangeLabel()); ?>)</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('Start year'),'error' => $errors->first('start_year')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Start year')),'error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('start_year'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                            <select
                                wire:model="start_year"
                                data-test="start-year"
                                class="<?php echo \Illuminate\Support\Arr::toCssClasses([$inputClass, 'border-red-500' => $errors->has('start_year')]); ?>"
                            >
                                <option value=""><?php echo e(__('Select year')); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $startYearOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($year); ?>"><?php echo e($year); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedProgram): ?>
                            <div class="rounded-xl border border-hairline bg-subtle/50 px-3.5 py-3 text-sm text-muted">
                                <p class="font-mono text-[10px] uppercase tracking-wider"><?php echo e(__('Program length')); ?></p>
                                <p class="mt-1 text-ink">
                                    <?php echo e(__('This program has :count teaching semesters; the last is thesis / no classes.', [
                                        'count' => $selectedProgram->teaching_semester_count,
                                    ])); ?>

                                </p>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __($identityFieldLabels['house_address'] ?? 'House address'),'error' => $errors->first('house_address')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__($identityFieldLabels['house_address'] ?? 'House address')),'error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('house_address'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                        <input
                            type="text"
                            wire:model="house_address"
                            data-test="house-address"
                            placeholder="Street, city, postcode"
                            class="<?php echo \Illuminate\Support\Arr::toCssClasses([$inputClass, 'border-red-500' => $errors->has('house_address')]); ?>"
                        />
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>

                    <div class="grid gap-4 <?php if($residenceDocumentLabel): ?> sm:grid-cols-2 <?php endif; ?>">
                        <div class="rounded-xl border border-hairline bg-subtle/70 p-4 space-y-3" data-test="passport-document-upload">
                            <div>
                                <p class="font-mono text-[11px] uppercase tracking-wider text-muted">
                                    <?php echo e(__($identityFieldLabels['passport_document_path'] ?? 'Passport document')); ?>

                                </p>
                                <p class="mt-1 text-xs text-muted"><?php echo e(__('PDF, JPG or PNG · max 5 MB')); ?></p>
                            </div>
                            <label class="flex cursor-pointer flex-col items-start gap-2 rounded-lg border border-dashed border-hairline bg-paper px-3.5 py-3 hover:border-ink transition-colors">
                                <span class="text-xs font-mono text-ink"><?php echo e(__('Choose file')); ?></span>
                                <input
                                    type="file"
                                    wire:model="passport_document_upload"
                                    accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                                    class="block w-full text-xs text-muted file:mr-3 file:rounded-md file:border-0 file:bg-ink file:px-3 file:py-1.5 file:text-[11px] file:font-mono file:text-paper"
                                />
                            </label>
                            <div wire:loading wire:target="passport_document_upload" class="text-xs text-muted"><?php echo e(__('Uploading…')); ?></div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['passport_document_upload'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-700"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($passport_document_path): ?>
                                <p class="text-xs font-medium text-ink" data-test="passport-document-stored"><?php echo e(__('Document on file')); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($residenceDocumentLabel): ?>
                            <div class="rounded-xl border border-hairline bg-subtle/70 p-4 space-y-3" data-test="residence-document-upload">
                                <div>
                                    <p class="font-mono text-[11px] uppercase tracking-wider text-muted"><?php echo e(__($residenceUploadLabel)); ?></p>
                                    <p class="mt-1 text-xs text-muted"><?php echo e(__('PDF, JPG or PNG · max 5 MB')); ?></p>
                                </div>
                                <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => $residenceDocumentLabel,'error' => $errors->first('residence_doc_no')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($residenceDocumentLabel),'error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('residence_doc_no'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                    <input
                                        type="text"
                                        wire:model="residence_doc_no"
                                        data-test="residence-doc-no"
                                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([$inputClass, 'border-red-500' => $errors->has('residence_doc_no')]); ?>"
                                    />
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
                                <label class="flex cursor-pointer flex-col items-start gap-2 rounded-lg border border-dashed border-hairline bg-paper px-3.5 py-3 hover:border-ink transition-colors">
                                    <span class="text-xs font-mono text-ink"><?php echo e(__('Choose file')); ?></span>
                                    <input
                                        type="file"
                                        wire:model="residence_document_upload"
                                        accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                                        class="block w-full text-xs text-muted file:mr-3 file:rounded-md file:border-0 file:bg-ink file:px-3 file:py-1.5 file:text-[11px] file:font-mono file:text-paper"
                                    />
                                </label>
                                <div wire:loading wire:target="residence_document_upload" class="text-xs text-muted"><?php echo e(__('Uploading…')); ?></div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['residence_document_upload'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-red-700"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($residence_document_path): ?>
                                    <p class="text-xs font-medium text-ink" data-test="residence-document-stored"><?php echo e(__('Document on file')); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            <?php elseif($onboardingStep === 2): ?>
                <div class="space-y-4" data-test="onboarding-education-step">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['educations'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-sm text-red-700"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $educations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="space-y-4 rounded-xl border border-hairline p-4" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'education-'.e($index).''; ?>wire:key="education-<?php echo e($index); ?>">
                            <div class="flex items-center justify-between gap-3">
                                <p class="font-mono text-[11px] uppercase tracking-wider text-muted">
                                    <?php echo e(__('Education :n', ['n' => $index + 1])); ?>

                                </p>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($educations) > 1): ?>
                                    <button type="button" wire:click="removeEducation(<?php echo e($index); ?>)" class="text-xs font-mono text-muted hover:text-ink underline underline-offset-2">
                                        <?php echo e(__('Remove')); ?>

                                    </button>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('Institution'),'error' => $errors->first('educations.'.$index.'.institution')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Institution')),'error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('educations.'.$index.'.institution'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                    <input type="text" wire:model="educations.<?php echo e($index); ?>.institution" class="<?php echo \Illuminate\Support\Arr::toCssClasses([$inputClass, 'border-red-500' => $errors->has('educations.'.$index.'.institution')]); ?>" />
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
                                <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('Programme / degree')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Programme / degree'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                    <input type="text" wire:model="educations.<?php echo e($index); ?>.programme" class="<?php echo e($inputClass); ?>" />
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
                                <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('Level')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Level'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                    <select wire:model="educations.<?php echo e($index); ?>.level" class="<?php echo e($selectClass); ?>">
                                        <option value=""><?php echo e(__('Select level')); ?></option>
                                        <option value="Bachelor"><?php echo e(__('Bachelor')); ?></option>
                                        <option value="Master"><?php echo e(__('Master')); ?></option>
                                        <option value="PhD"><?php echo e(__('PhD')); ?></option>
                                        <option value="Other"><?php echo e(__('Other')); ?></option>
                                    </select>
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
                                <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('Field of study')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Field of study'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                    <input type="text" wire:model="educations.<?php echo e($index); ?>.field_of_study" class="<?php echo e($inputClass); ?>" />
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
                                <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('Start year')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Start year'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                    <input type="number" wire:model="educations.<?php echo e($index); ?>.start_year" class="<?php echo e($inputClass); ?>" placeholder="2024" />
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
                                <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('End year'),'hint' => __('Leave blank if current')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('End year')),'hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Leave blank if current'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                    <input type="number" wire:model="educations.<?php echo e($index); ?>.end_year" class="<?php echo e($inputClass); ?>" placeholder="2026" />
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
                            </div>
                            <div class="flex flex-col gap-2 sm:flex-row sm:gap-6">
                                <label class="inline-flex items-center gap-2 text-sm text-ink">
                                    <input type="checkbox" wire:model="educations.<?php echo e($index); ?>.is_current" class="<?php echo e($checkboxClass); ?>" />
                                    <?php echo e(__('Currently studying here')); ?>

                                </label>
                                <label class="inline-flex items-center gap-2 text-sm text-ink">
                                    <input type="checkbox" wire:model="educations.<?php echo e($index); ?>.is_current_nup_enrolment" class="<?php echo e($checkboxClass); ?>" />
                                    <?php echo e(__('This is my current NUP enrolment')); ?>

                                </label>
                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                    <button type="button" wire:click="addEducation" class="inline-flex items-center gap-2 rounded-xl border border-dashed border-hairline px-4 py-3 text-xs font-mono text-ink hover:border-ink transition-all">
                        + <?php echo e(__('Add another education')); ?>

                    </button>
                </div>
            <?php elseif($onboardingStep === 3): ?>
                <div class="space-y-4" data-test="onboarding-experience-step">
                    <label class="flex items-start gap-3 rounded-xl border border-hairline bg-subtle/70 p-4 cursor-pointer">
                        <input type="checkbox" wire:model.live="has_no_job_experience" data-test="has-no-job-experience" class="<?php echo e($checkboxClass); ?> mt-0.5" />
                        <span>
                            <span class="block text-sm font-medium text-ink"><?php echo e(__('I have no work experience')); ?></span>
                            <span class="mt-0.5 block text-xs text-muted"><?php echo e(__('Skip this step for now if you have not worked yet.')); ?></span>
                        </span>
                    </label>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (! ($has_no_job_experience)): ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $experiences; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="space-y-4 rounded-xl border border-hairline p-4" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'experience-'.e($index).''; ?>wire:key="experience-<?php echo e($index); ?>">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="font-mono text-[11px] uppercase tracking-wider text-muted"><?php echo e(__('Role :n', ['n' => $index + 1])); ?></p>
                                    <button type="button" wire:click="removeExperience(<?php echo e($index); ?>)" class="text-xs font-mono text-muted hover:text-ink underline underline-offset-2"><?php echo e(__('Remove')); ?></button>
                                </div>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('Employer')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Employer'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                        <input type="text" wire:model="experiences.<?php echo e($index); ?>.employer_name" class="<?php echo e($inputClass); ?>" />
                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
                                    <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('Role title')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Role title'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                        <input type="text" wire:model="experiences.<?php echo e($index); ?>.title" class="<?php echo e($inputClass); ?>" />
                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
                                    <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('Start date')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Start date'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                        <input type="date" wire:model="experiences.<?php echo e($index); ?>.start_date" class="<?php echo e($inputClass); ?>" />
                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
                                    <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('End date')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('End date'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                        <input type="date" wire:model="experiences.<?php echo e($index); ?>.end_date" class="<?php echo e($inputClass); ?>" />
                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
                                </div>
                                <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('Description (optional)')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Description (optional)'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                    <textarea wire:model="experiences.<?php echo e($index); ?>.description" rows="3" class="<?php echo e($inputClass); ?>"></textarea>
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
                                <label class="inline-flex items-center gap-2 text-sm text-ink">
                                    <input type="checkbox" wire:model="experiences.<?php echo e($index); ?>.is_current" class="<?php echo e($checkboxClass); ?>" />
                                    <?php echo e(__('I currently work here')); ?>

                                </label>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($experiences) === 0): ?>
                            <p class="text-sm text-muted"><?php echo e(__('Add a role, or tick “no work experience” above.')); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <button type="button" wire:click="addExperience" class="inline-flex items-center gap-2 rounded-xl border border-dashed border-hairline px-4 py-3 text-xs font-mono text-ink hover:border-ink transition-all">
                            + <?php echo e(__('Add experience')); ?>

                        </button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php elseif($onboardingStep === 4): ?>
                <div class="space-y-4" data-test="onboarding-skills-step">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $skills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="grid gap-4 rounded-xl border border-hairline p-4 sm:grid-cols-[1fr_160px_auto] sm:items-end" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'skill-'.e($index).''; ?>wire:key="skill-<?php echo e($index); ?>">
                            <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('Skill or experience')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Skill or experience'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                <input type="text" wire:model="skills.<?php echo e($index); ?>.name" class="<?php echo e($inputClass); ?>" placeholder="Customer service" />
                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('Type')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Type'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                                <select wire:model="skills.<?php echo e($index); ?>.type" class="<?php echo e($selectClass); ?>">
                                    <option value="skill"><?php echo e(__('Skill')); ?></option>
                                    <option value="other_experience"><?php echo e(__('Other experience')); ?></option>
                                </select>
                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($skills) > 1): ?>
                                <button type="button" wire:click="removeSkill(<?php echo e($index); ?>)" class="text-xs font-mono text-muted hover:text-ink underline underline-offset-2 pb-2.5">
                                    <?php echo e(__('Remove')); ?>

                                </button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                    <button type="button" wire:click="addSkill" class="inline-flex items-center gap-2 rounded-xl border border-dashed border-hairline px-4 py-3 text-xs font-mono text-ink hover:border-ink transition-all">
                        + <?php echo e(__('Add skill')); ?>

                    </button>
                </div>
            <?php elseif($onboardingStep === 5): ?>
                <div class="space-y-4" data-test="onboarding-contact-step">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('Phone'),'error' => $errors->first('phone')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Phone')),'error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('phone'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                            <input type="text" wire:model="phone" data-test="contact-phone" class="<?php echo \Illuminate\Support\Arr::toCssClasses([$inputClass, 'border-red-500' => $errors->has('phone')]); ?>" />
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
                        <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('Secondary / WhatsApp'),'error' => $errors->first('secondary_phone')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Secondary / WhatsApp')),'error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('secondary_phone'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                            <input type="text" wire:model="secondary_phone" class="<?php echo \Illuminate\Support\Arr::toCssClasses([$inputClass, 'border-red-500' => $errors->has('secondary_phone')]); ?>" />
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
                        <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('Emergency contact name'),'error' => $errors->first('emergency_contact_name')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Emergency contact name')),'error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('emergency_contact_name'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                            <input type="text" wire:model="emergency_contact_name" class="<?php echo \Illuminate\Support\Arr::toCssClasses([$inputClass, 'border-red-500' => $errors->has('emergency_contact_name')]); ?>" />
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
                        <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('Emergency contact phone'),'error' => $errors->first('emergency_contact_phone')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Emergency contact phone')),'error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('emergency_contact_phone'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                            <input type="text" wire:model="emergency_contact_phone" class="<?php echo \Illuminate\Support\Arr::toCssClasses([$inputClass, 'border-red-500' => $errors->has('emergency_contact_phone')]); ?>" />
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
                    </div>
                    <?php if (isset($component)) { $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.onboarding.field','data' => ['label' => __('Preferred contact method'),'error' => $errors->first('preferred_contact_method')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('onboarding.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Preferred contact method')),'error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('preferred_contact_method'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                        <select wire:model="preferred_contact_method" class="<?php echo \Illuminate\Support\Arr::toCssClasses([$selectClass, 'border-red-500' => $errors->has('preferred_contact_method')]); ?>">
                            <option value=""><?php echo e(__('Select method')); ?></option>
                            <option value="email"><?php echo e(__('Email')); ?></option>
                            <option value="phone"><?php echo e(__('Phone')); ?></option>
                            <option value="whatsapp"><?php echo e(__('WhatsApp')); ?></option>
                        </select>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $attributes = $__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__attributesOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848)): ?>
<?php $component = $__componentOriginal649b3037f9e2e054b2cc44fa09cc7848; ?>
<?php unset($__componentOriginal649b3037f9e2e054b2cc44fa09cc7848); ?>
<?php endif; ?>
                </div>
            <?php else: ?>
                <div class="space-y-5" data-test="onboarding-review-step">
                    <p class="text-sm text-muted leading-relaxed">
                        <?php echo e(__('Submit when everything looks right. Your documents stay under institute review before you can apply for jobs.')); ?>

                    </p>

                    <div class="space-y-3" data-test="identity-review-summary">
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="text-sm font-semibold text-ink"><?php echo e(__('Identity')); ?></h3>
                            <button type="button" wire:click="goToStep(1)" class="text-xs font-mono underline underline-offset-2 text-muted hover:text-ink" data-test="edit-identity">
                                <?php echo e(__('Edit')); ?>

                            </button>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($identityReview) > 0): ?>
                            <dl class="divide-y divide-hairline rounded-xl border border-hairline overflow-hidden">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $identityReview; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <div class="flex flex-col gap-0.5 bg-paper px-4 py-3 sm:flex-row sm:items-baseline sm:justify-between sm:gap-6">
                                        <dt class="text-xs font-mono uppercase tracking-wider text-muted"><?php echo e($item['label']); ?></dt>
                                        <dd class="text-sm text-ink sm:text-right" data-test="review-<?php echo e($item['attribute']); ?>">
                                            <?php echo e($item['value'] ?? __('Not provided')); ?>

                                        </dd>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </dl>
                        <?php else: ?>
                            <p class="text-sm text-muted"><?php echo e(__('No identity details saved yet.')); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                            2 => [__('Education'), count($educations).' '.__('entries')],
                            3 => [__('Experience'), $has_no_job_experience ? __('None declared') : count($experiences).' '.__('roles')],
                            4 => [__('Skills'), count($skills).' '.__('listed')],
                            5 => [__('Contact'), $phone ?: __('Not saved')],
                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step => [$title, $meta]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <button
                                type="button"
                                wire:click="goToStep(<?php echo e($step); ?>)"
                                class="rounded-xl border border-hairline bg-paper px-4 py-3 text-left hover:border-ink transition-all"
                            >
                                <span class="block text-sm font-medium text-ink"><?php echo e($title); ?></span>
                                <span class="mt-1 block text-xs text-muted"><?php echo e($meta); ?> · <?php echo e(__('Edit')); ?></span>
                            </button>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-hairline bg-subtle/50 px-5 sm:px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap gap-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($onboardingStep > 1): ?>
                    <button
                        type="button"
                        wire:click="previousStep"
                        class="inline-flex items-center justify-center rounded-lg border border-hairline bg-paper px-4 py-2.5 text-xs font-mono text-ink shadow-soft hover:border-ink transition-all"
                    >
                        ← <?php echo e(__('Back')); ?>

                    </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <button
                    type="button"
                    wire:click="saveDraft"
                    wire:loading.attr="disabled"
                    class="inline-flex items-center justify-center rounded-lg border border-hairline bg-paper px-4 py-2.5 text-xs font-mono text-muted hover:text-ink hover:border-ink transition-all disabled:opacity-60"
                    data-test="save-onboarding-draft"
                >
                    <span wire:loading.remove wire:target="saveDraft"><?php echo e(__('Save draft')); ?></span>
                    <span wire:loading wire:target="saveDraft"><?php echo e(__('Saving…')); ?></span>
                </button>
            </div>

            <div class="flex flex-wrap gap-2 sm:justify-end">
                <?php
                    $primary = 'inline-flex items-center justify-center rounded-lg bg-ink px-5 py-2.5 text-xs font-mono text-paper shadow-soft hover:bg-neutral-800 transition-all disabled:opacity-60';
                ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($onboardingStep === 1): ?>
                    <button type="button" wire:click="saveIdentity" wire:loading.attr="disabled" class="<?php echo e($primary); ?>" data-test="save-identity">
                        <span wire:loading.remove wire:target="saveIdentity"><?php echo e(__('Continue')); ?> →</span>
                        <span wire:loading wire:target="saveIdentity"><?php echo e(__('Saving…')); ?></span>
                    </button>
                <?php elseif($onboardingStep === 2): ?>
                    <button type="button" wire:click="saveEducations" wire:loading.attr="disabled" class="<?php echo e($primary); ?>" data-test="save-educations">
                        <span wire:loading.remove wire:target="saveEducations"><?php echo e(__('Continue')); ?> →</span>
                        <span wire:loading wire:target="saveEducations"><?php echo e(__('Saving…')); ?></span>
                    </button>
                <?php elseif($onboardingStep === 3): ?>
                    <button type="button" wire:click="saveExperience" wire:loading.attr="disabled" class="<?php echo e($primary); ?>" data-test="save-experience">
                        <span wire:loading.remove wire:target="saveExperience"><?php echo e(__('Continue')); ?> →</span>
                        <span wire:loading wire:target="saveExperience"><?php echo e(__('Saving…')); ?></span>
                    </button>
                <?php elseif($onboardingStep === 4): ?>
                    <button type="button" wire:click="saveSkills" wire:loading.attr="disabled" class="<?php echo e($primary); ?>" data-test="save-skills">
                        <span wire:loading.remove wire:target="saveSkills"><?php echo e(__('Continue')); ?> →</span>
                        <span wire:loading wire:target="saveSkills"><?php echo e(__('Saving…')); ?></span>
                    </button>
                <?php elseif($onboardingStep === 5): ?>
                    <button type="button" wire:click="saveContact" wire:loading.attr="disabled" class="<?php echo e($primary); ?>" data-test="save-contact">
                        <span wire:loading.remove wire:target="saveContact"><?php echo e(__('Continue')); ?> →</span>
                        <span wire:loading wire:target="saveContact"><?php echo e(__('Saving…')); ?></span>
                    </button>
                <?php else: ?>
                    <button type="button" wire:click="submitProfile" wire:loading.attr="disabled" class="<?php echo e($primary); ?>" data-test="submit-onboarding">
                        <span wire:loading.remove wire:target="submitProfile"><?php echo e(__('Submit profile')); ?></span>
                        <span wire:loading wire:target="submitProfile"><?php echo e(__('Submitting…')); ?></span>
                    </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/student/onboarding.blade.php ENDPATH**/ ?>