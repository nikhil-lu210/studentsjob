<?php # [BlazeVersion]:{v3} ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($placement['profileUrl']): ?>
    <a href="<?php echo e($placement['profileUrl']); ?>" wire:navigate class="text-sm font-medium text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink"><?php echo e($placement['name']); ?></a>
<?php else: ?>
    <p class="text-sm font-medium text-ink"><?php echo e($placement['name']); ?></p>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($placement['jobUrl']): ?>
    <a href="<?php echo e($placement['jobUrl']); ?>" wire:navigate class="mt-1 block text-sm text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink"><?php echo e($placement['title']); ?></a>
<?php else: ?>
    <p class="mt-1 text-sm text-ink"><?php echo e($placement['title']); ?></p>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($placement['detail'] !== ''): ?>
    <p class="mt-0.5 text-sm text-muted"><?php echo e($placement['detail']); ?></p>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<p class="mt-1 text-xs text-muted">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($placement['joined']): ?>
        <?php echo e($whenLabel); ?> <?php echo e($placement['joined']); ?>

    <?php else: ?>
        <?php echo e(__('Joining date not set')); ?>

    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</p>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($placement['note']): ?>
    <p class="mt-1 text-xs text-muted"><?php echo e($placement['note']); ?></p>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/institute/partials/employer-placement.blade.php ENDPATH**/ ?>