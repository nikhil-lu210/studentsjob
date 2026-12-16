<?php # [BlazeVersion]:{v3} ?>
<?php
    $student = $students->first();
    $profile?->loadMissing(['institution', 'program', 'degreeType']);
    $userName = auth()->user()?->name ?? ($student['name'] ?? '');
    $userEmail = auth()->user()?->email ?? '';
    $studentId = $profile?->student_id ?: ($student['id'] ?? '—');
    $institutionName = $profile?->institution?->name ?? __('Your institute');
    $programmeName = trim(($profile?->degreeType?->name ? $profile->degreeType->name.' · ' : '').($profile?->program?->name ?? ''));
    $hoursCap = $profile?->max_weekly_hours ? $profile->max_weekly_hours.'h/wk' : ($student['hours'] ?? '—');
    $showCv = in_array($filter, ['all', 'cv'], true);
    $showHours = in_array($filter, ['all', 'hours'], true);
?>

<div class="max-w-7xl mx-auto space-y-6">
    <div class="max-w-7xl mx-auto space-y-6">
        <div>
            <span class="font-mono text-xs text-muted uppercase tracking-wider">Registrar &amp; Immigration Compliance</span>
            <h1 class="text-2xl font-semibold tracking-tight mt-1 text-ink">Legal Work-Right &amp; CV Passport</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <?php if (isset($component)) { $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.card','data' => ['padding' => false,'class' => 'lg:col-span-7 overflow-hidden','id' => 'certificate']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['padding' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false),'class' => 'lg:col-span-7 overflow-hidden','id' => 'certificate']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <div class="px-6 py-4 bg-ink text-paper flex items-center justify-between">
                    <div class="flex items-center gap-2 font-mono text-xs">
                        <span class="w-2 h-2 rounded-full bg-paper"></span>
                        <span>OFFICIAL WORK-ELIGIBILITY ATTESTATION</span>
                    </div>
                    <span class="font-mono text-[11px] text-neutral-300">2026–2027</span>
                </div>
                <div class="p-6 sm:p-7 space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-hairline">
                        <div>
                            <p class="font-mono text-[11px] text-muted uppercase">Verified Candidate</p>
                            <h2 class="text-xl font-semibold text-ink mt-0.5"><?php echo e($userName); ?></h2>
                            <p class="font-mono text-xs text-muted mt-0.5"><?php echo e($userEmail); ?></p>
                        </div>
                        <div class="px-3.5 py-2 bg-subtle border border-hairline rounded-xl font-mono text-xs text-ink">
                            ID: <?php echo e($studentId); ?>

                        </div>
                    </div>

                    <?php if (isset($component)) { $__componentOriginal84e0e17c30b5313c5bcf8c653da95c1c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal84e0e17c30b5313c5bcf8c653da95c1c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.seal.work-right','data' => ['label' => 'Institute Work-Right Seal','status' => 'ACTIVE','detail' => $hoursCap . ' • ' . $institutionName]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('seal.work-right'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Institute Work-Right Seal','status' => 'ACTIVE','detail' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hoursCap . ' • ' . $institutionName)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                        <p class="font-mono text-[10px] text-muted mt-2"><?php echo e(__('Documents')); ?>: <?php echo e(strtoupper((string) ($profile?->documents_status?->value ?? '—'))); ?></p>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal84e0e17c30b5313c5bcf8c653da95c1c)): ?>
