<div class="w-full">
    <x-settings.layout
        active="student-profile"
        wide
        :heading="__('Student profile')"
        :subheading="__('Update the contact details employers and the career office use. Programme and student ID stay with the career office.')"
    >
        @if ($profile)
            <dl class="mb-6 grid grid-cols-2 gap-x-4 gap-y-3 border-b border-hairline pb-6 text-sm">
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Institution') }}</dt>
                    <dd class="mt-1 text-ink">{{ $profile->institution?->name ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Student ID') }}</dt>
                    <dd class="mt-1 text-ink">{{ $profile->student_id ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Programme') }}</dt>
                    <dd class="mt-1 text-ink">{{ $profile->program?->name ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-muted">{{ __('Session') }}</dt>
                    <dd class="mt-1 text-ink">
                        {{ $profile->academicSession?->name ?? '—' }}
                        @if ($profile->start_year)
                            {{ $profile->start_year }}
                        @endif
                    </dd>
                </div>
            </dl>
        @endif

        @if ($profile)
            <section class="mb-6 overflow-hidden rounded-2xl border border-hairline">
                <div class="border-b border-hairline px-5 py-4">
                    <h2 class="text-sm font-semibold text-ink">{{ __('CV, certificates & transcripts') }}</h2>
                    <p class="mt-1 text-xs text-muted">{{ __('Upload a PDF, JPG, or PNG up to 5 MB. The career office can see these files.') }}</p>
                </div>
                <x-student.file-slot
                    :label="__('CV')"
                    :hint="__('No CV uploaded yet.')"
                    :path="$profile->cv_path"
                    model="cv_upload"
                    :download-url="$profile->cv_path ? route('student.documents.download', ['studentProfile' => $profile, 'kind' => 'cv']) : null"
                />
                <x-student.file-slot
                    :label="__('Certificates')"
                    :hint="__('Degree or award certificates.')"
                    :path="$profile->certificate_path"
                    model="certificate_upload"
                    :download-url="$profile->certificate_path ? route('student.documents.download', ['studentProfile' => $profile, 'kind' => 'certificate']) : null"
                />
                <x-student.file-slot
                    :label="__('Transcripts')"
                    :hint="__('Official academic transcript.')"
                    :path="$profile->transcript_path"
                    model="transcript_upload"
                    :download-url="$profile->transcript_path ? route('student.documents.download', ['studentProfile' => $profile, 'kind' => 'transcript']) : null"
                />
            </section>
        @endif

        <section class="mb-6 space-y-4">
            <div>
                <h2 class="text-sm font-semibold text-ink">{{ __('Skills') }}</h2>
                <p class="mt-1 text-xs text-muted">{{ __('Choose skills from the shared list so they can be compared with job skills. Other experience is not used for matching.') }}</p>
            </div>

            <x-form.field>
                <x-form.select2-multiple
                    model="selectedSkillIds"
                    :value="$selectedSkillIds"
                    :placeholder="__('Search and choose skills')"
                    :options="$catalogueSkills->map(fn ($skill) => ['value' => $skill->id, 'label' => $skill->name])->values()->all()"
                />
                <x-form.error name="selectedSkillIds" />
                <x-form.error name="selectedSkillIds.0" />
            </x-form.field>

            <x-form.field>
                <x-form.label>{{ __('Other experience') }}</x-form.label>
                <x-form.select2-multiple
                    model="otherExperiences"
                    :value="$otherExperiences"
                    :placeholder="__('Type and press Enter')"
                    :options="collect($otherExperiences)->map(fn ($name) => ['value' => $name, 'label' => $name])->values()->all()"
                    :tags="true"
                />
                <x-form.error name="otherExperiences" />
                <x-form.error name="otherExperiences.0" />
            </x-form.field>

            <div class="flex flex-wrap items-center gap-3">
                <x-form.button type="button" wire:click="saveSkills" variant="primary">{{ __('Save skills') }}</x-form.button>
            </div>
        </section>

        <section class="mb-6 space-y-4">
            <div>
                <h2 class="text-sm font-semibold text-ink">{{ __('Work preferences') }}</h2>
                <p class="mt-1 text-xs text-muted">{{ __('Optional. Preferences never hide a job. They only change the order of the jobs list.') }}</p>
            </div>

            <x-form.field>
                <x-form.label>{{ __('Preferred job categories') }}</x-form.label>
                <x-form.select2-multiple
                    model="preferredSectorIds"
                    :value="$preferredSectorIds"
                    :placeholder="__('Search and choose categories')"
                    :options="$catalogueSectors->map(fn ($sector) => ['value' => $sector->id, 'label' => $sector->name])->values()->all()"
                />
                <x-form.error name="preferredSectorIds" />
                <x-form.error name="preferredSectorIds.0" />
            </x-form.field>

            <x-form.field>
                <x-form.label>{{ __('Preferred job types') }}</x-form.label>
                <x-form.select2-multiple
                    model="preferredEmploymentTypes"
                    :value="$preferredEmploymentTypes"
                    :placeholder="__('Search and choose job types')"
                    :options="$employmentTypeOptions"
                />
                <x-form.error name="preferredEmploymentTypes" />
                <x-form.error name="preferredEmploymentTypes.0" />
            </x-form.field>

            <div class="flex flex-wrap items-center gap-3">
                <x-form.button type="button" wire:click="savePreferences" variant="primary">{{ __('Save preferences') }}</x-form.button>
            </div>
        </section>

        <form wire:submit="save" class="space-y-5">
            <x-form.field>
                <x-form.label required>{{ __('House address') }}</x-form.label>
                <x-form.input wire:model="house_address" type="text" autocomplete="street-address" />
                <x-form.error name="house_address" />
            </x-form.field>

            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.field>
                    <x-form.label required>{{ __('Phone') }}</x-form.label>
                    <x-form.input wire:model="phone" type="text" autocomplete="tel" />
                    <x-form.error name="phone" />
                </x-form.field>
                <x-form.field>
                    <x-form.label required>{{ __('Secondary / WhatsApp') }}</x-form.label>
                    <x-form.input wire:model="secondary_phone" type="text" />
                    <x-form.error name="secondary_phone" />
                </x-form.field>
                <x-form.field>
                    <x-form.label required>{{ __('Emergency contact name') }}</x-form.label>
                    <x-form.input wire:model="emergency_contact_name" type="text" />
                    <x-form.error name="emergency_contact_name" />
                </x-form.field>
                <x-form.field>
                    <x-form.label required>{{ __('Emergency contact phone') }}</x-form.label>
                    <x-form.input wire:model="emergency_contact_phone" type="text" />
                    <x-form.error name="emergency_contact_phone" />
                </x-form.field>
            </div>

            <x-form.field>
                <x-form.label required>{{ __('Weekly working-hour limit') }}</x-form.label>
                <x-form.input type="number" min="{{ \App\Support\Student\StudentWeeklyHours::MIN }}" max="{{ \App\Support\Student\StudentWeeklyHours::MAX }}" wire:model="max_weekly_hours" />
                <p class="text-xs text-muted">{{ __('Choose between :min and :max hours a week. A job is excluded when your accepted jobs, declared outside work, and this job would go over this limit.', ['min' => \App\Support\Student\StudentWeeklyHours::MIN, 'max' => \App\Support\Student\StudentWeeklyHours::MAX]) }}</p>
                <x-form.error name="max_weekly_hours" />
            </x-form.field>

            <x-form.field>
                <x-form.label required>{{ __('Preferred contact method') }}</x-form.label>
                <x-form.nice-select model="preferred_contact_method" :value="$preferred_contact_method">
                    <option value="">{{ __('Select method') }}</option>
                    <option value="email">{{ __('Email') }}</option>
                    <option value="phone">{{ __('Phone') }}</option>
                    <option value="whatsapp">{{ __('WhatsApp') }}</option>
                </x-form.nice-select>
                <x-form.error name="preferred_contact_method" />
            </x-form.field>

            <div class="flex items-center gap-3 border-t border-hairline pt-5">
                <x-form.button type="submit" variant="primary">{{ __('Save profile') }}</x-form.button>
            </div>
        </form>
    </x-settings.layout>
</div>
