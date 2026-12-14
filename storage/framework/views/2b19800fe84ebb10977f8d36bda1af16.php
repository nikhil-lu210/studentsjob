<?php # [BlazeVersion]:{v3} ?>
<div class="relative" @click.outside="$wire.open = false">
    <button type="button" class="relative p-2.5 rounded-lg border border-hairline bg-paper shadow-soft" wire:click="$toggle('open')" aria-label="<?php echo e(__('Notifications')); ?>">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0a3 3 0 11-6 0" />
        </svg>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unread > 0): ?>
            <span class="absolute top-1.5 right-1.5 min-w-4 rounded-full bg-ink px-1 text-center font-mono text-[9px] leading-4 text-paper"><?php echo e($unread); ?></span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </button>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($open): ?>
        <div class="absolute right-0 mt-2 w-80 bg-paper border border-hairline rounded-xl shadow-dropdown overflow-hidden">
            <div class="px-4 py-3 border-b border-hairline flex items-center justify-between">
                <span class="text-sm font-semibold"><?php echo e(__('Notifications')); ?></span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unread > 0): ?>
                    <span class="font-mono text-[10px] px-1.5 py-0.5 bg-ink text-paper rounded"><?php echo e($unread); ?> <?php echo e(__('new')); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div class="divide-y divide-hairline max-h-80 overflow-y-auto text-sm">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <button type="button" wire:click="markRead('<?php echo e($item->id); ?>')" class="block w-full px-4 py-3 text-left hover:bg-subtle">
                        <p class="font-medium text-ink"><?php echo e($item->data['title'] ?? __('Update')); ?></p>
                        <p class="mt-1 text-xs text-muted"><?php echo e($item->data['body'] ?? ''); ?></p>
                        <p class="mt-1 font-mono text-[10px] text-muted"><?php echo e($item->created_at?->timezone(config('app.business_timezone'))->format('d M Y, H:i')); ?></p>
                    </button>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <p class="px-4 py-6 text-sm text-muted"><?php echo e(__('No notifications yet.')); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/portal/notification-menu.blade.php ENDPATH**/ ?>