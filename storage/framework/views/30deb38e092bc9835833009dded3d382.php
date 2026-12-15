<?php # [BlazeVersion]:{v3} ?>
<?php
    $section = $section ?? 'all';
    $outcomeTotal = collect($stats['outcomes'])->sum('value');
?>

<div class="space-y-5">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($section !== 'chart'): ?>
    <p class="text-sm text-muted"><?php echo e(__('Every application from this institution is counted once. The outcome boxes add up to Applied. Students add up to the campus total.')); ?></p>

    <div class="rounded-xl border border-ink px-3 py-3">
        <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e(__('Applied')); ?></p>
        <p class="mt-1 text-xl font-semibold text-ink"><?php echo e($stats['applied']); ?></p>
        <p class="mt-1 text-xs text-muted"><?php echo e(__('Outcomes below: :total', ['total' => $outcomeTotal])); ?></p>
    </div>

    <div class="grid gap-3" style="grid-template-columns: repeat(4, minmax(0, 1fr))">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $stats['outcomes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="rounded-xl border border-hairline px-3 py-3">
                <p class="inline-flex items-center gap-2 font-mono text-[10px] uppercase tracking-wider text-muted">
                    <span class="inline-block h-2 w-2 rounded-full" style="background: <?php echo e($item['color']); ?>"></span>
                    <?php echo e($item['label']); ?>

                </p>
                <p class="mt-1 text-xl font-semibold text-ink"><?php echo e($item['value']); ?></p>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>
    <p class="text-xs text-muted"><?php echo e(__('No result means the application is still submitted. Viewed, shortlisted, offered, hired, rejected, declined, and withdrawn are the other outcomes.')); ?></p>

    <div>
        <h3 class="text-sm font-semibold text-ink"><?php echo e(__('Students')); ?></h3>
        <div class="mt-3 grid gap-3" style="grid-template-columns: repeat(5, minmax(0, 1fr))">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                ['label' => __('Students'), 'value' => $stats['students']],
                ['label' => __('Running'), 'value' => $stats['running']],
                ['label' => __('Final semester'), 'value' => $stats['final_semester']],
                ['label' => __('Alumni'), 'value' => $stats['alumni']],
                ['label' => __('Semester not set'), 'value' => $stats['other']],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="rounded-xl border border-hairline px-3 py-3">
                    <p class="font-mono text-[10px] uppercase tracking-wider text-muted"><?php echo e($item['label']); ?></p>
                    <p class="mt-1 text-xl font-semibold text-ink"><?php echo e($item['value']); ?></p>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
        <p class="mt-2 text-xs text-muted"><?php echo e(__('Running, final semester, alumni, and semester not set add up to Students.')); ?></p>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($section !== 'summary'): ?>
    <div
        x-data="{
            mode: 'month',
            shown: [],
            active: [],
            quiet: [],
            month: <?php echo \Illuminate\Support\Js::from($stats['monthly'])->toHtml() ?>,
            year: <?php echo \Illuminate\Support\Js::from($stats['yearly'])->toHtml() ?>,
            lines: <?php echo \Illuminate\Support\Js::from($stats['lines'])->toHtml() ?>,
            get rows() { return this.mode === 'month' ? this.month : this.year },
            draw() {
                const svg = this.$refs.chart;
                const rows = this.rows;
                const lines = this.lines.filter((line) => line.always || rows.some((row) => (row.values[line.key] || 0) > 0));
                this.shown = lines;
                this.active = rows.filter((row) => (row.values.applied || 0) > 0);
                this.quiet = this.quietRanges(rows);
                if (! svg) return;
                const ns = 'http://www.w3.org/2000/svg';
                const width = 640;
                const height = 230;
                const padL = 36;
                const padR = 12;
                const padT = 16;
                const padB = 36;
                const plotW = width - padL - padR;
                const plotH = height - padT - padB;
                let max = 1;
                rows.forEach((row) => lines.forEach((line) => { max = Math.max(max, row.values[line.key] || 0); }));
                const x = (index) => rows.length <= 1 ? padL + plotW / 2 : padL + index * (plotW / (rows.length - 1));
                const y = (value) => padT + plotH - (value / max) * plotH;
                const node = (name, attrs) => {
                    const element = document.createElementNS(ns, name);
                    Object.entries(attrs).forEach(([key, value]) => element.setAttribute(key, String(value)));
                    return element;
                };
                svg.replaceChildren();
                for (let step = 0; step <= 4; step++) {
                    const gy = padT + plotH * step / 4;
                    svg.appendChild(node('line', { x1: padL, y1: gy, x2: width - padR, y2: gy, stroke: '#e7e5e4' }));
                    const label = node('text', { x: padL - 6, y: gy + 3, 'text-anchor': 'end', fill: '#78716c', 'font-size': 10 });
                    label.textContent = String(Math.round(max - max * step / 4));
                    svg.appendChild(label);
                }
                lines.forEach((line) => {
                    svg.appendChild(node('polyline', {
                        points: rows.map((row, index) => x(index) + ',' + y(row.values[line.key] || 0)).join(' '),
                        fill: 'none',
                        stroke: line.color,
                        'stroke-width': 2.5,
                        'stroke-linejoin': 'round',
                        'stroke-linecap': 'round',
                    }));
                });
                rows.forEach((row, index) => {
                    lines.forEach((line) => {
                        svg.appendChild(node('circle', {
                            cx: x(index),
                            cy: y(row.values[line.key] || 0),
                            r: 4,
                            fill: line.color,
                            stroke: '#ffffff',
                            'stroke-width': 1.5,
                        }));
                    });
                    const label = node('text', { x: x(index), y: height - 12, 'text-anchor': 'middle', fill: '#44403c', 'font-size': rows.length > 8 ? 9 : 11 });
                    label.textContent = row.label;
                    svg.appendChild(label);
                });
            },
            quietRanges(rows) {
                const parts = [];
                let start = null;
                const name = (index) => rows[index].full || rows[index].label;
                const flush = (end) => {
                    if (start === null) return;
                    parts.push(start === end ? name(start) : name(start) + ' – ' + name(end));
                    start = null;
                };
                rows.forEach((row, index) => {
                    if ((row.values.applied || 0) === 0) {
                        if (start === null) start = index;
                    } else {
                        flush(index - 1);
                    }
                });
                flush(rows.length - 1);
                return parts;
            },
        }"
        x-init="draw(); $watch('mode', () => draw())"
    >
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h3 class="text-sm font-semibold text-ink"><?php echo e(__('Applications over time')); ?></h3>
            <div class="inline-flex rounded-lg border border-hairline bg-paper p-0.5">
                <button type="button" class="rounded-md px-3 py-1.5 font-mono text-[11px]" :class="mode === 'month' ? 'bg-ink text-paper' : 'text-muted'" @click="mode = 'month'"><?php echo e(__('Monthly')); ?></button>
                <button type="button" class="rounded-md px-3 py-1.5 font-mono text-[11px]" :class="mode === 'year' ? 'bg-ink text-paper' : 'text-muted'" @click="mode = 'year'"><?php echo e(__('Yearly')); ?></button>
            </div>
        </div>
        <p class="mt-1 text-xs text-muted" x-show="mode === 'month'"><?php echo e(__('Last 12 months. Each line is one outcome, counted in the month the application was sent.')); ?></p>
        <p class="mt-1 text-xs text-muted" x-show="mode === 'year'" x-cloak><?php echo e(__('Each year the applications were sent. A year with none is zero, so the line stays visible.')); ?></p>
        <div class="mt-3 flex flex-wrap" style="gap: 0.5rem 1rem">
            <template x-for="line in shown" :key="line.key">
                <span class="inline-flex items-center gap-2 font-mono text-[10px] uppercase tracking-wider text-muted">
                    <span class="inline-block h-2 w-2 rounded-full" :style="`background:${line.color}`"></span>
                    <span x-text="line.label"></span>
                </span>
            </template>
        </div>
        <svg x-ref="chart" viewBox="0 0 640 230" class="mt-2 w-full" role="img" aria-label="<?php echo e(__('Application outcomes over time')); ?>"></svg>
        <div class="mt-4 space-y-3">
            <template x-for="row in active" :key="row.full || row.label">
                <div class="rounded-xl border border-hairline px-3 py-3">
                    <p class="text-sm font-medium text-ink" x-text="row.full || row.label"></p>
                    <div class="mt-2 flex flex-wrap" style="gap: 0.5rem">
                        <template x-for="line in lines" :key="line.key">
                            <span x-show="(row.values[line.key] || 0) > 0" class="inline-flex items-center gap-2 rounded-lg border border-hairline px-2.5 py-1.5">
                                <span class="inline-block h-2 w-2 rounded-full" :style="`background:${line.color}`"></span>
                                <span class="font-mono text-[10px] uppercase tracking-wider text-muted" x-text="line.label"></span>
                                <span class="text-sm font-semibold text-ink" x-text="row.values[line.key] || 0"></span>
                            </span>
                        </template>
                    </div>
                </div>
            </template>
            <p x-show="quiet.length" x-cloak class="text-xs text-muted">
                <?php echo e(__('No applications:')); ?>

                <span x-text="quiet.join(', ')"></span>
            </p>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/admin/partials/institution-student-stats.blade.php ENDPATH**/ ?>