<?php $attributes = $__attributesOriginal84e0e17c30b5313c5bcf8c653da95c1c; ?>
<?php unset($__attributesOriginal84e0e17c30b5313c5bcf8c653da95c1c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal84e0e17c30b5313c5bcf8c653da95c1c)): ?>
<?php $component = $__componentOriginal84e0e17c30b5313c5bcf8c653da95c1c; ?>
<?php unset($__componentOriginal84e0e17c30b5313c5bcf8c653da95c1c); ?>
<?php endif; ?>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="p-4 bg-subtle border border-hairline rounded-xl space-y-1">
                            <span class="font-mono text-[10px] text-muted uppercase">Issuing Institute</span>
                            <p class="font-semibold text-ink"><?php echo e($institutionName); ?></p>
                            <p class="text-muted"><?php echo e($programmeName !== '' ? $programmeName : '—'); ?></p>
                        </div>
                        <div class="p-4 bg-subtle border border-hairline rounded-xl space-y-1">
                            <span class="font-mono text-[10px] text-muted uppercase">Statutory Authorization</span>
                            <p class="font-semibold text-ink">Student Visa (Term-Time)</p>
                            <p class="text-muted">Max 20 hrs/week • Full-time in recess</p>
                        </div>
                        <div class="p-4 bg-subtle border border-hairline rounded-xl space-y-1">
                            <span class="font-mono text-[10px] text-muted uppercase">Verification Hash</span>
                            <p class="font-mono font-semibold text-ink"><?php echo e($studentId); ?></p>
                            <p class="text-muted">Auto-attached to all applications</p>
                        </div>
                        <div class="p-4 bg-subtle border border-hairline rounded-xl space-y-1">
                            <span class="font-mono text-[10px] text-muted uppercase">Cohort</span>
                            <p class="font-semibold text-ink"><?php echo e($student['cohort'] ?? 'Term-Time'); ?></p>
                            <p class="text-muted"><?php echo e($hoursCap); ?> verified weekly cap</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <button type="button" class="px-4 py-2.5 bg-ink text-paper text-xs font-mono rounded-xl shadow-soft hover:bg-neutral-800 transition-colors">
                            COPY VERIFICATION CODE
                        </button>
                        <button type="button" class="px-4 py-2.5 bg-paper border border-hairline text-ink text-xs font-mono rounded-xl shadow-soft hover:border-ink transition-colors">
                            DOWNLOAD ATTESTATION PDF
                        </button>
                    </div>
                </div>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93)): ?>
<?php $attributes = $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93; ?>
<?php unset($__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldae4cd48acb67888a4631e1ba48f2f93)): ?>
<?php $component = $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93; ?>
<?php unset($__componentOriginaldae4cd48acb67888a4631e1ba48f2f93); ?>
<?php endif; ?>

            <div class="lg:col-span-5 space-y-6">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showCv && $profile): ?>
                    <?php if (isset($component)) { $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.card','data' => ['padding' => false,'class' => 'overflow-hidden','id' => 'cv']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['padding' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false),'class' => 'overflow-hidden','id' => 'cv']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                        <div class="border-b border-hairline px-5 py-4">
                            <span class="font-mono text-xs font-semibold uppercase">CV, certificates &amp; transcripts</span>
                            <p class="mt-1 text-xs text-muted"><?php echo e(__('PDF, JPG, or PNG, up to 5 MB. The career office can open these files.')); ?></p>
                        </div>
                        <?php if (isset($component)) { $__componentOriginal018e291691798a72bf50ee7bb1ff5565 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal018e291691798a72bf50ee7bb1ff5565 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.student.file-slot','data' => ['label' => __('CV'),'hint' => __('No CV uploaded yet.'),'path' => $profile->cv_path,'model' => 'cv_upload','downloadUrl' => $profile->cv_path ? route('student.documents.download', ['studentProfile' => $profile, 'kind' => 'cv']) : null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('student.file-slot'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('CV')),'hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('No CV uploaded yet.')),'path' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($profile->cv_path),'model' => 'cv_upload','download-url' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($profile->cv_path ? route('student.documents.download', ['studentProfile' => $profile, 'kind' => 'cv']) : null)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal018e291691798a72bf50ee7bb1ff5565)): ?>
