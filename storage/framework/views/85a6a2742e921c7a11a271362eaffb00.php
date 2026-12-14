<?php # [BlazeVersion]:{v3} ?>
<div class="mx-auto w-full max-w-3xl space-y-8">
    <header class="space-y-2">
        <h1 class="text-2xl font-semibold tracking-tight text-ink"><?php echo e(__('Academic setup guide')); ?></h1>
        <p class="text-sm leading-relaxed text-muted">
            <?php echo e(__('Configure sessions and programs first, then publish one class routine for the whole institute each teaching session.')); ?>

        </p>
    </header>

    <aside class="rounded-xl border border-hairline bg-subtle/60 px-4 py-3 text-sm text-ink">
        <p class="font-medium"><?php echo e(__('Where to work')); ?></p>
        <ul class="mt-2 space-y-1.5 text-muted">
            <li>
                <a href="<?php echo e(route('institute.academic.courses')); ?>" wire:navigate class="font-medium text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink"><?php echo e(__('Sessions & Programs')); ?></a>
                — <?php echo e(__('Name sessions (months + breaks), then degrees and programs.')); ?>

            </li>
            <li>
                <a href="<?php echo e(route('institute.academic.class-routine')); ?>" wire:navigate class="font-medium text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink"><?php echo e(__('Class Routine')); ?></a>
                — <?php echo e(__('Year + session → one CSV for all courses (not under a program).')); ?>

            </li>
            <li>
                <a href="<?php echo e(route('institute.academic.calendar')); ?>" wire:navigate class="font-medium text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink"><?php echo e(__('Academic calendar')); ?></a>
                — <?php echo e(__('Weekly view of the current session’s published class routine.')); ?>

            </li>
        </ul>
    </aside>

    <ol class="space-y-6">
        <li class="flex gap-4">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-ink font-mono text-xs font-semibold text-paper">1</span>
            <div class="min-w-0 space-y-1.5 pt-0.5">
                <h2 class="text-base font-semibold text-ink"><?php echo e(__('Define sessions')); ?></h2>
                <p class="text-sm leading-relaxed text-muted">
                    <?php echo e(__('Example: Winter (October–January), Spring (February–May), Summer (June–September). Set break months where needed. Mark teaching sessions so students can start on them.')); ?>

                </p>
            </div>
        </li>
        <li class="flex gap-4">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-ink font-mono text-xs font-semibold text-paper">2</span>
            <div class="min-w-0 space-y-1.5 pt-0.5">
                <h2 class="text-base font-semibold text-ink"><?php echo e(__('Add degrees and programs')); ?></h2>
                <p class="text-sm leading-relaxed text-muted">
                    <?php echo e(__('Set teaching semester count on each program. The last semester is thesis / no classes.')); ?>

                </p>
            </div>
        </li>
        <li class="flex gap-4">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-ink font-mono text-xs font-semibold text-paper">3</span>
            <div class="min-w-0 space-y-1.5 pt-0.5">
                <h2 class="text-base font-semibold text-ink"><?php echo e(__('Upload Class Routine')); ?></h2>
                <p class="text-sm leading-relaxed text-muted">
                    <?php echo e(__('On Class Routine, pick Year and Session, then publish one CSV for the institute. Next session needs a new upload.')); ?>

                </p>
            </div>
        </li>
        <li class="flex gap-4">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-ink font-mono text-xs font-semibold text-paper">4</span>
            <div class="min-w-0 space-y-1.5 pt-0.5">
                <h2 class="text-base font-semibold text-ink"><?php echo e(__('Students')); ?></h2>
                <p class="text-sm leading-relaxed text-muted">
                    <?php echo e(__('Students choose Degree → Program → starting session → start year. Job start date picks the active teaching window and uses the institute routine for that session/year.')); ?>

                </p>
            </div>
        </li>
    </ol>

    <div class="flex flex-col gap-3 sm:flex-row">
        <a href="<?php echo e(route('institute.academic.courses')); ?>" wire:navigate class="inline-flex items-center justify-center rounded-lg bg-ink px-4 py-2.5 font-mono text-xs text-paper">
            <?php echo e(__('Sessions & Programs')); ?>

        </a>
        <a href="<?php echo e(route('institute.academic.class-routine')); ?>" wire:navigate class="inline-flex items-center justify-center rounded-lg border border-hairline px-4 py-2.5 font-mono text-xs text-ink">
            <?php echo e(__('Class Routine')); ?>

        </a>
    </div>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/institute/academic/setup-guide.blade.php ENDPATH**/ ?>