<?php # [BlazeVersion]:{v3} ?>
<div class="mx-auto w-full max-w-3xl space-y-6">
    <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0 space-y-1.5">
            <h1 class="text-2xl font-semibold tracking-tight text-ink"><?php echo e(__('Class Routine')); ?></h1>
            <p class="max-w-xl text-sm leading-relaxed text-muted">
                <?php echo e(__('Publish one timetable for the whole institute. Pick the year and session, then upload a CSV.')); ?>

            </p>
        </div>
        <a
            href="<?php echo e(route('institute.academic.calendar')); ?>"
            wire:navigate
            class="inline-flex shrink-0 items-center justify-center rounded-lg border border-hairline px-3.5 py-2.5 font-mono text-[11px] text-ink transition-colors hover:border-ink"
        >
            <?php echo e(__('View calendar')); ?>

        </a>
    </header>

    
    <nav aria-label="<?php echo e(__('Upload steps')); ?>" class="overflow-x-auto">
        <ol class="flex min-w-max items-center gap-2 font-mono text-[10px] uppercase tracking-wider text-muted">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                1 => __('Choose session'),
                2 => __('Attach CSV'),
                3 => __('Published'),
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <li class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                    'flex items-center gap-1.5 rounded-full px-2.5 py-1',
                    'bg-ink text-paper' => $step === $n,
                    'bg-subtle text-ink' => $step > $n,
                ]); ?>">
                    <span class="tabular-nums"><?php echo e($n); ?></span>
                    <span><?php echo e($label); ?></span>
                </li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($n < 3): ?>
                    <li class="text-hairline" aria-hidden="true">→</li>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </ol>
    </nav>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($uploadSucceeded && $uploadMessage): ?>
        <div class="rounded-2xl border border-ink/20 bg-ink px-5 py-4 text-paper" role="status">
            <p class="text-sm font-medium"><?php echo e($uploadMessage); ?></p>
            <div class="mt-3 flex flex-wrap gap-2">
                <a
                    href="<?php echo e(route('institute.academic.calendar')); ?>"
                    wire:navigate
                    class="inline-flex rounded-lg bg-paper px-3.5 py-2 font-mono text-[11px] text-ink"
                >
                    <?php echo e(__('Open Academic calendar')); ?>

                </a>
                <button
                    type="button"
                    wire:click="$set('uploadSucceeded', false)"
                    class="inline-flex rounded-lg border border-paper/40 px-3.5 py-2 font-mono text-[11px] text-paper/90 hover:border-paper"
                >
                    <?php echo e(__('Upload another')); ?>

                </button>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sessions->isEmpty()): ?>
        <section class="rounded-2xl border border-dashed border-hairline bg-paper px-6 py-12 text-center">
            <p class="text-base font-medium text-ink"><?php echo e(__('No teaching sessions yet')); ?></p>
            <p class="mx-auto mt-2 max-w-md text-sm text-muted">
                <?php echo e(__('Create Winter, Spring, or other teaching sessions before uploading a routine.')); ?>

            </p>
            <a
                href="<?php echo e(route('institute.academic.courses')); ?>"
                wire:navigate
                class="mt-5 inline-flex rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper"
            >
                <?php echo e(__('Go to Sessions & Programs')); ?>

            </a>
        </section>
    <?php else: ?>
        <section class="rounded-2xl border border-hairline bg-paper p-5 sm:p-6 space-y-6">
            <form wire:submit="uploadRoutine" class="space-y-6">
                
                <div class="space-y-3">
                    <div class="flex items-baseline justify-between gap-3">
                        <h2 class="text-sm font-semibold text-ink"><?php echo e(__('1. Year & session')); ?></h2>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($previewLabel): ?>
                            <p class="text-right font-mono text-[11px] text-muted"><?php echo e($previewLabel); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <?php if (isset($component)) { $__componentOriginal306f477fe089d4f950325a3d0a498c1c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal306f477fe089d4f950325a3d0a498c1c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.label','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(__('Year')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal306f477fe089d4f950325a3d0a498c1c)): ?>
