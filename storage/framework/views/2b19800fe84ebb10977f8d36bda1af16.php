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
        <div class="absolute right-0 z-40 mt-2 w-80 overflow-hidden rounded-xl border border-hairline bg-paper shadow-dropdown">
            <div class="flex items-center justify-between gap-3 border-b border-hairline px-4 py-3">
                <span class="text-sm font-semibold text-ink"><?php echo e(__('Notifications')); ?></span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unread > 0): ?>
                    <span class="rounded bg-ink px-1.5 py-0.5 font-mono text-[10px] text-paper"><?php echo e(__(':count new', ['count' => $unread])); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div class="max-h-80 divide-y divide-hairline overflow-y-auto text-sm">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php $isNew = $item->read_at === null; ?>
                    <button type="button" wire:click="markRead('<?php echo e($item->id); ?>')" class="block w-full px-4 py-3 text-left hover:bg-subtle <?php echo e($isNew ? 'bg-subtle' : ''); ?>">
                        <span class="flex items-start justify-between gap-3">
                            <span class="font-medium <?php echo e($isNew ? 'text-ink' : 'text-muted'); ?>"><?php echo e($item->data['title'] ?? __('Update')); ?></span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isNew): ?>
                                <span class="shrink-0 rounded bg-ink px-1.5 py-0.5 font-mono text-[10px] uppercase tracking-wider text-paper"><?php echo e(__('New')); ?></span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </span>
                        <span class="mt-1 block text-xs <?php echo e($isNew ? 'text-ink' : 'text-muted'); ?>"><?php echo e($item->data['body'] ?? ''); ?></span>
                        <span class="mt-1 block font-mono text-[10px] text-muted"><?php echo e($item->created_at?->timezone(config('app.business_timezone'))->format('d M Y, H:i')); ?></span>
                    </button>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <p class="px-4 py-6 text-sm text-muted"><?php echo e(__('No notifications yet.')); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div class="flex items-center justify-between gap-3 border-t border-hairline px-4 py-3">
                <button type="button" wire:click="markAllRead" class="font-mono text-[11px] text-ink underline decoration-hairline underline-offset-2 <?php echo e($unread === 0 ? 'pointer-events-none text-muted' : ''); ?>" <?php if($unread === 0): echo 'disabled'; endif; ?>><?php echo e(__('Mark all as read')); ?></button>
                <a href="<?php echo e(route('notifications')); ?>" wire:navigate class="font-mono text-[11px] text-ink underline decoration-hairline underline-offset-2"><?php echo e(__('See all')); ?></a>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/portal/notification-menu.blade.php ENDPATH**/ ?>