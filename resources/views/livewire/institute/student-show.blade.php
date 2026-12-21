@php
    use App\Enums\DocumentsStatus;

    $docs = $profile->documents_status;
@endphp

<div>
    <x-student.record
        :profile="$profile"
        portal="institute"
        :tab="$tab"
        :back-url="route('institute.students')"
        :back-label="__('← Back to students')"
        :needs-residence="$needsResidence"
        :residence-label="$residenceLabel"
        :resolution="$resolution"
        :routine="$routine"
        :slots-by-day="$slotsByDay"
        :routine-counts="$routineCounts"
        :routine-days="$routineDays"
        :routine-day="$routineDay"
        :total-routine-slots="$totalRoutineSlots"
        :applications="$applications"
        can-upload
    >
        <x-slot:actions>
            @if ($editing)
                <button type="button" wire:click="cancelEditing" class="inline-flex h-9 items-center justify-center rounded-lg border border-hairline bg-paper px-3.5 text-sm font-medium text-ink hover:border-ink">
                    {{ __('Cancel edit') }}
                </button>
            @else
                <button type="button" wire:click="startEditing" class="inline-flex h-9 items-center justify-center rounded-lg bg-ink px-3.5 text-sm font-medium text-paper hover:opacity-90">
                    {{ __('Edit student') }}
                </button>
            @endif
            <button type="button" wire:click="openDeleteModal" class="inline-flex h-9 items-center justify-center rounded-lg border px-3.5 text-sm font-medium text-white hover:opacity-90" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">
                {{ __('Delete student') }}
            </button>
            @if ($isPending)
                <a href="{{ route('institute.approvals.students') }}" wire:navigate class="inline-flex h-9 items-center justify-center rounded-lg border border-hairline bg-paper px-3.5 text-sm font-medium text-ink hover:border-ink">
                    {{ __('Approvals queue') }}
                </a>
            @endif
            @if ($canApprove)
                <button type="button" wire:click="openApproveModal" class="inline-flex h-9 items-center justify-center rounded-lg bg-ink px-3.5 text-sm font-medium text-paper hover:opacity-90">
                    {{ __('Approve') }}
                </button>
            @endif
            @if ($canReject)
                <button type="button" wire:click="openRejectModal" class="inline-flex h-9 items-center justify-center rounded-lg border px-3.5 text-sm font-medium text-white hover:opacity-90" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">
                    {{ $docs === DocumentsStatus::Approved ? __('Revoke') : __('Reject') }}
                </button>
            @endif
        </x-slot:actions>

        <x-slot:editor>
            @if ($editing)
                <form wire:submit="saveStudent" class="space-y-5 rounded-2xl border border-hairline bg-paper p-5 shadow-card sm:p-6">
                    <div>
                        <h2 class="text-base font-semibold text-ink">{{ __('Edit student record') }}</h2>
                        <p class="mt-1 text-sm text-muted">{{ __('Update this student’s account and profile. Changes apply immediately.') }}</p>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-form.field>
                            <x-form.label required>{{ __('Name') }}</x-form.label>
                            <x-form.input wire:model="name" type="text" />
                            <x-form.error name="name" />
                        </x-form.field>
                        <x-form.field>
                            <x-form.label required>{{ __('Email') }}</x-form.label>
                            <x-form.input wire:model="email" type="email" />
                            <x-form.error name="email" />
                        </x-form.field>
                        <x-form.field>
                            <x-form.label required>{{ __('Student ID') }}</x-form.label>
                            <x-form.input wire:model="student_id" type="text" />
                            <x-form.error name="student_id" />
                        </x-form.field>
                        <x-form.field>
                            <x-form.label required>{{ __('Status') }}</x-form.label>
                            <x-form.nice-select
                                model="student_status"
                                :value="$student_status"
                                :placeholder="__('Select status')"
                                :options="[
                                    ['value' => 'cypriot', 'label' => __('Cypriot')],
                                    ['value' => 'eu', 'label' => __('EU / EEA')],
                                    ['value' => 'third_country', 'label' => __('Third country')],
                                ]"
                            />
                            <x-form.error name="student_status" />
                        </x-form.field>
                        <x-form.field>
                            <x-form.label required>{{ __('Degree') }}</x-form.label>
                            <x-form.nice-select
                                model="degree_type_id"
                                :value="$degree_type_id"
                                :placeholder="__('Select degree')"
                                :options="$degreeTypes->map(fn ($degree) => ['value' => $degree->id, 'label' => $degree->name])->values()->all()"
                            />
                            <x-form.error name="degree_type_id" />
                        </x-form.field>
                        <x-form.field class="sm:col-span-2">
                            <x-form.label required>{{ __('Programme') }}</x-form.label>
                            <x-form.select2
                                model="program_id"
                                :value="$program_id"
                                :placeholder="__('Search programme')"
                                :options="$programs->map(fn ($program) => ['value' => $program->id, 'label' => trim(($program->degreeType?->name ? $program->degreeType->name.' · ' : '').$program->name)])->values()->all()"
                            />
                            <x-form.error name="program_id" />
                        </x-form.field>
                        <x-form.field>
                            <x-form.label required>{{ __('Session') }}</x-form.label>
                            <x-form.nice-select
                                model="academic_session_id"
                                :value="$academic_session_id"
                                :placeholder="__('Select session')"
                                :options="$sessions->map(fn ($session) => ['value' => $session->id, 'label' => $session->name])->values()->all()"
                            />
                            <x-form.error name="academic_session_id" />
                        </x-form.field>
                        <x-form.field>
                            <x-form.label required>{{ __('Start year') }}</x-form.label>
                            <x-form.input wire:model="start_year" type="number" />
                            <x-form.error name="start_year" />
                        </x-form.field>
                        <x-form.field>
                            <x-form.label required>{{ __('Weekly hour cap') }}</x-form.label>
                            <x-form.input wire:model="max_weekly_hours" type="number" min="{{ \App\Support\Student\StudentWeeklyHours::MIN }}" max="{{ \App\Support\Student\StudentWeeklyHours::MAX }}" />
                            <x-form.error name="max_weekly_hours" />
                        </x-form.field>
                        <x-form.field>
                            <x-form.label required>{{ __('House address') }}</x-form.label>
                            <x-form.input wire:model="house_address" type="text" />
                            <x-form.error name="house_address" />
                        </x-form.field>
                        <x-form.field>
                            <x-form.label required>{{ __('Phone') }}</x-form.label>
                            <x-form.input wire:model="phone" type="text" />
                            <x-form.error name="phone" />
                        </x-form.field>
                        <x-form.field>
                            <x-form.label>{{ __('Secondary / WhatsApp') }}</x-form.label>
                            <x-form.input wire:model="secondary_phone" type="text" />
                            <x-form.error name="secondary_phone" />
                        </x-form.field>
                        <x-form.field>
                            <x-form.label>{{ __('Emergency contact') }}</x-form.label>
                            <x-form.input wire:model="emergency_contact_name" type="text" />
                            <x-form.error name="emergency_contact_name" />
                        </x-form.field>
                        <x-form.field>
                            <x-form.label>{{ __('Emergency phone') }}</x-form.label>
                            <x-form.input wire:model="emergency_contact_phone" type="text" />
                            <x-form.error name="emergency_contact_phone" />
                        </x-form.field>
                        <x-form.field>
                            <x-form.label required>{{ __('Preferred contact') }}</x-form.label>
                            <x-form.nice-select
                                model="preferred_contact_method"
                                :value="$preferred_contact_method"
                                :placeholder="__('Select method')"
                                :options="[
                                    ['value' => 'email', 'label' => __('Email')],
                                    ['value' => 'phone', 'label' => __('Phone')],
                                    ['value' => 'whatsapp', 'label' => __('WhatsApp')],
                                ]"
                            />
                            <x-form.error name="preferred_contact_method" />
                        </x-form.field>
                        <x-form.field>
                            <x-form.label>{{ __('Passport or national ID') }}</x-form.label>
                            <x-form.input wire:model="passport_no" type="text" />
                            <x-form.error name="passport_no" />
                        </x-form.field>
                        <x-form.field>
                            <x-form.label>{{ __('Residence document number') }}</x-form.label>
                            <x-form.input wire:model="residence_doc_no" type="text" />
                            <x-form.error name="residence_doc_no" />
                        </x-form.field>
                        <x-form.field>
                            <x-form.label>{{ __('Documents') }}</x-form.label>
                            <x-form.nice-select
                                model="documents_status"
                                :value="$documents_status"
                                :placeholder="__('Not reviewed')"
                                :options="[
                                    ['value' => 'pending', 'label' => __('Pending')],
                                    ['value' => 'approved', 'label' => __('Approved')],
                                    ['value' => 'rejected', 'label' => __('Rejected')],
                                ]"
                            />
                            <x-form.error name="documents_status" />
                        </x-form.field>
                    </div>

                    <div class="flex flex-wrap gap-x-6 gap-y-3">
                        <x-form.checkbox wire:model="is_first_semester">{{ __('First semester') }}</x-form.checkbox>
                        <x-form.checkbox wire:model="has_no_job_experience">{{ __('No job experience') }}</x-form.checkbox>
                    </div>

                    <div class="flex justify-end border-t border-hairline pt-4">
                        <button type="submit" class="inline-flex rounded-lg bg-ink px-3.5 py-2 font-mono text-[11px] text-paper hover:opacity-90">
                            {{ __('Save student') }}
                        </button>
                    </div>
                </form>
            @endif
        </x-slot:editor>
    </x-student.record>

    <x-portal.modal wire:model="deleteModalOpen" :title="__('Delete student')" maxWidth="max-w-md">
        <p class="text-sm leading-relaxed text-muted">
            {{ __('This permanently removes :name and their applications, documents, and profile. This cannot be undone.', ['name' => $profile->user?->name ?? __('this student')]) }}
        </p>
        <x-slot:footer>
            <div class="flex flex-wrap justify-end gap-2">
                <button type="button" wire:click="closeDeleteModal" class="rounded-lg border border-hairline bg-paper px-3.5 py-2 font-mono text-[11px] hover:border-ink">
                    {{ __('Cancel') }}
                </button>
                <button type="button" wire:click="deleteStudent" class="rounded-lg px-3.5 py-2 font-mono text-[11px] text-white hover:opacity-90" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">
                    {{ __('Delete student') }}
                </button>
            </div>
        </x-slot:footer>
    </x-portal.modal>

    <x-portal.modal wire:model="approveModalOpen" :title="__('Approve documents')" maxWidth="max-w-md">
        <p class="text-sm leading-relaxed text-muted">
            {{ __('This lets the student apply to verified jobs. You can revoke approval later if needed.') }}
        </p>
        <x-slot:footer>
            <div class="flex flex-wrap justify-end gap-2">
                <button type="button" wire:click="closeApproveModal" class="rounded-lg border border-hairline bg-paper px-3.5 py-2 font-mono text-[11px] hover:border-ink">
                    {{ __('Cancel') }}
                </button>
                <button type="button" wire:click="approve" wire:loading.attr="disabled" class="rounded-lg bg-ink px-3.5 py-2 font-mono text-[11px] text-paper disabled:opacity-60">
                    <span wire:loading.remove wire:target="approve">{{ __('Confirm approve') }}</span>
                    <span wire:loading wire:target="approve">{{ __('Approving…') }}</span>
                </button>
            </div>
        </x-slot:footer>
    </x-portal.modal>

    <x-portal.modal
        wire:model="rejectModalOpen"
        :title="$docs === DocumentsStatus::Approved ? __('Revoke approval') : __('Reject documents')"
        maxWidth="max-w-md"
    >
        <div class="space-y-3">
            <p class="text-sm leading-relaxed text-muted">
                @if ($docs === DocumentsStatus::Approved)
                    {{ __('The student will lose apply access until documents are approved again. Please explain why.') }}
                @else
                    {{ __('Tell the student what to fix. They will see this reason on their portal.') }}
                @endif
            </p>
            <x-form.field>
                <x-form.label required>{{ __('Reason') }}</x-form.label>
                <x-form.textarea
                    wire:model="rejectionReason"
                    rows="3"
                    placeholder="{{ __('Explain what needs to be fixed…') }}"
                />
                <x-form.error name="reason" />
            </x-form.field>
        </div>
        <x-slot:footer>
            <div class="flex flex-wrap justify-end gap-2">
                <button type="button" wire:click="closeRejectModal" class="rounded-lg border border-hairline bg-paper px-3.5 py-2 font-mono text-[11px] hover:border-ink">
                    {{ __('Cancel') }}
                </button>
                <button type="button" wire:click="reject" wire:loading.attr="disabled" class="rounded-lg px-3.5 py-2 font-mono text-[11px] text-white hover:opacity-90 disabled:opacity-60" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">
                    <span wire:loading.remove wire:target="reject">{{ __('Confirm') }}</span>
                    <span wire:loading wire:target="reject">{{ __('Saving…') }}</span>
                </button>
            </div>
        </x-slot:footer>
    </x-portal.modal>
</div>
