<?php # [BlazeVersion]:{v3} ?>
<?php
    use App\Enums\DocumentsStatus;
    use Illuminate\Support\Str;

    $statusLabel = match ($profile->student_status?->value) {
        'cypriot' => __('Cypriot'),
        'eu' => __('EU / EEA'),
        'third_country' => __('Third country'),
        default => '—',
    };

    $docs = $profile->documents_status;
    $docsTone = match ($docs) {
        DocumentsStatus::Approved => 'ink',
        DocumentsStatus::Rejected => 'subtle',
        default => 'subtle',
    };
    $docsLabel = strtoupper($docs?->value ?? '—');

    $dayNames = [
        'Mon' => __('Monday'),
        'Tue' => __('Tuesday'),
        'Wed' => __('Wednesday'),
        'Thu' => __('Thursday'),
        'Fri' => __('Friday'),
        'Sat' => __('Saturday'),
        'Sun' => __('Sunday'),
    ];

    $semesterLabel = $resolution['semester_number']
        ? __('Semester :n', ['n' => $resolution['semester_number']])
        : null;

    $routineTitle = trim(implode(' ', array_filter([
        $routineSession?->name,
        $resolution['session_year'] ?? $routine?->session_year,
    ])));

    $windowLabel = null;
    if (! empty($resolution['window']['starts_on']) && ! empty($resolution['window']['ends_on'])) {
        $windowLabel = \Carbon\Carbon::parse($resolution['window']['starts_on'])->format('M j')
            .' – '
            .\Carbon\Carbon::parse($resolution['window']['ends_on'])->format('M j, Y');
    } elseif ($routine) {
        $windowLabel = $routine->window_starts_on?->format('M j')
            .' – '
            .$routine->window_ends_on?->format('M j, Y');
    }
?>