<?php $attributes = $__attributesOriginal306f477fe089d4f950325a3d0a498c1c; ?>
<?php unset($__attributesOriginal306f477fe089d4f950325a3d0a498c1c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal306f477fe089d4f950325a3d0a498c1c)): ?>
<?php $component = $__componentOriginal306f477fe089d4f950325a3d0a498c1c; ?>
<?php unset($__componentOriginal306f477fe089d4f950325a3d0a498c1c); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal6d9a7267b666881fecdbfee497fb9618 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6d9a7267b666881fecdbfee497fb9618 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.nice-select','data' => ['model' => 'sessionYear','value' => $sessionYear,'options' => $yearOptions,'placeholder' => ''.e(__('Select year')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.nice-select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['model' => 'sessionYear','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sessionYear),'options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($yearOptions),'placeholder' => ''.e(__('Select year')).'']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6d9a7267b666881fecdbfee497fb9618)): ?>
<?php $attributes = $__attributesOriginal6d9a7267b666881fecdbfee497fb9618; ?>
<?php unset($__attributesOriginal6d9a7267b666881fecdbfee497fb9618); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6d9a7267b666881fecdbfee497fb9618)): ?>
<?php $component = $__componentOriginal6d9a7267b666881fecdbfee497fb9618; ?>
<?php unset($__componentOriginal6d9a7267b666881fecdbfee497fb9618); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal8a61cf4ce6144d9e2012fbc98db0155f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8a61cf4ce6144d9e2012fbc98db0155f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.error','data' => ['name' => 'sessionYear']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'sessionYear']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8a61cf4ce6144d9e2012fbc98db0155f)): ?>
<?php $attributes = $__attributesOriginal8a61cf4ce6144d9e2012fbc98db0155f; ?>
<?php unset($__attributesOriginal8a61cf4ce6144d9e2012fbc98db0155f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8a61cf4ce6144d9e2012fbc98db0155f)): ?>
<?php $component = $__componentOriginal8a61cf4ce6144d9e2012fbc98db0155f; ?>
<?php unset($__componentOriginal8a61cf4ce6144d9e2012fbc98db0155f); ?>
<?php endif; ?>
                            <p class="mt-1.5 text-xs text-muted"><?php echo e(__('Year the session starts.')); ?></p>
                        </div>
                        <div>
                            <?php if (isset($component)) { $__componentOriginal306f477fe089d4f950325a3d0a498c1c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal306f477fe089d4f950325a3d0a498c1c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.label','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(__('Session')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal306f477fe089d4f950325a3d0a498c1c)): ?>
