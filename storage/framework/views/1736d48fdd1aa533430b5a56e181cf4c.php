<?php # [BlazeVersion]:{v3} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'item',
    'active' => null,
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
    'item',
    'active' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $key = $item['key'] ?? '';
    $label = $item['label'] ?? '';
    $route = $item['route'] ?? null;
    $children = $item['children'] ?? [];
    $isActive = $active === $key || collect($children)->contains(fn ($child) => ($child['key'] ?? '') === $active);
    $hasChildren = count($children) > 0;
?>

<div x-data="{ open: <?php echo \Illuminate\Support\Js::from($isActive && $hasChildren)->toHtml() ?> }" class="space-y-1">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasChildren): ?>
        <button
            type="button"
            @click="open = !open"
            class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                'nav-main-btn w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-all',
                'bg-ink text-paper shadow-soft' => $isActive,
                'text-ink hover:bg-subtle' => ! $isActive,
            ]); ?>"
        >
            <span class="flex items-center gap-3">
                <span class="w-1.5 h-1.5 rounded-full <?php echo e($isActive ? 'bg-paper' : 'bg-hairline'); ?>"></span>
                <span><?php echo e($label); ?></span>
            </span>
            <span class="flex items-center gap-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($item['badge'])): ?>
                    <span class="font-mono text-[10px]"><?php echo e($item['badge']); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            </span>
        </button>

        <div x-show="open" class="ml-4 pl-3 border-l border-hairline space-y-1">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php
                    $childActive = $active === ($child['key'] ?? '');
                    $childRoute = $child['route'] ?? $route;
                    $query = $child['query'] ?? [];
                ?>
                <a
                    href="<?php echo e($childRoute ? route($childRoute, $query) : '#'); ?>"
                    wire:navigate
                    class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                        'w-full flex items-center justify-between px-3 py-2 rounded-lg text-xs font-medium transition-colors',
                        'text-ink bg-subtle' => $childActive,
                        'text-muted hover:text-ink hover:bg-subtle' => ! $childActive,
                    ]); ?>"
                >
                    <span><?php echo e($child['label'] ?? ''); ?></span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($child['badge'])): ?>
                        <span class="font-mono text-[10px]"><?php echo e($child['badge']); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    <?php else: ?>
        <a
            href="<?php echo e($route ? route($route) : '#'); ?>"
            wire:navigate
            class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                'nav-main-btn w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-all',
                'bg-ink text-paper shadow-soft' => $isActive,
                'text-ink hover:bg-subtle' => ! $isActive,
            ]); ?>"
        >
            <span class="flex items-center gap-3">
                <span class="w-1.5 h-1.5 rounded-full <?php echo e($isActive ? 'bg-paper' : 'bg-hairline'); ?>"></span>
                <span><?php echo e($label); ?></span>
            </span>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($item['badge'])): ?>
                <span class="font-mono text-[10px]"><?php echo e($item['badge']); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </a>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/components/portal/nav-item.blade.php ENDPATH**/ ?>