<?php # [BlazeVersion]:{v3} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'searchPlaceholder' => null,
    'searchModel' => 'search',
    'showSearch' => true,
    'emptyTitle' => null,
    'emptyDescription' => null,
    'paginator' => null,
    'hasRows' => null,
    'perPageOptions' => [10, 25, 50],
    'showPerPage' => true,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'searchPlaceholder' => null,
    'searchModel' => 'search',
    'showSearch' => true,
    'emptyTitle' => null,
    'emptyDescription' => null,
    'paginator' => null,
    'hasRows' => null,
    'perPageOptions' => [10, 25, 50],
    'showPerPage' => true,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $searchPlaceholder = $searchPlaceholder ?? __('Search…');
    $emptyTitle = $emptyTitle ?? __('No results found');
    $resolvedHasRows = $hasRows;
    if ($resolvedHasRows === null) {
        $resolvedHasRows = $paginator instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator
            ? $paginator->total() > 0
            : true;
    }
    $isPaginator = $paginator instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
?>

<div <?php echo e($attributes->class('w-full overflow-hidden rounded-2xl border border-hairline bg-paper shadow-card')); ?>>
    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showSearch || isset($filters) || isset($actions)): ?>
        <div class="flex w-full flex-col gap-3 border-b border-hairline bg-subtle px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showSearch): ?>
                <div class="relative w-full sm:max-w-md lg:max-w-lg">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.3-4.3m1.8-5.2a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                    </svg>
                    <input
                        type="search"
                        wire:model.live.debounce.300ms="<?php echo e($searchModel); ?>"
                        placeholder="<?php echo e($searchPlaceholder); ?>"
                        class="w-full rounded-lg border border-hairline bg-paper py-2 pl-9 pr-3 text-sm placeholder:text-neutral-400 focus:border-ink focus:outline-none"
                    />
                </div>
            <?php else: ?>
                <div></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($filters) || isset($actions)): ?>
                <div class="flex shrink-0 flex-wrap items-center justify-end gap-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($filters)): ?>
                        <?php echo e($filters); ?>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($actions)): ?>
                        <?php echo e($actions); ?>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div class="w-full overflow-x-auto" wire:loading.class="opacity-60" wire:target="search,perPage,gotoPage,previousPage,nextPage,filter,source">
        <table class="w-full border-collapse text-left text-sm" style="width: 100%; min-width: 100%;">
            <thead class="border-b border-hairline bg-subtle">
                <tr class="font-mono text-[10px] uppercase tracking-wider text-muted">
                    <?php echo e($head); ?>

                </tr>
            </thead>
            <tbody class="divide-y divide-hairline bg-paper">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($resolvedHasRows): ?>
                    <?php echo e($body); ?>

                <?php else: ?>
                    <tr>
                        <td colspan="100" class="px-5 py-14 text-center">
                            <div class="mx-auto flex max-w-sm flex-col items-center">
                                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-full border border-hairline bg-subtle">
                                    <svg class="h-4 w-4 text-muted" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5h18M6 12h12M9 16.5h6" />
                                    </svg>
                                </div>
                                <p class="text-sm font-medium text-ink"><?php echo e($emptyTitle); ?></p>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($emptyDescription): ?>
                                    <p class="mt-1 text-xs leading-relaxed text-muted"><?php echo e($emptyDescription); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($emptyAction)): ?>
                                    <div class="mt-4"><?php echo e($emptyAction); ?></div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPaginator && $paginator->total() > 0): ?>
        <div class="flex w-full flex-col gap-3 border-t border-hairline bg-subtle px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-3">
                <p class="font-mono text-[11px] text-muted">
                    <?php echo e(__('Showing :from–:to of :total', [
                        'from' => $paginator->firstItem() ?? 0,
                        'to' => $paginator->lastItem() ?? 0,
                        'total' => $paginator->total(),
                    ])); ?>

                </p>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showPerPage): ?>
                    <label class="inline-flex items-center gap-2 font-mono text-[11px] text-muted">
                        <span><?php echo e(__('Rows')); ?></span>
                        <select
                            wire:model.live="perPage"
                            class="rounded-md border border-hairline bg-paper px-2 py-1 text-[11px] text-ink focus:border-ink focus:outline-none"
                        >
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $perPageOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($option); ?>"><?php echo e($option); ?></option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                    </label>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div>
                <?php echo e($paginator->onEachSide(1)->links('ui.data-table-pagination')); ?>

            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/components/ui/data-table.blade.php ENDPATH**/ ?>