<?php $attributes = $__attributesOriginal306f477fe089d4f950325a3d0a498c1c; ?>
<?php unset($__attributesOriginal306f477fe089d4f950325a3d0a498c1c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal306f477fe089d4f950325a3d0a498c1c)): ?>
<?php $component = $__componentOriginal306f477fe089d4f950325a3d0a498c1c; ?>
<?php unset($__componentOriginal306f477fe089d4f950325a3d0a498c1c); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal6d9a7267b666881fecdbfee497fb9618 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6d9a7267b666881fecdbfee497fb9618 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.nice-select','data' => ['model' => 'academicSessionId','value' => $academicSessionId,'options' => $sessionOptions,'placeholder' => ''.e(__('Select session')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.nice-select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['model' => 'academicSessionId','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($academicSessionId),'options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sessionOptions),'placeholder' => ''.e(__('Select session')).'']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6d9a7267b666881fecdbfee497fb9618)): ?>
<?php $attributes = $__attributesOriginal6d9a7267b666881fecdbfee497fb9618; ?>
<?php unset($__attributesOriginal6d9a7267b666881fecdbfee497fb9618); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6d9a7267b666881fecdbfee497fb9618)): ?>
<?php $component = $__componentOriginal6d9a7267b666881fecdbfee497fb9618; ?>
<?php unset($__componentOriginal6d9a7267b666881fecdbfee497fb9618); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal8a61cf4ce6144d9e2012fbc98db0155f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8a61cf4ce6144d9e2012fbc98db0155f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.error','data' => ['name' => 'academicSessionId']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'academicSessionId']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8a61cf4ce6144d9e2012fbc98db0155f)): ?>
<?php $attributes = $__attributesOriginal8a61cf4ce6144d9e2012fbc98db0155f; ?>
<?php unset($__attributesOriginal8a61cf4ce6144d9e2012fbc98db0155f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8a61cf4ce6144d9e2012fbc98db0155f)): ?>
<?php $component = $__componentOriginal8a61cf4ce6144d9e2012fbc98db0155f; ?>
<?php unset($__componentOriginal8a61cf4ce6144d9e2012fbc98db0155f); ?>
<?php endif; ?>
                        </div>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($existing): ?>
                        <div class="flex items-start gap-3 rounded-xl bg-subtle/60 px-3.5 py-3 text-sm">
                            <div class="min-w-0 flex-1">
                                <p class="font-medium text-ink"><?php echo e(__('Already published')); ?></p>
                                <p class="mt-0.5 text-muted">
                                    <?php echo e(__(':count class slots on file. A new upload replaces them.', ['count' => $existing->slots_count])); ?>

                                </p>
                            </div>
                        </div>
                    <?php elseif($previewWindow): ?>
                        <p class="rounded-xl bg-subtle/40 px-3.5 py-2.5 text-sm text-muted">
                            <?php echo e(__('No routine for this window yet — ready for first publish.')); ?>

                        </p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                
                <div class="space-y-3 border-t border-hairline pt-6">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                        <h2 class="text-sm font-semibold text-ink"><?php echo e(__('2. Routine file')); ?></h2>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" wire:click="downloadTemplate" class="font-mono text-[11px] text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">
                                <?php echo e(__('Template')); ?>

                            </button>
                            <button type="button" wire:click="downloadDemo" class="font-mono text-[11px] text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">
                                <?php echo e(__('Demo file')); ?>

                            </button>
                            <button type="button" wire:click="downloadFormatGuide" class="font-mono text-[11px] text-muted underline decoration-hairline underline-offset-2 hover:text-ink hover:decoration-ink">
                                <?php echo e(__('Format guide')); ?>

                            </button>
                        </div>
                    </div>

                    <label
                        class="group relative flex cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border border-dashed border-hairline bg-subtle/30 px-4 py-10 text-center transition-colors hover:border-ink hover:bg-subtle/50"
                    >
                        <input
                            type="file"
                            wire:model="routineFile"
                            accept=".csv,text/csv"
                            class="absolute inset-0 cursor-pointer opacity-0"
                        />
                        <span class="font-mono text-[11px] uppercase tracking-wider text-muted"><?php echo e(__('CSV')); ?></span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($routineFile): ?>
                            <span class="text-sm font-medium text-ink"><?php echo e($routineFile->getClientOriginalName()); ?></span>
                            <span class="text-xs text-muted"><?php echo e(__('Click to choose a different file')); ?></span>
                        <?php else: ?>
                            <span class="text-sm font-medium text-ink"><?php echo e(__('Drop a CSV here or click to browse')); ?></span>
                            <span class="max-w-xs text-xs text-muted">
                                <?php echo e(__('Header: day, start_time, end_time, course_code, course_title, location')); ?>

                            </span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </label>

                    <div wire:loading wire:target="routineFile" class="text-xs text-muted"><?php echo e(__('Reading file…')); ?></div>
                    <?php if (isset($component)) { $__componentOriginal8a61cf4ce6144d9e2012fbc98db0155f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8a61cf4ce6144d9e2012fbc98db0155f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.error','data' => ['name' => 'routineFile']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'routineFile']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8a61cf4ce6144d9e2012fbc98db0155f)): ?>
<?php $attributes = $__attributesOriginal8a61cf4ce6144d9e2012fbc98db0155f; ?>
<?php unset($__attributesOriginal8a61cf4ce6144d9e2012fbc98db0155f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8a61cf4ce6144d9e2012fbc98db0155f)): ?>
<?php $component = $__componentOriginal8a61cf4ce6144d9e2012fbc98db0155f; ?>
<?php unset($__componentOriginal8a61cf4ce6144d9e2012fbc98db0155f); ?>
<?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($routineFile): ?>
                        <button
                            type="button"
                            wire:click="clearFile"
                            class="font-mono text-[11px] text-muted hover:text-ink"
                        >
                            <?php echo e(__('Remove file')); ?>

                        </button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                
                <div class="flex flex-col gap-3 border-t border-hairline pt-6 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-muted">
                        <?php echo e(__('One file covers every programme for this session. Rooms stay Career Office only.')); ?>

                    </p>
                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        wire:target="uploadRoutine,routineFile"
                        class="inline-flex items-center justify-center rounded-lg bg-ink px-5 py-2.5 font-mono text-xs text-paper transition-opacity hover:opacity-90 disabled:opacity-50"
                    >
                        <span wire:loading.remove wire:target="uploadRoutine"><?php echo e(__('Publish routine')); ?></span>
                        <span wire:loading wire:target="uploadRoutine"><?php echo e(__('Publishing…')); ?></span>
                    </button>
                </div>
            </form>
        </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recent->isNotEmpty()): ?>
        <section class="space-y-3">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-sm font-semibold text-ink"><?php echo e(__('Recent publishes')); ?></h2>
                <a href="<?php echo e(route('institute.academic.calendar')); ?>" wire:navigate class="font-mono text-[11px] text-muted hover:text-ink">
                    <?php echo e(__('Calendar')); ?> →
                </a>
            </div>
            <ul class="divide-y divide-hairline overflow-hidden rounded-2xl border border-hairline bg-paper">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <li class="flex flex-col gap-1 px-4 py-3.5 sm:flex-row sm:items-center sm:justify-between" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'recent-'.e($row->id).''; ?>wire:key="recent-<?php echo e($row->id); ?>">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-ink">
                                <?php echo e($row->academicSession?->name); ?> <?php echo e($row->session_year); ?>

                            </p>
                            <p class="mt-0.5 font-mono text-[11px] text-muted">
                                <?php echo e(Carbon\Carbon::parse($row->window_starts_on)->format('M j')); ?>

                                –
                                <?php echo e(Carbon\Carbon::parse($row->window_ends_on)->format('M j, Y')); ?>

                            </p>
                        </div>
                        <div class="shrink-0 text-left sm:text-right">
                            <p class="font-mono text-[11px] tabular-nums text-ink"><?php echo e(__(':n slots', ['n' => $row->slots_count])); ?></p>
                            <p class="font-mono text-[10px] text-muted"><?php echo e($row->uploaded_at?->diffForHumans()); ?></p>
                        </div>
                    </li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </ul>
        </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/institute/academic/class-routine.blade.php ENDPATH**/ ?>