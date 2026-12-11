<?php # [BlazeVersion]:{v3} ?>
<?php
    $statusLabel = match ($profile->student_status?->value) {
        'cypriot' => __('Cypriot'),
        'eu' => __('EU / EEA'),
        'third_country' => __('Third country'),
        default => '—',
    };
?>

<div class="mx-auto w-full max-w-5xl space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0">
            <a
                href="<?php echo e(route('institute.approvals.students')); ?>"
                wire:navigate
                class="font-mono text-[11px] text-muted underline decoration-hairline underline-offset-2 hover:text-ink hover:decoration-ink"
            >
                ← <?php echo e(__('Back to approvals')); ?>

            </a>
            <h1 class="mt-2 text-2xl font-semibold tracking-tight text-ink"><?php echo e($profile->user?->name); ?></h1>
            <p class="mt-1 text-sm text-muted"><?php echo e($profile->user?->email); ?></p>
            <p class="mt-1 font-mono text-xs text-muted">
                <?php echo e(__('Student ID')); ?>: <?php echo e($profile->student_id ?? '—'); ?>

                · <?php echo e(__('Submitted')); ?>: <?php echo e($profile->profile_completed_at?->format('d M Y') ?? $profile->created_at?->format('d M Y') ?? '—'); ?>

            </p>
        </div>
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
<?php echo e(__('PENDING REVIEW')); ?> <?php echo $__env->renderComponent(); ?>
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

    <div class="grid gap-4 lg:grid-cols-2">
        <section class="rounded-2xl border border-hairline bg-paper p-5 shadow-card">
            <h2 class="font-mono text-[11px] uppercase tracking-wider text-muted"><?php echo e(__('Identity')); ?></h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="text-muted"><?php echo e(__('Status')); ?></dt>
                    <dd class="font-medium text-ink"><?php echo e($statusLabel); ?></dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-muted"><?php echo e(__('Passport / ID')); ?></dt>
                    <dd class="font-mono text-xs text-ink"><?php echo e(filled($profile->passport_no) ? __('On file') : '—'); ?></dd>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($needsResidence): ?>
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted"><?php echo e($residenceLabel ?: __('Residence document')); ?></dt>
                        <dd class="font-mono text-xs text-ink"><?php echo e(filled($profile->residence_doc_no) ? __('On file') : '—'); ?></dd>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="flex justify-between gap-4">
                    <dt class="text-muted"><?php echo e(__('Address')); ?></dt>
                    <dd class="max-w-[60%] text-right text-ink"><?php echo e($profile->house_address ?: '—'); ?></dd>
                </div>
            </dl>
        </section>

        <section class="rounded-2xl border border-hairline bg-paper p-5 shadow-card">
            <h2 class="font-mono text-[11px] uppercase tracking-wider text-muted"><?php echo e(__('Current enrolment')); ?></h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="text-muted"><?php echo e(__('Degree')); ?></dt>
                    <dd class="font-medium text-ink"><?php echo e($profile->degreeType?->name ?? '—'); ?></dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-muted"><?php echo e(__('Program')); ?></dt>
                    <dd class="max-w-[60%] text-right font-medium text-ink"><?php echo e($profile->program?->name ?? '—'); ?></dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-muted"><?php echo e(__('Start session')); ?></dt>
                    <dd class="font-medium text-ink">
                        <?php echo e($profile->academicSession?->name ?? '—'); ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($profile->start_year): ?>
                            <?php echo e($profile->start_year); ?>

                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-muted"><?php echo e(__('Weekly hours cap')); ?></dt>
                    <dd class="font-mono text-xs text-ink"><?php echo e($profile->max_weekly_hours ?? '—'); ?></dd>
                </div>
            </dl>
        </section>

        <section class="rounded-2xl border border-hairline bg-paper p-5 shadow-card">
            <h2 class="font-mono text-[11px] uppercase tracking-wider text-muted"><?php echo e(__('Contact')); ?></h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="text-muted"><?php echo e(__('Phone')); ?></dt>
                    <dd class="font-mono text-xs text-ink"><?php echo e($profile->phone ?: '—'); ?></dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-muted"><?php echo e(__('Secondary phone')); ?></dt>
                    <dd class="font-mono text-xs text-ink"><?php echo e($profile->secondary_phone ?: '—'); ?></dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-muted"><?php echo e(__('Emergency contact')); ?></dt>
                    <dd class="max-w-[60%] text-right text-ink">
                        <?php echo e($profile->emergency_contact_name ?: '—'); ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($profile->emergency_contact_phone): ?>
                            <span class="mt-0.5 block font-mono text-xs text-muted"><?php echo e($profile->emergency_contact_phone); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-muted"><?php echo e(__('Preferred contact')); ?></dt>
                    <dd class="font-medium text-ink"><?php echo e($profile->preferred_contact_method ?: '—'); ?></dd>
                </div>
            </dl>
        </section>

        <section class="rounded-2xl border border-hairline bg-paper p-5 shadow-card">
            <h2 class="font-mono text-[11px] uppercase tracking-wider text-muted"><?php echo e(__('Documents')); ?></h2>
            <ul class="mt-4 space-y-3">
                <li class="flex items-center justify-between gap-3 rounded-xl border border-hairline bg-subtle/40 px-3.5 py-3">
                    <div>
                        <p class="text-sm font-medium text-ink"><?php echo e(__('Passport / national ID scan')); ?></p>
                        <p class="mt-0.5 font-mono text-[11px] text-muted">
                            <?php echo e($profile->passport_document_path ? __('Uploaded') : __('Missing')); ?>

                        </p>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($profile->passport_document_path): ?>
                        <a
                            href="<?php echo e(route('staff.documents.download', ['studentProfile' => $profile, 'kind' => 'passport'])); ?>"
                            class="shrink-0 rounded-lg border border-hairline bg-paper px-3 py-1.5 font-mono text-[11px] hover:border-ink"
                        >
                            <?php echo e(__('Download')); ?>

                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($needsResidence): ?>
                    <li class="flex items-center justify-between gap-3 rounded-xl border border-hairline bg-subtle/40 px-3.5 py-3">
                        <div>
                            <p class="text-sm font-medium text-ink"><?php echo e($residenceLabel ?: __('Residence document')); ?></p>
                            <p class="mt-0.5 font-mono text-[11px] text-muted">
                                <?php echo e($profile->residence_document_path ? __('Uploaded') : __('Missing')); ?>

                            </p>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($profile->residence_document_path): ?>
                            <a
                                href="<?php echo e(route('staff.documents.download', ['studentProfile' => $profile, 'kind' => 'residence'])); ?>"
                                class="shrink-0 rounded-lg border border-hairline bg-paper px-3 py-1.5 font-mono text-[11px] hover:border-ink"
                            >
                                <?php echo e(__('Download')); ?>

                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </li>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </ul>
        </section>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($profile->educations->isNotEmpty()): ?>
        <section class="rounded-2xl border border-hairline bg-paper p-5 shadow-card">
            <h2 class="font-mono text-[11px] uppercase tracking-wider text-muted"><?php echo e(__('Education history')); ?></h2>
            <ul class="mt-4 divide-y divide-hairline">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $profile->educations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $education): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <li class="flex flex-col gap-1 py-3 first:pt-0 last:pb-0 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm font-medium text-ink"><?php echo e($education->institution); ?></p>
                            <p class="text-xs text-muted">
                                <?php echo e($education->programme ?: __('Programme not listed')); ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($education->level): ?>
                                    · <?php echo e($education->level); ?>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>
                        </div>
                        <p class="font-mono text-[11px] text-muted">
                            <?php echo e($education->start_year ?: '—'); ?>

                            –
                            <?php echo e($education->end_year ?: ($education->is_current ? __('Present') : '—')); ?>

                        </p>
                    </li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </ul>
        </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <section class="rounded-2xl border border-hairline bg-paper p-5 shadow-card">
        <h2 class="text-base font-semibold tracking-tight text-ink"><?php echo e(__('Decision')); ?></h2>
        <p class="mt-1 text-sm text-muted">
            <?php echo e(__('Approve to let this student apply to verified jobs, or reject with a clear reason they can fix.')); ?>

        </p>

        <div class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-start">
            <button
                type="button"
                wire:click="approve"
                wire:loading.attr="disabled"
                class="inline-flex items-center justify-center rounded-xl bg-ink px-5 py-2.5 font-mono text-xs text-paper transition-opacity hover:opacity-90 disabled:opacity-60"
            >
                <span wire:loading.remove wire:target="approve"><?php echo e(__('Approve documents')); ?></span>
                <span wire:loading wire:target="approve"><?php echo e(__('Approving…')); ?></span>
            </button>

            <div class="min-w-0 flex-1 space-y-3">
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
<?php echo e(__('Rejection reason')); ?> <?php echo $__env->renderComponent(); ?>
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
                <button
                    type="button"
                    wire:click="reject"
                    wire:loading.attr="disabled"
                    class="inline-flex items-center justify-center rounded-xl border border-hairline bg-paper px-5 py-2.5 font-mono text-xs transition-colors hover:border-ink disabled:opacity-60"
                >
                    <span wire:loading.remove wire:target="reject"><?php echo e(__('Reject with reason')); ?></span>
                    <span wire:loading wire:target="reject"><?php echo e(__('Rejecting…')); ?></span>
                </button>
            </div>
        </div>
    </section>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/institute/approvals/student-show.blade.php ENDPATH**/ ?>