<?php # [BlazeVersion]:{v3} ?>
<div class="max-w-7xl mx-auto space-y-6">
    <div class="space-y-6">
        <div>
            <span class="font-mono text-xs text-muted uppercase tracking-wider">Global Policy Enforcement</span>
            <h1 class="text-2xl font-semibold tracking-tight mt-1 text-ink">Platform Governance &amp; Root Audit Log</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-5 self-start overflow-hidden rounded-2xl border border-hairline bg-paper shadow-card">
                <div class="px-6 py-4 bg-ink text-paper flex items-center justify-between">
                    <span class="font-mono text-xs">GLOBAL COMPLIANCE POLICIES</span>
                    <span class="font-mono text-[10px] text-neutral-300">ENFORCED</span>
                </div>
                <div class="p-6 space-y-4 text-xs">
                    <label class="flex items-start justify-between gap-4 p-3.5 bg-subtle border border-hairline rounded-xl cursor-pointer">
                        <div>
                            <p class="font-semibold text-ink">Strict Term-Time Hour Cap (≤20h/wk)</p>
                            <p class="text-muted mt-0.5">Block enrolled student visa holders from applying to full-time roles.</p>
                        </div>
                        <input
                            type="checkbox"
                            checked
                            class="mt-0.5 shrink-0"
                            @change="window.dispatchEvent(new CustomEvent('portal-toast', { detail: { message: '✓ Global term-time hour guardrail policy updated.' } }))"
                        />
                    </label>
                    <label class="flex items-start justify-between gap-4 p-3.5 bg-subtle border border-hairline rounded-xl cursor-pointer">
                        <div>
                            <p class="font-semibold text-ink">Mandatory Employer KYB Gate</p>
                            <p class="text-muted mt-0.5">Require corporate registration &amp; sponsorship proof before posting.</p>
                        </div>
                        <input
                            type="checkbox"
                            checked
                            class="mt-0.5 shrink-0"
                            @change="window.dispatchEvent(new CustomEvent('portal-toast', { detail: { message: '✓ Mandatory Employer KYB policy updated.' } }))"
                        />
                    </label>
                    <label class="flex items-start justify-between gap-4 p-3.5 bg-subtle border border-hairline rounded-xl cursor-pointer">
                        <div>
                            <p class="font-semibold text-ink">Automated Registrar SIS Attestation</p>
                            <p class="text-muted mt-0.5">Attach cryptographic work-right seal to every submitted student CV.</p>
                        </div>
                        <input
                            type="checkbox"
                            checked
                            class="mt-0.5 shrink-0"
                            @change="window.dispatchEvent(new CustomEvent('portal-toast', { detail: { message: '✓ Registrar SIS attestation policy updated.' } }))"
                        />
                    </label>
                </div>
            </div>

            <div class="lg:col-span-7 overflow-hidden rounded-2xl border border-hairline bg-paper shadow-card">
                <div class="px-6 py-4 bg-subtle border-b border-hairline flex items-center justify-between">
                    <span class="font-mono text-xs font-semibold uppercase">Immutable Root Audit Ledger</span>
                    <button
                        type="button"
                        class="font-mono text-[11px] underline underline-offset-4 hover:opacity-75"
                        @click="window.dispatchEvent(new CustomEvent('portal-toast', { detail: { message: 'Root signing key copied.' } }))"
                    >
                        Copy Root Key
                    </button>
                </div>
                <div class="divide-y divide-hairline">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $auditLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="px-6 py-4 hover:bg-subtle/50 transition-colors">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-[11px] text-muted"><?php echo e($log['when']); ?></span>
                                <?php if (isset($component)) { $__componentOriginalab7baa01105b3dfe1e0cf1dfc58879b4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalab7baa01105b3dfe1e0cf1dfc58879b4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.badge','data' => ['tone' => 'subtle']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tone' => 'subtle']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
ROOT / <?php echo e(strtoupper($log['actor'])); ?> <?php echo $__env->renderComponent(); ?>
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
                            <p class="text-sm font-medium text-ink mt-1.5"><?php echo e($log['action']); ?></p>
                            <p class="text-xs text-muted mt-0.5"><?php echo e($log['target']); ?></p>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\laragon\www\studentsjob\resources\views\livewire\admin\governance.blade.php ENDPATH**/ ?>