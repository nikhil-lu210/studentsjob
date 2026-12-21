<div>
    <x-student.record
        :profile="$profile"
        portal="admin"
        :tab="$tab"
        :back-url="route('admin.students')"
        :back-label="__('← All students')"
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
            @php
                $docs = $profile->documents_status;
            @endphp
            @if ($profile->user && $profile->user->banned_at === null && ! $profile->user->hasRole(\App\Enums\Role::Superadmin->value))
                <button type="button" wire:click="$set('impersonateOpen', true)" class="inline-flex h-9 items-center justify-center rounded-lg border border-hairline bg-paper px-3.5 text-sm font-medium text-ink hover:border-ink">{{ __('Login as :name', ['name' => $profile->user->name]) }}</button>
            @endif
            <button type="button" wire:click="openEdit" class="inline-flex h-9 items-center justify-center rounded-lg bg-ink px-3.5 text-sm font-medium text-paper hover:opacity-90">{{ __('Edit student') }}</button>
            <button type="button" wire:click="openDeleteModal" class="inline-flex h-9 items-center justify-center rounded-lg border px-3.5 text-sm font-medium text-white hover:opacity-90" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">{{ __('Delete student') }}</button>
            @if ($docs !== \App\Enums\DocumentsStatus::Approved)
                <button type="button" wire:click="openApproveModal" class="inline-flex h-9 items-center justify-center rounded-lg bg-ink px-3.5 text-sm font-medium text-paper hover:opacity-90">{{ __('Approve') }}</button>
            @endif
            @if ($docs !== \App\Enums\DocumentsStatus::Rejected)
                <button type="button" wire:click="openRejectModal" class="inline-flex h-9 items-center justify-center rounded-lg border px-3.5 text-sm font-medium text-white hover:opacity-90" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">{{ $docs === \App\Enums\DocumentsStatus::Approved ? __('Revoke') : __('Reject') }}</button>
            @endif
            @if ($profile->user?->banned_at)
                <button type="button" wire:click="unbanStudent" class="inline-flex h-9 items-center justify-center rounded-lg border border-hairline bg-paper px-3.5 text-sm font-medium text-ink hover:border-ink">{{ __('Unban') }}</button>
            @else
                <button type="button" wire:click="openBan" class="inline-flex h-9 items-center justify-center rounded-lg border px-3.5 text-sm font-medium text-white hover:opacity-90" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">{{ __('Ban') }}</button>
            @endif
        </x-slot:actions>
    </x-student.record>

    <x-portal.modal wire:model="editOpen" :title="__('Edit student')" maxWidth="max-w-2xl">
        <form wire:submit="saveStudent" class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-form.label for="edit-name">{{ __('Name') }}</x-form.label>
                <x-form.input id="edit-name" wire:model="editName" class="mt-1" />
                @error('editName') <p class="mt-1 text-xs text-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <x-form.label for="edit-email">{{ __('Email') }}</x-form.label>
                <x-form.input id="edit-email" wire:model="editEmail" class="mt-1" />
                @error('editEmail') <p class="mt-1 text-xs text-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <x-form.label for="edit-student-id">{{ __('Student ID') }}</x-form.label>
                <x-form.input id="edit-student-id" wire:model="editStudentId" class="mt-1" />
                @error('editStudentId') <p class="mt-1 text-xs text-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <x-form.label for="edit-status">{{ __('Status') }}</x-form.label>
                <select id="edit-status" wire:model="editStatus" class="mt-1 w-full rounded-lg border border-hairline bg-paper px-3 py-2 text-sm text-ink">
                    <option value="cypriot">{{ __('Cypriot') }}</option>
                    <option value="eu">{{ __('EU / EEA') }}</option>
                    <option value="third_country">{{ __('Third country') }}</option>
                </select>
            </div>
            <div>
                <x-form.label for="edit-phone">{{ __('Phone') }}</x-form.label>
                <x-form.input id="edit-phone" wire:model="editPhone" class="mt-1" />
            </div>
            <div>
                <x-form.label for="edit-secondary-phone">{{ __('Secondary phone') }}</x-form.label>
                <x-form.input id="edit-secondary-phone" wire:model="editSecondaryPhone" class="mt-1" />
            </div>
            <div>
                <x-form.label for="edit-preferred">{{ __('Preferred contact') }}</x-form.label>
                <select id="edit-preferred" wire:model="editPreferred" class="mt-1 w-full rounded-lg border border-hairline bg-paper px-3 py-2 text-sm text-ink">
                    <option value="email">{{ __('Email') }}</option>
                    <option value="phone">{{ __('Phone') }}</option>
                    <option value="whatsapp">{{ __('WhatsApp') }}</option>
                </select>
            </div>
            <div>
                <x-form.label for="edit-emergency-name">{{ __('Emergency contact') }}</x-form.label>
                <x-form.input id="edit-emergency-name" wire:model="editEmergencyName" class="mt-1" />
            </div>
            <div class="sm:col-span-2">
                <x-form.label for="edit-address">{{ __('Address') }}</x-form.label>
                <x-form.input id="edit-address" wire:model="editAddress" class="mt-1" />
            </div>
            <div>
                <x-form.label for="edit-emergency-phone">{{ __('Emergency phone') }}</x-form.label>
                <x-form.input id="edit-emergency-phone" wire:model="editEmergencyPhone" class="mt-1" />
            </div>
            <div>
                <x-form.label for="edit-institution">{{ __('Institute') }}</x-form.label>
                <select id="edit-institution" wire:model.live="editInstitutionId" class="mt-1 w-full rounded-lg border border-hairline bg-paper px-3 py-2 text-sm text-ink">
                    <option value="">{{ __('Choose') }}</option>
                    @foreach ($institutions as $institution)
                        <option value="{{ $institution->id }}">{{ $institution->name }}</option>
                    @endforeach
                </select>
                @error('editInstitutionId') <p class="mt-1 text-xs text-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <x-form.label for="edit-program">{{ __('Programme') }}</x-form.label>
                <select id="edit-program" wire:model="editProgramId" class="mt-1 w-full rounded-lg border border-hairline bg-paper px-3 py-2 text-sm text-ink">
                    <option value="">{{ __('Not set') }}</option>
                    @foreach ($programs as $program)
                        <option value="{{ $program->id }}">{{ $program->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-form.label for="edit-session">{{ __('Academic session') }}</x-form.label>
                <select id="edit-session" wire:model="editSessionId" class="mt-1 w-full rounded-lg border border-hairline bg-paper px-3 py-2 text-sm text-ink">
                    <option value="">{{ __('Not set') }}</option>
                    @foreach ($sessions as $session)
                        <option value="{{ $session->id }}">{{ $session->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-form.label for="edit-intake">{{ __('Intake') }}</x-form.label>
                <select id="edit-intake" wire:model="editIntake" class="mt-1 w-full rounded-lg border border-hairline bg-paper px-3 py-2 text-sm text-ink">
                    <option value="">{{ __('Not set') }}</option>
                    <option value="winter">{{ __('Winter') }}</option>
                    <option value="spring">{{ __('Spring') }}</option>
                </select>
            </div>
            <div>
                <x-form.label for="edit-year">{{ __('Start year') }}</x-form.label>
                <x-form.input id="edit-year" type="number" wire:model="editStartYear" class="mt-1" />
                @error('editStartYear') <p class="mt-1 text-xs text-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <x-form.label for="edit-hours">{{ __('Weekly hours') }}</x-form.label>
                <x-form.input id="edit-hours" type="number" min="{{ \App\Support\Student\StudentWeeklyHours::MIN }}" max="{{ \App\Support\Student\StudentWeeklyHours::MAX }}" wire:model="editHours" class="mt-1" />
                @error('editHours') <p class="mt-1 text-xs text-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <x-form.label for="edit-passport">{{ __('Passport or national ID') }}</x-form.label>
                <x-form.input id="edit-passport" wire:model="editPassport" class="mt-1" />
                @error('editPassport') <p class="mt-1 text-xs text-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <x-form.label for="edit-residence">{{ __('Residence document number') }}</x-form.label>
                <x-form.input id="edit-residence" wire:model="editResidence" class="mt-1" />
                @error('editResidence') <p class="mt-1 text-xs text-ink">{{ $message }}</p> @enderror
            </div>
            <div>
                <x-form.label for="edit-documents">{{ __('Documents') }}</x-form.label>
                <select id="edit-documents" wire:model="editDocuments" class="mt-1 w-full rounded-lg border border-hairline bg-paper px-3 py-2 text-sm text-ink">
                    <option value="pending">{{ __('Pending') }}</option>
                    <option value="approved">{{ __('Approved') }}</option>
                    <option value="rejected">{{ __('Rejected') }}</option>
                </select>
            </div>
            <label class="flex items-center gap-2 text-sm text-ink sm:col-span-2">
                <input type="checkbox" wire:model="editFirstSemester" class="rounded border-hairline">
                {{ __('First semester') }}
            </label>
            <div class="sm:col-span-2">
                <button type="submit" class="inline-flex items-center rounded-lg border border-ink bg-ink px-3 py-2 font-mono text-[11px] text-paper">{{ __('Save') }}</button>
            </div>
        </form>
    </x-portal.modal>

    @if ($profile->user)
        <x-admin.impersonate-modal :user="$profile->user" />
    @endif

    <x-portal.modal wire:model="banOpen" :title="__('Ban student')" maxWidth="max-w-lg">
        <form wire:submit="banStudent" class="space-y-4">
            <p class="text-sm text-muted">{{ __('They are signed out and cannot sign in until you restore the account.') }}</p>
            <div>
                <x-form.label for="student-ban-reason">{{ __('Reason') }}</x-form.label>
                <x-form.textarea id="student-ban-reason" wire:model="banReason" rows="4" class="mt-1" />
                @error('banReason') <p class="mt-1 text-xs text-ink">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="inline-flex items-center rounded-lg border px-3 py-2 font-mono text-[11px] text-white hover:opacity-90" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">{{ __('Ban student') }}</button>
        </form>
    </x-portal.modal>

    <x-portal.modal wire:model="deleteModalOpen" :title="__('Delete student')" maxWidth="max-w-md">
        <p class="text-sm leading-relaxed text-muted">
            {{ __('This permanently removes :name and their applications, documents, and profile. This cannot be undone.', ['name' => $profile->user?->name ?? __('this student')]) }}
        </p>
        <x-slot:footer>
            <div class="flex flex-wrap justify-end gap-2">
                <button type="button" wire:click="closeDeleteModal" class="rounded-lg border border-hairline bg-paper px-3.5 py-2 font-mono text-[11px] hover:border-ink">{{ __('Cancel') }}</button>
                <button type="button" wire:click="deleteStudent" class="rounded-lg px-3.5 py-2 font-mono text-[11px] text-white hover:opacity-90" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">{{ __('Delete student') }}</button>
            </div>
        </x-slot:footer>
    </x-portal.modal>

    <x-portal.modal wire:model="approveModalOpen" :title="__('Approve documents')" maxWidth="max-w-md">
        <p class="text-sm leading-relaxed text-muted">{{ __('This lets the student apply to verified jobs. You can revoke approval later if needed.') }}</p>
        <x-slot:footer>
            <div class="flex flex-wrap justify-end gap-2">
                <button type="button" wire:click="closeApproveModal" class="rounded-lg border border-hairline bg-paper px-3.5 py-2 font-mono text-[11px] hover:border-ink">{{ __('Cancel') }}</button>
                <button type="button" wire:click="approve" class="rounded-lg bg-ink px-3.5 py-2 font-mono text-[11px] text-paper">{{ __('Confirm approve') }}</button>
            </div>
        </x-slot:footer>
    </x-portal.modal>

    <x-portal.modal wire:model="rejectModalOpen" :title="($profile->documents_status === \App\Enums\DocumentsStatus::Approved) ? __('Revoke approval') : __('Reject documents')" maxWidth="max-w-md">
        <div class="space-y-3">
            <p class="text-sm leading-relaxed text-muted">
                @if ($profile->documents_status === \App\Enums\DocumentsStatus::Approved)
                    {{ __('The student will lose apply access until documents are approved again. Please explain why.') }}
                @else
                    {{ __('Tell the student what to fix. They will see this reason on their portal.') }}
                @endif
            </p>
            <div>
                <x-form.label for="admin-reject-reason">{{ __('Reason') }}</x-form.label>
                <x-form.textarea id="admin-reject-reason" wire:model="rejectionReason" rows="3" class="mt-1" />
                @error('reason') <p class="mt-1 text-xs text-ink">{{ $message }}</p> @enderror
            </div>
        </div>
        <x-slot:footer>
            <div class="flex flex-wrap justify-end gap-2">
                <button type="button" wire:click="closeRejectModal" class="rounded-lg border border-hairline bg-paper px-3.5 py-2 font-mono text-[11px] hover:border-ink">{{ __('Cancel') }}</button>
                <button type="button" wire:click="reject" class="rounded-lg px-3.5 py-2 font-mono text-[11px] text-white hover:opacity-90" style="background-color:#b91c1c;border-color:#b91c1c;color:#ffffff;">{{ __('Confirm') }}</button>
            </div>
        </x-slot:footer>
    </x-portal.modal>
</div>
