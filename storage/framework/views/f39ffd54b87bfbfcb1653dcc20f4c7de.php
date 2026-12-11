<?php # [BlazeVersion]:{v3} ?>
<?php
    $dayNames = [
        'Mon' => __('Monday'),
        'Tue' => __('Tuesday'),
        'Wed' => __('Wednesday'),
        'Thu' => __('Thursday'),
        'Fri' => __('Friday'),
        'Sat' => __('Saturday'),
        'Sun' => __('Sunday'),
    ];
?>

<div class="mx-auto w-full max-w-6xl space-y-6">
    <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0 space-y-1.5">
            <a
                href="<?php echo e(route('institute.academic.class-routine')); ?>"
                wire:navigate
                class="font-mono text-[11px] text-muted hover:text-ink"
            >
                ← <?php echo e(__('All routines')); ?>

            </a>
            <h1 class="text-2xl font-semibold tracking-tight text-ink">
                <?php echo e($routine->academicSession?->name); ?> <?php echo e($routine->session_year); ?>

            </h1>
            <p class="text-sm text-muted"><?php echo e($windowLabel); ?></p>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($routine->original_filename): ?>
                <p class="font-mono text-[11px] text-muted"><?php echo e($routine->original_filename); ?></p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div class="flex flex-wrap gap-2">
            <a
                href="<?php echo e(route('institute.academic.calendar')); ?>"
                wire:navigate
                class="inline-flex items-center justify-center rounded-lg border border-hairline px-3.5 py-2.5 font-mono text-[11px] text-ink transition-colors hover:border-ink"
            >
                <?php echo e(__('Current calendar')); ?>

            </a>
            <button
                type="button"
                wire:click="deleteRoutine"
                wire:confirm="<?php echo e(__('Delete this class routine? This cannot be undone.')); ?>"
                class="inline-flex items-center justify-center rounded-lg border border-hairline px-3.5 py-2.5 font-mono text-[11px] text-ink transition-colors hover:border-ink"
            >
                <?php echo e(__('Delete')); ?>

            </button>
        </div>
    </header>

    <section class="rounded-2xl border border-hairline bg-paper p-5 sm:p-6">
        <div class="flex flex-wrap gap-3">
            <div class="rounded-xl bg-subtle/70 px-4 py-3 text-center min-w-[5.5rem]">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Classes')); ?></p>
                <p class="mt-0.5 text-lg font-semibold tabular-nums text-ink"><?php echo e($totalSlots); ?></p>
            </div>
            <div class="rounded-xl bg-subtle/70 px-4 py-3 text-center min-w-[5.5rem]">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Published')); ?></p>
                <p class="mt-0.5 text-sm font-semibold text-ink"><?php echo e($routine->uploaded_at?->format('d M Y') ?? '—'); ?></p>
            </div>
        </div>
    </section>

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Filter by day')); ?></p>
        <div class="flex gap-1 overflow-x-auto pb-1">
            <button
                type="button"
                wire:click="setFocusDay('all')"
                class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                    'shrink-0 rounded-full px-3 py-1.5 font-mono text-[11px] transition-colors',
                    'bg-ink text-paper' => $focusDay === 'all',
                    'bg-subtle text-muted hover:text-ink' => $focusDay !== 'all',
                ]); ?>"
            >
                <?php echo e(__('All')); ?>

                <span class="tabular-nums opacity-70">(<?php echo e($totalSlots); ?>)</span>
            </button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $days; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <button
                    type="button"
                    wire:click="setFocusDay('<?php echo e($day); ?>')"
                    class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                        'shrink-0 rounded-full px-3 py-1.5 font-mono text-[11px] transition-colors',
                        'bg-ink text-paper' => $focusDay === $day,
                        'bg-subtle text-muted hover:text-ink' => $focusDay !== $day,
                    ]); ?>"
                >
                    <?php echo e(__($day)); ?>

                    <span class="tabular-nums opacity-70">(<?php echo e($counts[$day]); ?>)</span>
                </button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </div>

    <div class="<?php echo \Illuminate\Support\Arr::toCssClasses([
        'grid gap-3',
        'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4' => $focusDay === 'all',
        'grid-cols-1' => $focusDay !== 'all',
    ]); ?>">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $visibleDays; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <section <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'show-day-'.e($day).''; ?>wire:key="show-day-<?php echo e($day); ?>" class="flex flex-col overflow-hidden rounded-2xl border border-hairline bg-paper">
                <header class="flex items-center justify-between gap-2 border-b border-hairline bg-subtle/50 px-3.5 py-2.5">
                    <div>
                        <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__($day)); ?></p>
                        <p class="text-sm font-semibold text-ink"><?php echo e($dayNames[$day]); ?></p>
                    </div>
                    <span class="rounded-full bg-paper px-2 py-0.5 font-mono text-[10px] tabular-nums text-muted">
                        <?php echo e($counts[$day]); ?>

                    </span>
                </header>
                <ul class="flex-1 space-y-2 p-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $slotsByDay[$day]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <li class="rounded-xl border border-hairline bg-subtle/20 px-3 py-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <p class="font-mono text-[11px] font-medium tabular-nums text-ink">
                                    <?php echo e(\Illuminate\Support\Str::substr((string) $slot->start_time, 0, 5)); ?>

                                    <span class="text-muted">–</span>
                                    <?php echo e(\Illuminate\Support\Str::substr((string) $slot->end_time, 0, 5)); ?>

                                </p>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($slot->subject_code): ?>
                                    <span class="shrink-0 rounded-md bg-paper px-1.5 py-0.5 font-mono text-[10px] text-muted">
                                        <?php echo e($slot->subject_code); ?>

                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <p class="mt-1 text-sm font-medium leading-snug text-ink">
                                <?php echo e($slot->displayTitle()); ?>

                            </p>
                            <p class="mt-1 font-mono text-[10px] text-muted">
                                <?php echo e($slot->degreeType?->name); ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($slot->program): ?>
                                    · <?php echo e($slot->program->name); ?>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($slot->semester_number): ?>
                                    · <?php echo e(__('Sem :n', ['n' => $slot->semester_number])); ?>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($slot->location): ?>
                                <p class="mt-1 font-mono text-[10px] text-muted"><?php echo e($slot->location); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </li>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <li class="flex flex-1 items-center justify-center py-8 text-sm text-muted">
                            <?php echo e(__('No classes')); ?>

                        </li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </ul>
            </section>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/institute/academic/class-routine-show.blade.php ENDPATH**/ ?>