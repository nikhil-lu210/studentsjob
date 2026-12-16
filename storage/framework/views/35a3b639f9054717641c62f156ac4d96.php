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
            <h1 class="text-2xl font-semibold tracking-tight text-ink"><?php echo e(__('Academic calendar')); ?></h1>
            <p class="max-w-xl text-sm leading-relaxed text-muted">
                <?php echo e(__('See this session’s published class timetable at a glance. Upload or replace files on Class Routine.')); ?>

            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a
                href="<?php echo e(route('institute.academic.class-routine')); ?>"
                wire:navigate
                class="inline-flex items-center justify-center rounded-lg bg-ink px-3.5 py-2.5 font-mono text-[11px] text-paper transition-opacity hover:opacity-90"
            >
                <?php echo e(__('Upload / replace routine')); ?>

            </a>
            <a
                href="<?php echo e(route('institute.academic.courses')); ?>"
                wire:navigate
                class="inline-flex items-center justify-center rounded-lg border border-hairline px-3.5 py-2.5 font-mono text-[11px] text-ink transition-colors hover:border-ink"
            >
                <?php echo e(__('Sessions')); ?>

            </a>
        </div>
    </header>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($current['status'] === 'no_sessions'): ?>
        <section class="rounded-2xl border border-dashed border-hairline bg-paper px-6 py-12 text-center">
            <p class="text-base font-medium text-ink"><?php echo e(__('Set up sessions first')); ?></p>
            <p class="mx-auto mt-2 max-w-md text-sm text-muted">
                <?php echo e(__('Add Winter, Spring, or other teaching sessions with month ranges, then publish a class routine.')); ?>

            </p>
            <a
                href="<?php echo e(route('institute.academic.courses')); ?>"
                wire:navigate
                class="mt-5 inline-flex rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper"
            >
                <?php echo e(__('Go to Sessions & Programs')); ?>

            </a>
        </section>
    <?php elseif($current['status'] === 'break'): ?>
        <section class="rounded-2xl border border-hairline bg-paper px-6 py-10 text-center sm:px-10">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Today')); ?></p>
            <p class="mt-1 text-lg font-semibold text-ink"><?php echo e(__('Break / non-teaching period')); ?></p>
            <p class="mx-auto mt-2 max-w-md text-sm text-muted">
                <?php echo e(__('No teaching session is active right now, so there is nothing to show on the weekly timetable.')); ?>

            </p>
            <a
                href="<?php echo e(route('institute.academic.class-routine')); ?>"
                wire:navigate
                class="mt-5 inline-flex rounded-lg border border-hairline px-4 py-2.5 font-mono text-xs text-ink hover:border-ink"
            >
                <?php echo e(__('Prepare next session’s routine')); ?>

            </a>
        </section>
    <?php else: ?>
        
        <section class="rounded-2xl border border-hairline bg-paper p-5 sm:p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center rounded-full bg-ink px-2.5 py-0.5 font-mono text-[10px] uppercase tracking-wider text-paper">
                            <?php echo e(__('Current')); ?>

                        </span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($todayKey): ?>
                            <span class="font-mono text-[11px] text-muted"><?php echo e(__('Today is :day', ['day' => $dayNames[$todayKey] ?? $todayKey])); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <h2 class="mt-2 text-xl font-semibold tracking-tight text-ink">
                        <?php echo e($current['session']->name); ?> <?php echo e($current['session_year']); ?>

                    </h2>
                    <p class="mt-1 text-sm text-muted"><?php echo e($windowLabel); ?></p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <div class="rounded-xl bg-subtle/70 px-4 py-3 text-center min-w-[5.5rem]">
                        <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Classes')); ?></p>
                        <p class="mt-0.5 text-lg font-semibold tabular-nums text-ink"><?php echo e($totalSlots); ?></p>
                    </div>
                    <div class="rounded-xl bg-subtle/70 px-4 py-3 text-center min-w-[5.5rem]">
                        <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Status')); ?></p>
                        <p class="mt-0.5 text-sm font-semibold text-ink">
                            <?php echo e($current['routine'] ? __('Published') : __('Missing')); ?>

                        </p>
                    </div>
                </div>
            </div>
        </section>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! $current['routine']): ?>
            <section class="rounded-2xl border border-dashed border-hairline bg-subtle/30 px-6 py-12 text-center">
                <p class="text-base font-medium text-ink"><?php echo e(__('No routine for this session yet')); ?></p>
                <p class="mx-auto mt-2 max-w-md text-sm text-muted">
                    <?php echo e(__('Publish a CSV for :session :year to fill this calendar.', [
                        'session' => $current['session']->name,
                        'year' => $current['session_year'],
                    ])); ?>

                </p>
                <a
                    href="<?php echo e(route('institute.academic.class-routine')); ?>"
                    wire:navigate
                    class="mt-5 inline-flex rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper"
                >
                    <?php echo e(__('Upload Class Routine')); ?>

                </a>
            </section>
        <?php else: ?>
            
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
                                'ring-1 ring-ink/30' => $day === $todayKey && $focusDay !== $day,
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
                    <section
                        <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'day-'.e($day).''; ?>wire:key="day-<?php echo e($day); ?>"
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'flex flex-col rounded-2xl border bg-paper overflow-hidden',
                            'border-ink shadow-soft' => $day === $todayKey,
                            'border-hairline' => $day !== $todayKey,
                        ]); ?>"
                    >
                        <header class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'flex items-center justify-between gap-2 border-b border-hairline px-3.5 py-2.5',
                            'bg-ink text-paper' => $day === $todayKey,
                            'bg-subtle/50' => $day !== $todayKey,
                        ]); ?>">
                            <div>
                                <p class="font-mono text-[10px] uppercase tracking-wider opacity-70"><?php echo e(__($day)); ?></p>
                                <p class="text-sm font-semibold"><?php echo e($dayNames[$day]); ?></p>
                            </div>
                            <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                'rounded-full px-2 py-0.5 font-mono text-[10px] tabular-nums',
                                'bg-paper/15' => $day === $todayKey,
                                'bg-paper text-muted' => $day !== $todayKey,
                            ]); ?>">
                                <?php echo e($counts[$day]); ?>

                            </span>
                        </header>

                        <ul class="flex-1 space-y-2 p-3">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $slotsByDay[$day]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li class="rounded-xl border border-hairline bg-subtle/20 px-3 py-2.5 transition-colors hover:bg-subtle/50">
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

            <p class="text-xs text-muted">
                <?php echo e(__('Locations are visible here for Career Office only — employers never see room details from this routine.')); ?>

            </p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/institute/academic/calendar.blade.php ENDPATH**/ ?>