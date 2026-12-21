<x-layouts::guest max-width="40rem">
    <div
        class="w-full mx-auto space-y-5"
        x-data="{
            role: @js(old('role', 'student')),
            showPassword: false,
            showConfirm: false,
            student: {
                name: @js(old('name', '')),
                institutionId: @js(old('institution_id', '')),
                id: @js(old('student_id', '')),
                emailLocal: @js(old('email_local', '')),
            },
            institutions: @js($institutions ?? []),
            activeInstitutions: @js($activeInstitutions ?? []),
            employer: {
                company: @js(old('company_name', '')),
                regId: @js(old('registration_id', '')),
                email: @js(old('email', '')),
                phone: @js(old('phone', '')),
                preferredInstitutionIds: @js(array_values(array_map('strval', old('institution_ids', [])))),
            },
            institute: {
                officialName: @js(old('role') === 'institute' ? old('institution_name', '') : ''),
                adminName: @js(old('role') === 'institute' ? old('name', '') : ''),
                domain: @js(old('role') === 'institute' ? old('domain', '') : ''),
                emailLocal: @js(old('role') === 'institute' ? old('email_local', '') : ''),
            },
            password: '',
            passwordConfirmation: '',
            consent: true,
            submitLabel() {
                return {
                    student: '{{ __('Verify & Create Student Account') }}',
                    employer: '{{ __('Create Employer Account') }}',
                    institute: '{{ __('Register Accredited Career Office') }}',
                }[this.role];
            },
            resolvedName() {
                if (this.role === 'student') return this.student.name;
                if (this.role === 'employer') return this.employer.company;
                return this.institute.adminName;
            },
            selectedDomain() {
                const match = this.institutions.find(i => String(i.id) === String(this.student.institutionId));
                return match ? match.domain : '';
            },
            instituteDomain() {
                return (this.institute.domain || '').trim().replace(/^@+/, '');
            },
            resolvedEmail() {
                if (this.role === 'student') {
                    const local = (this.student.emailLocal || '').trim();
                    const domain = this.selectedDomain();
                    if (!local || !domain) return '';
                    return local.split('@')[0].toLowerCase() + '@' + domain;
                }
                if (this.role === 'employer') return this.employer.email;
                const local = (this.institute.emailLocal || '').trim();
                const domain = this.instituteDomain();
                if (!local || !domain) return '';
                return local.split('@')[0].toLowerCase() + '@' + domain;
            },
            syncInstituteSelect() {
                const $ = window.jQuery;
                if (!$ || !$.fn.select2) return;
                const $el = $('#register-institution-id');
                if (!$el.length) return;
                if ($el.data('select2')) {
                    $el.val(this.student.institutionId ? String(this.student.institutionId) : null).trigger('change.select2');
                }
            },
            syncEmployerInstitutionsSelect() {
                const $ = window.jQuery;
                if (!$ || !$.fn.select2) return;
                const $el = $('#employer-institutions');
                if (!$el.length) return;
                if ($el.data('select2')) {
                    const ids = this.employer.preferredInstitutionIds.map(String);
                    $el.val(ids.length ? ids : null).trigger('change.select2');
                }
            },
            fillSample(role) {
                this.role = role;
                this.consent = true;
                this.password = 'VerifiedPass2026!';
                this.passwordConfirmation = 'VerifiedPass2026!';
                if (role === 'student') {
                    this.student.name = 'Alex Mercer';
                    this.student.institutionId = this.institutions[0]?.id ?? '';
                    this.student.id = 'STU-2026-1001';
                    this.student.emailLocal = 'alex.mercer';
                    this.$nextTick(() => this.syncInstituteSelect());
                } else if (role === 'employer') {
                    this.employer.company = 'Helvetia Financial Systems';
                    this.employer.regId = 'CHE-114.920.381';
                    this.employer.email = 'talent@helvetiasystems.ch';
                    this.employer.phone = '+41 44 000 00 00';
                    const firstId = this.activeInstitutions[0]?.id;
                    this.employer.preferredInstitutionIds = firstId ? [String(firstId)] : [];
                    this.$nextTick(() => this.syncEmployerInstitutionsSelect());
                } else {
                    this.institute.officialName = 'Polytechnic Institute of Zurich';
                    this.institute.adminName = 'Dr. Elena Vance';
                    this.institute.domain = 'polytechnic.edu';
                    this.institute.emailLocal = 'careers-office';
                }
            },
            tabClass(active) {
                return active
                    ? 'py-2.5 px-1.5 sm:px-2 text-[10px] sm:text-xs font-mono leading-tight rounded-lg bg-ink text-paper shadow-soft transition-all text-center'
                    : 'py-2.5 px-1.5 sm:px-2 text-[10px] sm:text-xs font-mono leading-tight rounded-lg text-muted hover:text-ink transition-all text-center';
            },
        }"
    >
        <div class="bg-paper border border-hairline rounded-2xl shadow-card overflow-hidden">
            <div class="px-6 sm:px-8 py-3.5 bg-subtle border-b border-hairline flex items-center justify-between">
                <div class="flex items-center gap-2 font-mono text-[11px] text-muted">
                    <span class="w-1.5 h-1.5 rounded-full bg-ink"></span>
                    <span>{{ __('VERIFIED ACCOUNT ONBOARDING') }}</span>
                </div>
                <span class="font-mono text-[10px] px-2 py-0.5 border border-hairline bg-paper rounded text-ink">
                    {{ __('STEP 01 / 02') }}
                </span>
            </div>

            <div class="p-6 sm:p-8 space-y-6">
                <div class="space-y-1.5">
                    <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Create your verified account') }}</h1>
                    <p class="text-xs sm:text-sm text-muted leading-relaxed">
                        {{ __('Select your role below. Every profile is verified through accredited institutes to guarantee authentic opportunities and legal work eligibility.') }}
                    </p>
                </div>

                <div class="grid grid-cols-3 p-1 rounded-xl border border-hairline bg-subtle shadow-soft gap-1" role="tablist">
                    <button type="button" role="tab" x-on:click="role = 'student'" :class="tabClass(role === 'student')">
                        {{ __('STUDENT / ALUMNI') }}
                    </button>
                    <button type="button" role="tab" x-on:click="role = 'employer'" :class="tabClass(role === 'employer')">
                        {{ __('EMPLOYER') }}
                    </button>
                    <button type="button" role="tab" x-on:click="role = 'institute'" :class="tabClass(role === 'institute')">
                        {{ __('INSTITUTE') }}
                    </button>
                </div>

                <x-auth-session-status
                    class="p-3.5 rounded-xl border border-hairline bg-subtle text-xs font-mono text-ink text-center"
                    :status="session('status')"
                />

                @if ($errors->any())
                    <div class="p-3.5 rounded-xl border border-hairline bg-subtle text-xs font-mono text-ink">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form
                    method="POST"
                    action="{{ route('register.store') }}"
                    class="space-y-4"
                >
                    @csrf

                    <input type="hidden" name="role" :value="role">
                    <template x-if="role !== 'student'">
                        <input type="hidden" name="name" :value="resolvedName()">
                    </template>
                    <template x-if="role !== 'employer'">
                        <input type="hidden" name="email" :value="resolvedEmail()">
                    </template>
                    <template x-if="role === 'employer'">
                        <div>
                            <input type="hidden" name="company_name" :value="employer.company">
                            <input type="hidden" name="registration_id" :value="employer.regId">
                            <input type="hidden" name="email" :value="employer.email">
                            <input type="hidden" name="phone" :value="employer.phone">
                            <template x-for="id in employer.preferredInstitutionIds" :key="id">
                                <input type="hidden" name="institution_ids[]" :value="id">
                            </template>
                        </div>
                    </template>

                    <template x-if="role === 'student'">
                        <div
                            class="space-y-4"
                            x-init="
                                $nextTick(() => {
                                    const $ = window.jQuery;
                                    if (!$ || !$.fn.select2) return;
                                    const el = document.getElementById('register-institution-id');
                                    if (!el) return;
                                    const $el = $(el);
                                    if ($el.data('select2')) {
                                        $el.select2('destroy');
                                    }
                                    $el.select2({
                                        width: '100%',
                                        placeholder: @js(__('Select your university')),
                                        allowClear: true,
                                        dropdownParent: $(document.body),
                                    });
                                    $el.off('change.registerInstitute').on('change.registerInstitute', (event) => {
                                        student.institutionId = event.target.value || '';
                                    });
                                    if (student.institutionId) {
                                        $el.val(String(student.institutionId)).trigger('change.select2');
                                    }
                                });
                                return () => {
                                    const $ = window.jQuery;
                                    if (!$ || !$.fn.select2) return;
                                    const $el = $('#register-institution-id');
                                    if ($el.length && $el.data('select2')) {
                                        $el.off('change.registerInstitute');
                                        $el.select2('destroy');
                                    }
                                };
                            "
                        >
                            <div class="space-y-1.5">
                                <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">
                                    {{ __('Full Legal Name') }}
                                </label>
                                <input
                                    type="text"
                                    name="name"
                                    x-model="student.name"
                                    placeholder="Nikhil Kurmi"
                                    autocomplete="name"
                                    class="w-full px-3.5 py-2.5 text-sm bg-paper border border-hairline rounded-lg shadow-soft placeholder:text-neutral-400 focus:border-ink focus:outline-none transition-colors @error('name') border-red-500 @enderror"
                                />
                                @error('name')
                                    <p class="text-xs font-mono text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="space-y-1.5">
                                <label for="register-institution-id" class="block font-mono text-[11px] uppercase tracking-wider text-muted">
                                    {{ __('Affiliated Institute') }}
                                </label>
                                <select
                                    id="register-institution-id"
                                    name="institution_id"
                                    class="w-full px-3.5 py-2.5 text-sm bg-paper border border-hairline rounded-lg shadow-soft focus:border-ink focus:outline-none transition-colors @error('institution_id') border-red-500 @enderror"
                                >
                                    <option value="">{{ __('Select your university') }}</option>
                                    @foreach ($institutions ?? [] as $institution)
                                        <option value="{{ $institution['id'] }}" @selected(old('institution_id') == $institution['id'])>
                                            {{ $institution['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('institution_id')
                                    <p class="text-xs font-mono text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="space-y-1.5">
                                <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">
                                    {{ __('Student / Alumni ID') }}
                                </label>
                                <input
                                    type="text"
                                    name="student_id"
                                    x-model="student.id"
                                    placeholder="STU-2026-1001"
                                    class="w-full px-3.5 py-2.5 text-sm bg-paper border border-hairline rounded-lg shadow-soft placeholder:text-neutral-400 focus:border-ink focus:outline-none transition-colors @error('student_id') border-red-500 @enderror"
                                />
                                @error('student_id')
                                    <p class="text-xs font-mono text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="space-y-1.5">
                                <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">
                                    {{ __('University student email') }}
                                </label>
                                <p class="text-xs text-muted leading-relaxed">
                                    {{ __('Use the email address your university gave you. Personal email addresses are not accepted.') }}
                                </p>
                                <div class="flex rounded-lg border border-hairline shadow-soft overflow-hidden focus-within:border-ink @error('email_local') border-red-500 @enderror @error('email') border-red-500 @enderror">
                                    <input
                                        type="text"
                                        name="email_local"
                                        x-model="student.emailLocal"
                                        autocomplete="username"
                                        placeholder="nikhil.kurmi"
                                        class="min-w-0 flex-1 px-3.5 py-2.5 text-sm bg-paper border-0 focus:outline-none"
                                    />
                                    <span
                                        class="shrink-0 px-3 py-2.5 text-sm font-mono bg-subtle border-l border-hairline text-muted whitespace-nowrap"
                                        x-text="selectedDomain() ? '@' + selectedDomain() : '@…'"
                                    ></span>
                                </div>
                                @error('email_local')
                                    <p class="text-xs font-mono text-red-600">{{ $message }}</p>
                                @enderror
                                @error('email')
                                    <p class="text-xs font-mono text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </template>

                    <template x-if="role === 'employer'">
                        <div
                            class="space-y-4"
                            x-init="
                                $nextTick(() => {
                                    const $ = window.jQuery;
                                    if (!$ || !$.fn.select2) return;
                                    const el = document.getElementById('employer-institutions');
                                    if (!el) return;
                                    const $el = $(el);
                                    if ($el.data('select2')) {
                                        $el.select2('destroy');
                                    }
                                    $el.select2({
                                        width: '100%',
                                        placeholder: @js(__('Select preferred institutes')),
                                        allowClear: true,
                                        multiple: true,
                                        dropdownParent: $(document.body),
                                    });
                                    $el.off('change.employerInstitutions').on('change.employerInstitutions', () => {
                                        const val = $el.val();
                                        employer.preferredInstitutionIds = val ? val.map(String) : [];
                                    });
                                    if (employer.preferredInstitutionIds.length) {
                                        $el.val(employer.preferredInstitutionIds.map(String)).trigger('change.select2');
                                    }
                                });
                                return () => {
                                    const $ = window.jQuery;
                                    if (!$ || !$.fn.select2) return;
                                    const $el = $('#employer-institutions');
                                    if ($el.length && $el.data('select2')) {
                                        $el.off('change.employerInstitutions');
                                        $el.select2('destroy');
                                    }
                                };
                            "
                        >
                            <div class="space-y-1.5">
                                <p class="text-xs text-muted leading-relaxed">
                                    {{ __('Use a work email for your company. After you verify your email, you can post jobs. Your preferred institutes are notified and must Accept collaboration for campus visibility.') }}
                                </p>
                            </div>
                            <div class="space-y-4">
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div class="space-y-1.5 sm:col-span-2 min-w-0">
                                        <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">
                                            {{ __('Registered Company Name') }}
                                        </label>
                                        <input type="text" x-model="employer.company" placeholder="Helvetia Financial Systems" class="w-full px-3.5 py-2.5 text-sm bg-paper border border-hairline rounded-lg shadow-soft placeholder:text-neutral-400 focus:border-ink focus:outline-none transition-colors @error('company_name') border-red-500 @enderror" />
                                        @error('company_name')
                                            <p class="text-xs font-mono text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="space-y-1.5 min-w-0">
                                        <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">
                                            {{ __('Business Reg / Tax ID') }}
                                        </label>
                                        <input type="text" x-model="employer.regId" placeholder="CHE-114.920.381" class="w-full px-3.5 py-2.5 text-sm bg-paper border border-hairline rounded-lg shadow-soft placeholder:text-neutral-400 focus:border-ink focus:outline-none transition-colors @error('registration_id') border-red-500 @enderror" />
                                        @error('registration_id')
                                            <p class="text-xs font-mono text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="space-y-1.5 min-w-0">
                                        <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">
                                            {{ __('Corporate Work Email') }}
                                        </label>
                                        <input type="email" x-model="employer.email" placeholder="talent@helvetiasystems.ch" class="w-full px-3.5 py-2.5 text-sm bg-paper border border-hairline rounded-lg shadow-soft placeholder:text-neutral-400 focus:border-ink focus:outline-none transition-colors @error('email') border-red-500 @enderror" />
                                        @error('email')
                                            <p class="text-xs font-mono text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="space-y-1.5 min-w-0">
                                        <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">
                                            {{ __('Phone') }}
                                        </label>
                                        <input type="text" x-model="employer.phone" placeholder="+41 44 000 00 00" class="w-full px-3.5 py-2.5 text-sm bg-paper border border-hairline rounded-lg shadow-soft placeholder:text-neutral-400 focus:border-ink focus:outline-none transition-colors @error('phone') border-red-500 @enderror" />
                                        @error('phone')
                                            <p class="text-xs font-mono text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <div class="space-y-1.5 min-w-0">
                                    <div class="flex items-center justify-between gap-2">
                                        <label for="employer-institutions" class="block font-mono text-[11px] uppercase tracking-wider text-muted">
                                            {{ __('Preferred institutes') }}
                                        </label>
                                        <button
                                            type="button"
                                            class="shrink-0 text-[10px] font-mono text-ink underline underline-offset-2 hover:opacity-75 transition-opacity"
                                            x-on:click="
                                                employer.preferredInstitutionIds = activeInstitutions.map(i => String(i.id));
                                                const $ = window.jQuery;
                                                const $el = $('#employer-institutions');
                                                if ($el.length) {
                                                    $el.val(employer.preferredInstitutionIds).trigger('change');
                                                }
                                            "
                                        >
                                            {{ __('Select all') }}
                                        </button>
                                    </div>
                                    <select
                                        id="employer-institutions"
                                        multiple
                                        class="w-full text-sm bg-paper border border-hairline rounded-lg shadow-soft focus:border-ink focus:outline-none transition-colors @error('institution_ids') border-red-500 @enderror"
                                    >
                                        @foreach ($activeInstitutions ?? [] as $institution)
                                            <option value="{{ $institution['id'] }}">{{ $institution['name'] }}</option>
                                        @endforeach
                                    </select>
                                    @error('institution_ids')
                                        <p class="text-xs font-mono text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </template>

                    <template x-if="role === 'institute'">
                        <div class="space-y-4">
                            <div class="space-y-1.5">
                                <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">
                                    {{ __('Accredited University / College Name') }}
                                </label>
                                <input
                                    type="text"
                                    name="institution_name"
                                    x-model="institute.officialName"
                                    placeholder="Polytechnic Institute of Zurich"
                                    class="w-full px-3.5 py-2.5 text-sm bg-paper border border-hairline rounded-lg shadow-soft placeholder:text-neutral-400 focus:border-ink focus:outline-none transition-colors @error('institution_name') border-red-500 @enderror"
                                />
                                @error('institution_name')
                                    <p class="text-xs font-mono text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="space-y-1.5">
                                <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">
                                    {{ __('Career Office Representative') }}
                                </label>
                                <input
                                    type="text"
                                    x-model="institute.adminName"
                                    placeholder="Dr. Elena Vance"
                                    autocomplete="name"
                                    class="w-full px-3.5 py-2.5 text-sm bg-paper border border-hairline rounded-lg shadow-soft placeholder:text-neutral-400 focus:border-ink focus:outline-none transition-colors @error('name') border-red-500 @enderror"
                                />
                                @error('name')
                                    <p class="text-xs font-mono text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="space-y-1.5">
                                <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">
                                    {{ __('Official Student Email Domain') }}
                                </label>
                                <p class="text-xs text-muted leading-relaxed">
                                    {{ __('Host only, without @ — e.g. nup.ac.cy') }}
                                </p>
                                <input
                                    type="text"
                                    name="domain"
                                    x-model="institute.domain"
                                    x-on:input="institute.domain = institute.domain.replace(/^@+/, '')"
                                    placeholder="polytechnic.edu"
                                    autocomplete="off"
                                    class="w-full px-3.5 py-2.5 text-sm bg-paper border border-hairline rounded-lg shadow-soft placeholder:text-neutral-400 focus:border-ink focus:outline-none transition-colors @error('domain') border-red-500 @enderror"
                                />
                                @error('domain')
                                    <p class="text-xs font-mono text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="space-y-1.5">
                                <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">
                                    {{ __('Official Career Office / Registrar Email') }}
                                </label>
                                <div class="flex rounded-lg border border-hairline shadow-soft overflow-hidden focus-within:border-ink @error('email_local') border-red-500 @enderror @error('email') border-red-500 @enderror">
                                    <input
                                        type="text"
                                        name="email_local"
                                        x-model="institute.emailLocal"
                                        autocomplete="username"
                                        placeholder="careers-office"
                                        class="min-w-0 flex-1 px-3.5 py-2.5 text-sm bg-paper border-0 focus:outline-none"
                                    />
                                    <span
                                        class="shrink-0 px-3 py-2.5 text-sm font-mono bg-subtle border-l border-hairline text-muted whitespace-nowrap"
                                        x-text="instituteDomain() ? '@' + instituteDomain() : '@…'"
                                    ></span>
                                </div>
                                @error('email_local')
                                    <p class="text-xs font-mono text-red-600">{{ $message }}</p>
                                @enderror
                                @error('email')
                                    <p class="text-xs font-mono text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </template>

                    <div class="space-y-1.5 pt-1">
                        <div class="flex items-center justify-between">
                            <label for="password" class="block font-mono text-[11px] uppercase tracking-wider text-muted">
                                {{ __('Create Password') }}
                            </label>
                            <span class="font-mono text-[10px] text-muted">{{ __('MIN. 8 CHARACTERS') }}</span>
                        </div>
                        <div class="relative">
                            <input
                                id="password"
                                name="password"
                                :type="showPassword ? 'text' : 'password'"
                                required
                                autocomplete="new-password"
                                x-model="password"
                                placeholder="••••••••••••"
                                class="w-full pl-3.5 pr-11 py-2.5 text-sm bg-paper border border-hairline rounded-lg shadow-soft placeholder:text-neutral-400 focus:border-ink focus:outline-none transition-colors @error('password') border-red-500 @enderror"
                            />
                            <button type="button" x-on:click="showPassword = !showPassword" aria-label="{{ __('Toggle password visibility') }}" class="absolute inset-y-0 right-0 px-3 flex items-center text-muted hover:text-ink transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-xs font-mono text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="password_confirmation" class="block font-mono text-[11px] uppercase tracking-wider text-muted">
                            {{ __('Confirm Password') }}
                        </label>
                        <div class="relative">
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                :type="showConfirm ? 'text' : 'password'"
                                required
                                autocomplete="new-password"
                                x-model="passwordConfirmation"
                                placeholder="••••••••••••"
                                class="w-full pl-3.5 pr-11 py-2.5 text-sm bg-paper border border-hairline rounded-lg shadow-soft placeholder:text-neutral-400 focus:border-ink focus:outline-none transition-colors"
                            />
                            <button type="button" x-on:click="showConfirm = !showConfirm" aria-label="{{ __('Toggle password visibility') }}" class="absolute inset-y-0 right-0 px-3 flex items-center text-muted hover:text-ink transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <label class="flex items-start gap-2.5 pt-1 cursor-pointer select-none">
                        <input type="checkbox" x-model="consent" required class="mt-0.5 shrink-0" />
                        <span class="text-xs text-muted leading-relaxed">
                            {{ __('I confirm that the provided academic or corporate credentials are accurate and consent to institutional work-eligibility verification.') }}
                        </span>
                    </label>

                    <button
                        type="submit"
                        data-test="register-user-button"
                        x-bind:disabled="!['student', 'institute', 'employer'].includes(role)"
                        x-bind:class="!['student', 'institute', 'employer'].includes(role) ? 'opacity-50 cursor-not-allowed' : ''"
                        class="w-full py-3 px-4 bg-ink text-paper text-sm font-medium rounded-lg shadow-soft hover:bg-neutral-800 transition-all flex items-center justify-center gap-2"
                    >
                        <span x-text="submitLabel()"></span>
                        <span>→</span>
                    </button>
                </form>

                <div class="pt-4 border-t border-hairline flex items-center justify-between text-xs">
                    <span class="text-muted">{{ __('Already have a verified account?') }}</span>
                    <a href="{{ route('login') }}" wire:navigate class="font-mono font-medium text-ink underline underline-offset-4 hover:opacity-75 transition-opacity">
                        {{ __('Sign in here →') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-paper border border-hairline rounded-xl p-3.5 shadow-soft space-y-2.5">
            <div class="flex items-center justify-between text-[11px] font-mono text-muted">
                <span>{{ __('QUICK-FILL SAMPLE DATA:') }}</span>
                <span>{{ __('1-CLICK TEST') }}</span>
            </div>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" x-on:click="fillSample('student')" class="py-1.5 px-2 text-[11px] font-mono bg-subtle border border-hairline rounded-lg hover:border-ink hover:bg-paper transition-all text-center truncate">
                    {{ __('Student Sample') }}
                </button>
                <button type="button" x-on:click="fillSample('employer')" class="py-1.5 px-2 text-[11px] font-mono bg-subtle border border-hairline rounded-lg hover:border-ink hover:bg-paper transition-all text-center truncate">
                    {{ __('Employer Sample') }}
                </button>
                <button type="button" x-on:click="fillSample('institute')" class="py-1.5 px-2 text-[11px] font-mono bg-subtle border border-hairline rounded-lg hover:border-ink hover:bg-paper transition-all text-center truncate">
                    {{ __('Institute Sample') }}
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
        <style>
            .select2-container--default .select2-selection--single {
                height: 2.625rem;
                padding: 0.35rem 0.5rem;
                border: 1px solid var(--color-hairline, #e5e5e5);
                border-radius: 0.5rem;
                background-color: var(--color-paper, #fff);
                box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
            }
            .select2-container--default .select2-selection--single .select2-selection__rendered {
                line-height: 1.9rem;
                padding-left: 0.5rem;
                color: inherit;
                font-size: 0.875rem;
            }
            .select2-container--default .select2-selection--single .select2-selection__arrow {
                height: 2.5rem;
            }
            .select2-container--default.select2-container--focus .select2-selection--single,
            .select2-container--default.select2-container--open .select2-selection--single {
                border-color: var(--color-ink, #171717);
            }
            .select2-dropdown {
                border-color: var(--color-hairline, #e5e5e5);
                border-radius: 0.5rem;
                overflow: hidden;
            }
            .select2-container--default .select2-search--dropdown .select2-search__field {
                border: 1px solid var(--color-hairline, #e5e5e5);
                border-radius: 0.375rem;
                padding: 0.4rem 0.6rem;
                font-size: 0.875rem;
            }
            .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
                background-color: var(--color-ink, #171717);
            }
            .select2-container--default .select2-selection--multiple {
                min-height: 2.625rem;
                padding: 0.25rem 0.35rem;
                border: 1px solid var(--color-hairline, #e5e5e5);
                border-radius: 0.5rem;
                background-color: var(--color-paper, #fff);
                box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
            }
            .select2-container--default .select2-selection--multiple .select2-selection__choice {
                position: relative;
                display: inline-flex;
                align-items: center;
                padding: 0.2rem 1.45rem 0.2rem 0.55rem;
                overflow: visible;
                background-color: var(--color-subtle, #f5f5f5);
                border: 1px solid var(--color-hairline, #e5e5e5);
                border-radius: 0.375rem;
                font-size: 0.75rem;
            }
            .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
                position: absolute;
                top: 50%;
                right: 0.2rem;
                left: auto;
                border: 0;
                background: transparent;
                transform: translateY(-50%);
            }
            .select2-container--default.select2-container--focus .select2-selection--multiple,
            .select2-container--default.select2-container--open .select2-selection--multiple {
                border-color: var(--color-ink, #171717);
            }
        </style>
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    @endpush
</x-layouts::guest>