<?php $attributes = $__attributesOriginal018e291691798a72bf50ee7bb1ff5565; ?>
<?php unset($__attributesOriginal018e291691798a72bf50ee7bb1ff5565); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal018e291691798a72bf50ee7bb1ff5565)): ?>
<?php $component = $__componentOriginal018e291691798a72bf50ee7bb1ff5565; ?>
<?php unset($__componentOriginal018e291691798a72bf50ee7bb1ff5565); ?>
<?php endif; ?>
                        <?php if (isset($component)) { $__componentOriginal018e291691798a72bf50ee7bb1ff5565 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal018e291691798a72bf50ee7bb1ff5565 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.student.file-slot','data' => ['label' => __('Certificates'),'hint' => __('Degree or award certificates.'),'path' => $profile->certificate_path,'model' => 'certificate_upload','downloadUrl' => $profile->certificate_path ? route('student.documents.download', ['studentProfile' => $profile, 'kind' => 'certificate']) : null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('student.file-slot'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Certificates')),'hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Degree or award certificates.')),'path' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($profile->certificate_path),'model' => 'certificate_upload','download-url' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($profile->certificate_path ? route('student.documents.download', ['studentProfile' => $profile, 'kind' => 'certificate']) : null)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal018e291691798a72bf50ee7bb1ff5565)): ?>
<?php $attributes = $__attributesOriginal018e291691798a72bf50ee7bb1ff5565; ?>
<?php unset($__attributesOriginal018e291691798a72bf50ee7bb1ff5565); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal018e291691798a72bf50ee7bb1ff5565)): ?>
<?php $component = $__componentOriginal018e291691798a72bf50ee7bb1ff5565; ?>
<?php unset($__componentOriginal018e291691798a72bf50ee7bb1ff5565); ?>
<?php endif; ?>
                        <?php if (isset($component)) { $__componentOriginal018e291691798a72bf50ee7bb1ff5565 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal018e291691798a72bf50ee7bb1ff5565 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.student.file-slot','data' => ['label' => __('Transcripts'),'hint' => __('Official academic transcript.'),'path' => $profile->transcript_path,'model' => 'transcript_upload','downloadUrl' => $profile->transcript_path ? route('student.documents.download', ['studentProfile' => $profile, 'kind' => 'transcript']) : null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('student.file-slot'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Transcripts')),'hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Official academic transcript.')),'path' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($profile->transcript_path),'model' => 'transcript_upload','download-url' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($profile->transcript_path ? route('student.documents.download', ['studentProfile' => $profile, 'kind' => 'transcript']) : null)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal018e291691798a72bf50ee7bb1ff5565)): ?>
<?php $attributes = $__attributesOriginal018e291691798a72bf50ee7bb1ff5565; ?>
<?php unset($__attributesOriginal018e291691798a72bf50ee7bb1ff5565); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal018e291691798a72bf50ee7bb1ff5565)): ?>
<?php $component = $__componentOriginal018e291691798a72bf50ee7bb1ff5565; ?>
<?php unset($__componentOriginal018e291691798a72bf50ee7bb1ff5565); ?>
<?php endif; ?>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93)): ?>
<?php $attributes = $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93; ?>
<?php unset($__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldae4cd48acb67888a4631e1ba48f2f93)): ?>
<?php $component = $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93; ?>
<?php unset($__componentOriginaldae4cd48acb67888a4631e1ba48f2f93); ?>
<?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showHours): ?>
                    <?php if (isset($component)) { $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.card','data' => ['class' => 'space-y-4','id' => 'hours']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'space-y-4','id' => 'hours']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                        <div class="flex items-center justify-between">
                            <span class="font-mono text-xs font-semibold uppercase">Term-Time Hour Cap</span>
                            <span class="font-mono text-xs font-semibold text-ink">0 / 20 HRS</span>
                        </div>
                        <p class="text-xs text-muted leading-relaxed">
                            Students on academic study permits may work up to 20 hours per week during active lecture weeks.
                            The portal blocks overlapping part-time contracts that exceed statutory limits.
                        </p>
                        <div class="w-full h-2 bg-subtle border border-hairline rounded-full overflow-hidden">
                            <div class="w-[5%] h-full bg-ink"></div>
                        </div>
                        <p class="font-mono text-[11px] text-muted">STATUS: ELIGIBLE FOR PART-TIME &amp; GRADUATE ROLES</p>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93)): ?>
<?php $attributes = $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93; ?>
<?php unset($__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldae4cd48acb67888a4631e1ba48f2f93)): ?>
<?php $component = $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93; ?>
<?php unset($__componentOriginaldae4cd48acb67888a4631e1ba48f2f93); ?>
<?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\laragon\www\studentsjob\resources\views/livewire/student/credentials.blade.php ENDPATH**/ ?>