<div class="mx-auto w-full max-w-6xl space-y-6">
    
    <header class="overflow-hidden rounded-2xl border border-hairline bg-paper shadow-card">
        <div class="border-b border-hairline bg-subtle/50 px-5 py-4 sm:px-6">
            <a
                href="<?php echo e(route('institute.students')); ?>"
                wire:navigate
                class="font-mono text-[11px] text-muted underline decoration-hairline underline-offset-2 hover:text-ink hover:decoration-ink"
            >
                ← <?php echo e(__('Back to students')); ?>

            </a>
        </div>

        <div class="flex flex-col gap-5 px-5 py-5 sm:flex-row sm:items-start sm:justify-between sm:px-6">
            <div class="min-w-0 space-y-3">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-2xl font-semibold tracking-tight text-ink"><?php echo e($profile->user?->name); ?></h1>
                    <?php if (isset($component)) { $__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.badge','data' => ['tone' => $docsTone]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($docsTone)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e($docsLabel); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4)): ?>
<?php $attributes = $__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4; ?>
<?php unset($__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4)): ?>
<?php $component = $__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4; ?>
<?php unset($__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4); ?>
<?php endif; ?>
                </div>

                <div class="flex flex-wrap gap-x-4 gap-y-1 text-sm text-muted">
                    <span><?php echo e($profile->user?->email); ?></span>
                    <span class="font-mono text-xs"><?php echo e(__('ID')); ?> <?php echo e($profile->student_id ?? '—'); ?></span>
                    <span><?php echo e($statusLabel); ?></span>
                </div>

                <div class="flex flex-wrap gap-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($profile->degreeType || $profile->program): ?>
                        <span class="inline-flex items-center rounded-lg border border-hairline bg-subtle px-2.5 py-1 text-xs text-ink">
                            <?php echo e($profile->degreeType?->name); ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($profile->degreeType && $profile->program): ?> · <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php echo e($profile->program?->name); ?>

                        </span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($semesterLabel): ?>
                        <span class="inline-flex items-center rounded-lg border border-hairline bg-subtle px-2.5 py-1 font-mono text-[11px] text-ink">
                            <?php echo e($semesterLabel); ?>

                        </span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($routineTitle !== ''): ?>
                        <span class="inline-flex items-center rounded-lg border border-hairline bg-subtle px-2.5 py-1 font-mono text-[11px] text-ink">
                            <?php echo e($routineTitle); ?>

                        </span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <div class="flex shrink-0 flex-wrap gap-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPending): ?>
                    <a
                        href="<?php echo e(route('institute.approvals.students')); ?>"
                        wire:navigate
                        class="inline-flex items-center justify-center rounded-lg border border-hairline bg-paper px-3.5 py-2 font-mono text-[11px] hover:border-ink"
                    >
                        <?php echo e(__('Approvals queue')); ?>

                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canApprove): ?>
                    <button
                        type="button"
                        wire:click="openApproveModal"
                        class="inline-flex items-center justify-center rounded-lg bg-ink px-3.5 py-2 font-mono text-[11px] text-paper hover:opacity-90"
                    >
                        <?php echo e(__('Approve')); ?>

                    </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canReject): ?>
                    <button
                        type="button"
                        wire:click="openRejectModal"
                        class="inline-flex items-center justify-center rounded-lg border border-hairline bg-paper px-3.5 py-2 font-mono text-[11px] hover:border-ink"
                    >
                        <?php echo e($docs === DocumentsStatus::Approved ? __('Revoke') : __('Reject')); ?>

                    </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($docs === DocumentsStatus::Rejected && filled($profile->documents_rejection_reason)): ?>
            <div class="border-t border-hairline bg-subtle/40 px-5 py-3 sm:px-6">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Rejection reason')); ?></p>
                <p class="mt-1 text-sm text-ink"><?php echo e($profile->documents_rejection_reason); ?></p>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </header>

    
    <section class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-hairline bg-paper px-4 py-3.5 shadow-card">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Start session')); ?></p>
            <p class="mt-1 text-sm font-semibold text-ink">
                <?php echo e($profile->academicSession?->name ?? '—'); ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($profile->start_year): ?> <?php echo e($profile->start_year); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </p>
        </div>
        <div class="rounded-2xl border border-hairline bg-paper px-4 py-3.5 shadow-card">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Active semester')); ?></p>
            <p class="mt-1 text-sm font-semibold text-ink">
                <?php echo e($semesterLabel ?? ($resolution['reason'] === 'summer_break' ? __('Break') : ($resolution['is_last_no_classes'] ? __('Final · no classes') : '—'))); ?>

            </p>
        </div>
        <div class="rounded-2xl border border-hairline bg-paper px-4 py-3.5 shadow-card">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Hours cap')); ?></p>
            <p class="mt-1 text-sm font-semibold text-ink"><?php echo e($profile->max_weekly_hours ?? '—'); ?> <?php echo e(__('hrs / week')); ?></p>
        </div>
        <div class="rounded-2xl border border-hairline bg-paper px-4 py-3.5 shadow-card">
            <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Phone')); ?></p>
            <p class="mt-1 font-mono text-sm font-semibold text-ink"><?php echo e($profile->phone ?: '—'); ?></p>
        </div>
    </section>

    
    <section class="overflow-hidden rounded-2xl border border-hairline bg-paper shadow-card">
        <div class="flex flex-col gap-3 border-b border-hairline px-5 py-4 sm:flex-row sm:items-end sm:justify-between sm:px-6">
            <div>
                <h2 class="text-base font-semibold tracking-tight text-ink"><?php echo e(__('Class routine')); ?></h2>
                <p class="mt-1 text-sm text-muted">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($routine && $totalRoutineSlots > 0): ?>
                        <?php echo e(__('Published timetable for this student’s current teaching semester.')); ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($windowLabel): ?>
                            <span class="text-ink"><?php echo e($windowLabel); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php elseif($resolution['is_teaching']): ?>
                        <?php echo e(__('No published routine matches this student’s program and semester yet.')); ?>

                    <?php elseif($resolution['is_last_no_classes']): ?>
                        <?php echo e(__('Final semester — no classes expected on the official routine.')); ?>

                    <?php elseif($resolution['reason'] === 'summer_break'): ?>
                        <?php echo e(__('Currently in a break / non-teaching period.')); ?>

                    <?php else: ?>
                        <?php echo e(__('Class routine is not available for this student right now.')); ?>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </p>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($totalRoutineSlots > 0): ?>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-subtle px-2.5 py-1 font-mono text-[11px] text-muted">
                        <?php echo e($totalRoutineSlots); ?> <?php echo e(__('classes')); ?>

                    </span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($semesterLabel): ?>
                        <span class="rounded-full bg-subtle px-2.5 py-1 font-mono text-[11px] text-muted"><?php echo e($semesterLabel); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($totalRoutineSlots > 0): ?>
            <div class="flex gap-1 overflow-x-auto border-b border-hairline px-4 py-3 sm:px-6">
                <button
                    type="button"
                    wire:click="setRoutineDay('all')"
                    class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                        'shrink-0 rounded-full px-3 py-1.5 font-mono text-[11px] transition-colors',
                        'bg-ink text-paper' => $routineDay === 'all',
                        'bg-subtle text-muted hover:text-ink' => $routineDay !== 'all',
                    ]); ?>"
                >
                    <?php echo e(__('Week')); ?>

                </button>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $routineDays; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php if($routineCounts[$day] === 0 && $routineDay !== $day): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?><?php continue; ?><?php endif; ?>
                    <button
                        type="button"
                        wire:click="setRoutineDay('<?php echo e($day); ?>')"
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'shrink-0 rounded-full px-3 py-1.5 font-mono text-[11px] transition-colors',
                            'bg-ink text-paper' => $routineDay === $day,
                            'bg-subtle text-muted hover:text-ink' => $routineDay !== $day,
                        ]); ?>"
                    >
                        <?php echo e(__($day)); ?>

                        <span class="tabular-nums opacity-70">(<?php echo e($routineCounts[$day]); ?>)</span>
                    </button>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>

            <div class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                'grid gap-3 p-4 sm:p-6',
                'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4' => $routineDay === 'all',
                'grid-cols-1 md:grid-cols-2' => $routineDay !== 'all',
            ]); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $visibleRoutineDays; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php if($routineDay === 'all' && $routineCounts[$day] === 0): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?><?php continue; ?><?php endif; ?>
                    <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'student-routine-'.e($day).''; ?>wire:key="student-routine-<?php echo e($day); ?>" class="flex flex-col overflow-hidden rounded-xl border border-hairline bg-subtle/20">
                        <div class="flex items-center justify-between border-b border-hairline bg-subtle/60 px-3.5 py-2.5">
                            <div>
                                <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__($day)); ?></p>
                                <p class="text-sm font-semibold text-ink"><?php echo e($dayNames[$day]); ?></p>
                            </div>
                            <span class="rounded-full bg-paper px-2 py-0.5 font-mono text-[10px] tabular-nums text-muted">
                                <?php echo e($routineCounts[$day]); ?>

                            </span>
                        </div>
                        <ul class="flex-1 space-y-2 p-3">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $slotsByDay[$day]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li class="rounded-lg border border-hairline bg-paper px-3 py-2.5">
                                    <p class="font-mono text-[11px] font-medium tabular-nums text-ink">
                                        <?php echo e(Str::substr((string) $slot->start_time, 0, 5)); ?>

                                        <span class="text-muted">–</span>
                                        <?php echo e(Str::substr((string) $slot->end_time, 0, 5)); ?>

                                    </p>
                                    <p class="mt-1 text-sm font-medium leading-snug text-ink">
                                        <?php echo e($slot->displayTitle()); ?>

                                    </p>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($slot->subject_code || $slot->location): ?>
                                        <p class="mt-1 font-mono text-[10px] text-muted">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($slot->subject_code): ?><?php echo e($slot->subject_code); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($slot->subject_code && $slot->location): ?> · <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($slot->location): ?><?php echo e($slot->location); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                <li class="py-6 text-center text-sm text-muted"><?php echo e(__('No classes')); ?></li>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </ul>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        <?php else: ?>
            <div class="px-5 py-10 text-center sm:px-6">
                <p class="text-sm text-muted">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($resolution['is_teaching']): ?>
                        <?php echo e(__('Upload a class routine for this session, or add rows for this program and semester.')); ?>

                    <?php else: ?>
                        <?php echo e(__('Nothing to show for the current academic window.')); ?>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($resolution['is_teaching']): ?>
                    <a
                        href="<?php echo e(route('institute.academic.class-routine')); ?>"
                        wire:navigate
                        class="mt-4 inline-flex rounded-lg border border-hairline px-3.5 py-2 font-mono text-[11px] hover:border-ink"
                    >
                        <?php echo e(__('Open class routines →')); ?>

                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </section>

    
    <div class="grid gap-4 lg:grid-cols-2">
        <section class="rounded-2xl border border-hairline bg-paper p-5 shadow-card sm:p-6">
            <h2 class="text-sm font-semibold text-ink"><?php echo e(__('Identity & documents')); ?></h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex items-center justify-between gap-3 border-b border-hairline pb-3">
                    <dt class="text-muted"><?php echo e(__('Passport / ID')); ?></dt>
                    <dd class="font-mono text-xs text-ink"><?php echo e(filled($profile->passport_no) ? __('On file') : '—'); ?></dd>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($needsResidence): ?>
                    <div class="flex items-center justify-between gap-3 border-b border-hairline pb-3">
                        <dt class="text-muted"><?php echo e($residenceLabel ?: __('Residence document')); ?></dt>
                        <dd class="font-mono text-xs text-ink"><?php echo e(filled($profile->residence_doc_no) ? __('On file') : '—'); ?></dd>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="flex items-start justify-between gap-3 border-b border-hairline pb-3">
                    <dt class="text-muted"><?php echo e(__('Address')); ?></dt>
                    <dd class="max-w-[60%] text-right text-ink"><?php echo e($profile->house_address ?: '—'); ?></dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-muted"><?php echo e(__('Emergency contact')); ?></dt>
                    <dd class="max-w-[60%] text-right text-ink">
                        <?php echo e($profile->emergency_contact_name ?: '—'); ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($profile->emergency_contact_phone): ?>
                            <span class="mt-0.5 block font-mono text-xs text-muted"><?php echo e($profile->emergency_contact_phone); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </dd>
                </div>
            </dl>

            <div class="mt-5 space-y-2">
                <div class="flex items-center justify-between gap-3 rounded-xl border border-hairline bg-subtle/30 px-3.5 py-2.5">
                    <span class="text-sm text-ink"><?php echo e(__('Passport / ID scan')); ?></span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($profile->passport_document_path): ?>
                        <a href="<?php echo e(route('staff.documents.download', ['studentProfile' => $profile, 'kind' => 'passport'])); ?>" class="font-mono text-[11px] text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">
                            <?php echo e(__('Download')); ?>

                        </a>
                    <?php else: ?>
                        <span class="font-mono text-[11px] text-muted"><?php echo e(__('Missing')); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($needsResidence): ?>
                    <div class="flex items-center justify-between gap-3 rounded-xl border border-hairline bg-subtle/30 px-3.5 py-2.5">
                        <span class="text-sm text-ink"><?php echo e($residenceLabel ?: __('Residence document')); ?></span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($profile->residence_document_path): ?>
                            <a href="<?php echo e(route('staff.documents.download', ['studentProfile' => $profile, 'kind' => 'residence'])); ?>" class="font-mono text-[11px] text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink">
                                <?php echo e(__('Download')); ?>

                            </a>
                        <?php else: ?>
                            <span class="font-mono text-[11px] text-muted"><?php echo e(__('Missing')); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </section>

        <section class="rounded-2xl border border-hairline bg-paper p-5 shadow-card sm:p-6">
            <h2 class="text-sm font-semibold text-ink"><?php echo e(__('Background')); ?></h2>

            <div class="mt-4">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Education')); ?></p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($profile->educations->isEmpty()): ?>
                    <p class="mt-2 text-sm text-muted"><?php echo e(__('No education history added.')); ?></p>
                <?php else: ?>
                    <ul class="mt-2 divide-y divide-hairline">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $profile->educations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $education): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <li class="py-3 first:pt-0">
                                <p class="text-sm font-medium text-ink"><?php echo e($education->institution); ?></p>
                                <p class="mt-0.5 text-xs text-muted">
                                    <?php echo e($education->programme ?: __('Programme not listed')); ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($education->level): ?> · <?php echo e($education->level); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </p>
                            </li>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </ul>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="mt-5 border-t border-hairline pt-4">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Experience & skills')); ?></p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($profile->has_no_job_experience): ?>
                    <p class="mt-2 text-sm text-muted"><?php echo e(__('No work experience reported.')); ?></p>
                <?php elseif($profile->experiences->isNotEmpty()): ?>
                    <ul class="mt-2 space-y-1.5">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $profile->experiences->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $experience): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <li class="text-sm text-ink">
                                <span class="font-medium"><?php echo e($experience->title); ?></span>
                                <span class="text-muted"> · <?php echo e($experience->employer_name); ?></span>
                            </li>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </ul>
                <?php else: ?>
                    <p class="mt-2 text-sm text-muted"><?php echo e(__('No experience listed.')); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($profile->skills->isNotEmpty()): ?>
                    <div class="mt-3 flex flex-wrap gap-1.5">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $profile->skills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <span class="rounded-md border border-hairline bg-subtle px-2 py-1 font-mono text-[11px] text-ink"><?php echo e($skill->name); ?></span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </section>
    </div>

    <?php if (isset($component)) { $__componentOriginald2dd5680f95acb63f2bf356a716472a8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald2dd5680f95acb63f2bf356a716472a8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.portal.modal','data' => ['wire:model' => 'approveModalOpen','title' => __('Approve documents'),'maxWidth' => 'max-w-md']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('portal.modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model' => 'approveModalOpen','title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Approve documents')),'maxWidth' => 'max-w-md']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <p class="text-sm leading-relaxed text-muted">
            <?php echo e(__('This lets the student apply to verified jobs. You can revoke approval later if needed.')); ?>

        </p>
         <?php $__env->slot('footer', null, []); ?> 
            <div class="flex flex-wrap justify-end gap-2">
                <button type="button" wire:click="closeApproveModal" class="rounded-lg border border-hairline bg-paper px-3.5 py-2 font-mono text-[11px] hover:border-ink">
                    <?php echo e(__('Cancel')); ?>

                </button>
                <button type="button" wire:click="approve" wire:loading.attr="disabled" class="rounded-lg bg-ink px-3.5 py-2 font-mono text-[11px] text-paper disabled:opacity-60">
                    <span wire:loading.remove wire:target="approve"><?php echo e(__('Confirm approve')); ?></span>
                    <span wire:loading wire:target="approve"><?php echo e(__('Approving…')); ?></span>
                </button>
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

    <?php if (isset($component)) { $__componentOriginald2dd5680f95acb63f2bf356a716472a8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald2dd5680f95acb63f2bf356a716472a8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.portal.modal','data' => ['wire:model' => 'rejectModalOpen','title' => $docs === DocumentsStatus::Approved ? __('Revoke approval') : __('Reject documents'),'maxWidth' => 'max-w-md']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('portal.modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model' => 'rejectModalOpen','title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($docs === DocumentsStatus::Approved ? __('Revoke approval') : __('Reject documents')),'maxWidth' => 'max-w-md']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <div class="space-y-3">
            <p class="text-sm leading-relaxed text-muted">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($docs === DocumentsStatus::Approved): ?>
                    <?php echo e(__('The student will lose apply access until documents are approved again. Please explain why.')); ?>

                <?php else: ?>
                    <?php echo e(__('Tell the student what to fix. They will see this reason on their portal.')); ?>

                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </p>
            <?php if (isset($component)) { $__componentOriginal45920e144996b26f3340500ed9e02bd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal45920e144996b26f3340500ed9e02bd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.field','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <?php if (isset($component)) { $__componentOriginal306f477fe089d4f950325a3d0a498c1c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal306f477fe089d4f950325a3d0a498c1c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.label','data' => ['required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['required' => true]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
<?php echo e(__('Reason')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal306f477fe089d4f950325a3d0a498c1c)): ?>
<?php $attributes = $__attributesOriginal306f477fe089d4f950325a3d0a498c1c; ?>
<?php unset($__attributesOriginal306f477fe089d4f950325a3d0a498c1c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal306f477fe089d4f950325a3d0a498c1c)): ?>
<?php $component = $__componentOriginal306f477fe089d4f950325a3d0a498c1c; ?>
<?php unset($__componentOriginal306f477fe089d4f950325a3d0a498c1c); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalcd97a59301ba78d56b3ed60dd41409ab = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd97a59301ba78d56b3ed60dd41409ab = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.textarea','data' => ['wire:model' => 'rejectionReason','rows' => '3','placeholder' => ''.e(__('Explain what needs to be fixed…')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.textarea'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model' => 'rejectionReason','rows' => '3','placeholder' => ''.e(__('Explain what needs to be fixed…')).'']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcd97a59301ba78d56b3ed60dd41409ab)): ?>
<?php $attributes = $__attributesOriginalcd97a59301ba78d56b3ed60dd41409ab; ?>
<?php unset($__attributesOriginalcd97a59301ba78d56b3ed60dd41409ab); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcd97a59301ba78d56b3ed60dd41409ab)): ?>
<?php $component = $__componentOriginalcd97a59301ba78d56b3ed60dd41409ab; ?>
<?php unset($__componentOriginalcd97a59301ba78d56b3ed60dd41409ab); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginal8a61cf4ce6144d9e2012fbc98db0155f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8a61cf4ce6144d9e2012fbc98db0155f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.error','data' => ['name' => 'reason']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'reason']); ?>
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
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $attributes = $__attributesOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__attributesOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal45920e144996b26f3340500ed9e02bd3)): ?>
<?php $component = $__componentOriginal45920e144996b26f3340500ed9e02bd3; ?>
<?php unset($__componentOriginal45920e144996b26f3340500ed9e02bd3); ?>
<?php endif; ?>
        </div>
         <?php $__env->slot('footer', null, []); ?> 
            <div class="flex flex-wrap justify-end gap-2">
                <button type="button" wire:click="closeRejectModal" class="rounded-lg border border-hairline bg-paper px-3.5 py-2 font-mono text-[11px] hover:border-ink">
                    <?php echo e(__('Cancel')); ?>

                </button>
                <button type="button" wire:click="reject" wire:loading.attr="disabled" class="rounded-lg border border-hairline bg-paper px-3.5 py-2 font-mono text-[11px] hover:border-ink disabled:opacity-60">
                    <span wire:loading.remove wire:target="reject"><?php echo e(__('Confirm')); ?></span>
                    <span wire:loading wire:target="reject"><?php echo e(__('Saving…')); ?></span>
                </button>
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
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/institute/student-show.blade.php ENDPATH**/ ?>