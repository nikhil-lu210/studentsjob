<?php # [BlazeVersion]:{v3} ?>
<div class="mx-auto w-full max-w-6xl space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-ink"><?php echo e(__('Academic calendar')); ?></h1>
            <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-muted">
                <?php echo e(__('Weekly view of the class routine for the current teaching session.')); ?>

            </p>
        </div>
        <a
            href="<?php echo e(route('institute.academic.class-routine')); ?>"
            wire:navigate
            class="inline-flex shrink-0 items-center justify-center rounded-lg border border-hairline px-3.5 py-2 font-mono text-[11px] text-ink transition-colors hover:border-ink"
        >
            <?php echo e(__('Manage Class Routine')); ?>

        </a>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($current['status'] === 'no_sessions'): ?>
        <section class="rounded-xl border border-hairline bg-paper p-6">
            <p class="text-sm text-muted">
                <?php echo e(__('No academic sessions configured yet.')); ?>

                <a href="<?php echo e(route('institute.academic.courses')); ?>" wire:navigate class="font-medium text-ink underline decoration-hairline underline-offset-2"><?php echo e(__('Sessions & Programs')); ?></a>
            </p>
        </section>
    <?php elseif($current['status'] === 'break'): ?>
        <section class="rounded-xl border border-hairline bg-paper p-6 space-y-2">
            <h2 class="text-base font-semibold text-ink"><?php echo e(__('Break period')); ?></h2>
            <p class="text-sm text-muted">
                <?php echo e(__('There is no teaching session in progress today, so there is no class routine to show on the calendar.')); ?>

            </p>
        </section>
    <?php else: ?>
        <section class="rounded-xl border border-hairline bg-paper p-5 sm:p-6 space-y-4">
            <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Current session')); ?></p>
                    <h2 class="text-lg font-semibold text-ink">
                        <?php echo e($current['session']->name); ?> <?php echo e($current['session_year']); ?>

                    </h2>
                    <p class="mt-1 font-mono text-xs text-muted">
                        <?php echo e($current['window']['starts_on']); ?> → <?php echo e($current['window']['ends_on']); ?>

                    </p>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($current['routine']): ?>
                    <p class="font-mono text-[11px] text-muted">
                        <?php echo e(__(':count class slots published', ['count' => $current['routine']->slots->count()])); ?>

                    </p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! $current['routine']): ?>
                <div class="rounded-lg border border-dashed border-hairline bg-subtle/40 px-4 py-8 text-center">
                    <p class="text-sm text-muted"><?php echo e(__('No class routine published for this session yet.')); ?></p>
                    <a
                        href="<?php echo e(route('institute.academic.class-routine')); ?>"
                        wire:navigate
                        class="mt-3 inline-flex rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper"
                    >
                        <?php echo e(__('Upload Class Routine')); ?>

                    </a>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <div class="min-w-[720px] grid grid-cols-7 gap-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $days; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="min-h-[12rem] rounded-lg border border-hairline bg-subtle/30 p-2">
                                <p class="mb-2 font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__($day)); ?></p>
                                <ul class="space-y-2">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $slotsByDay[$day]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <li class="rounded-md border border-hairline bg-paper px-2 py-1.5 text-xs">
                                            <p class="font-mono text-[10px] text-muted">
                                                <?php echo e(\Illuminate\Support\Str::substr((string) $slot->start_time, 0, 5)); ?>

                                                –
                                                <?php echo e(\Illuminate\Support\Str::substr((string) $slot->end_time, 0, 5)); ?>

                                            </p>
                                            <p class="mt-0.5 font-medium text-ink">
                                                <?php echo e($slot->course_title ?: ($slot->course_code ?: __('Class'))); ?>

                                            </p>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($slot->course_code && $slot->course_title): ?>
                                                <p class="text-[10px] text-muted"><?php echo e($slot->course_code); ?></p>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </li>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        <li class="text-[11px] text-muted"><?php echo e(__('—')); ?></li>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </ul>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
                <p class="text-xs text-muted">
                    <?php echo e(__('Room/location is stored for Career Office use; employers never see it from this routine.')); ?>

                </p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/institute/academic/calendar.blade.php ENDPATH**/ ?>