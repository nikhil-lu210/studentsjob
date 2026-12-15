<?php # [BlazeVersion]:{v3} ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($placement['url']): ?>
    <a href="<?php echo e($placement['url']); ?>" wire:navigate class="text-sm font-medium text-ink underline decoration-hairline underline-offset-2 hover:decoration-ink"><?php echo e($placement['title']); ?></a>
<?php else: ?>
    <p class="text-sm font-medium text-ink"><?php echo e($placement['title']); ?></p>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<p class="mt-1 text-sm text-ink"><?php echo e($placement['company']); ?></p>
<p class="mt-0.5 text-sm text-muted"><?php echo e($placement['detail']); ?></p>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($placement['note']): ?>
    <p class="mt-1 text-xs text-muted"><?php echo e($placement['note']); ?></p>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/institute/partials/student-placement.blade.php ENDPATH**/ ?>