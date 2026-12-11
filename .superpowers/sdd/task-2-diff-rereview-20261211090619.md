# Task 2 re-review
Base: 93730de4825273f82a51fd873a71600cc12cef4b
Head: 984888fd67ec57c945f4913afc63441a64844e8a
## Commits
984888f Remove student named inputs from DOM when role is not student.
dad3b22 Expose registrable institutes on register page and student email-local UI.
## Stat
 app/Models/Institution.php                         |   8 +-
 app/Providers/FortifyServiceProvider.php           |  17 ++-
 resources/views/livewire/auth/register.blade.php   | 165 +++++++++++----------
 .../Feature/Auth/StudentRegisterInstituteTest.php  |  31 ++++
 4 files changed, 140 insertions(+), 81 deletions(-)
## Diff
```diff
diff --git a/app/Models/Institution.php b/app/Models/Institution.php
index eafbc88..e510f0c 100644
--- a/app/Models/Institution.php
+++ b/app/Models/Institution.php
@@ -40,24 +40,24 @@ public function emailDomains(): HasMany
     /**
      * Active institutions with exactly one active email domain (signup dropdown).
      *
      * @param  Builder<Institution>  $query
      * @return Builder<Institution>
      */
     public function scopeRegistrableForSignup(Builder $query): Builder
     {
         return $query
             ->where('is_active', true)
-            ->withCount([
-                'emailDomains as active_email_domains_count' => fn ($domains) => $domains->where('is_active', true),
-            ])
-            ->having('active_email_domains_count', '=', 1)
+            ->whereRaw(
+                '(select count(*) from institution_email_domains where institution_email_domains.institution_id = institutions.id and institution_email_domains.is_active = ?) = 1',
+                [1],
+            )
             ->with(['emailDomains' => fn ($domains) => $domains->where('is_active', true)])
             ->orderBy('name');
     }
 
     public function singleActiveDomain(): ?string
     {
         $domain = $this->relationLoaded('emailDomains')
             ? $this->emailDomains->firstWhere('is_active', true)
             : $this->emailDomains()->where('is_active', true)->first();
 
diff --git a/app/Providers/FortifyServiceProvider.php b/app/Providers/FortifyServiceProvider.php
index 5bb618e..ea1fd44 100644
--- a/app/Providers/FortifyServiceProvider.php
+++ b/app/Providers/FortifyServiceProvider.php
@@ -1,17 +1,18 @@
 <?php
 
 namespace App\Providers;
 
 use App\Actions\Fortify\CreateNewUser;
 use App\Actions\Fortify\ResetUserPassword;
 use App\Http\Middleware\EnsureStudentProfileComplete;
+use App\Models\Institution;
 use Illuminate\Auth\Middleware\RequirePassword;
 use Illuminate\Cache\RateLimiting\Limit;
 use Illuminate\Http\Request;
 use Illuminate\Support\Facades\RateLimiter;
 use Illuminate\Support\Facades\Route;
 use Illuminate\Support\ServiceProvider;
 use Illuminate\Support\Str;
 use Laravel\Fortify\Fortify;
 use Livewire\Livewire;
 use Livewire\Mechanisms\HandleRequests\EndpointResolver;
@@ -71,21 +72,35 @@ private function configureActions(): void
 
     /**
      * Configure Fortify views.
      */
     private function configureViews(): void
     {
         Fortify::loginView(fn () => view('livewire.auth.login'));
         Fortify::verifyEmailView(fn () => view('livewire.auth.verify-email'));
         Fortify::twoFactorChallengeView(fn () => view('livewire.auth.two-factor-challenge'));
         Fortify::confirmPasswordView(fn () => view('livewire.auth.confirm-password'));
-        Fortify::registerView(fn () => view('livewire.auth.register'));
+        Fortify::registerView(function () {
+            $institutions = Institution::query()
+                ->registrableForSignup()
+                ->get()
+                ->map(fn (Institution $institution): array => [
+                    'id' => $institution->id,
+                    'name' => $institution->name,
+                    'domain' => $institution->singleActiveDomain(),
+                ])
+                ->values();
+
+            return view('livewire.auth.register', [
+                'institutions' => $institutions,
+            ]);
+        });
         Fortify::resetPasswordView(fn () => view('livewire.auth.reset-password'));
         Fortify::requestPasswordResetLinkView(fn () => view('livewire.auth.forgot-password'));
     }
 
     /**
      * Configure rate limiting.
      */
     private function configureRateLimiting(): void
     {
         RateLimiter::for('two-factor', function (Request $request) {
diff --git a/resources/views/livewire/auth/register.blade.php b/resources/views/livewire/auth/register.blade.php
index 42dcf29..bb9488d 100644
--- a/resources/views/livewire/auth/register.blade.php
+++ b/resources/views/livewire/auth/register.blade.php
@@ -1,25 +1,24 @@
 <x-layouts::guest>
     <div
         class="space-y-5 -mx-4 sm:mx-0 w-[calc(100%+2rem)] sm:w-full max-w-[540px] sm:max-w-none"
         x-data="{
             role: 'student',
             showPassword: false,
             showConfirm: false,
             student: {
                 name: @js(old('name', '')),
-                id: '',
-                email: @js(old('email', '')),
-                institute: 'Polytechnic Institute',
-                cohort: 'Enrolled Master\'s / PhD Student',
-                workAuth: 'Student Visa — Term-Time Compliant (Max 20 hrs/wk)',
+                institutionId: @js(old('institution_id', '')),
+                id: @js(old('student_id', '')),
+                emailLocal: @js(old('email_local', '')),
             },
+            institutions: @js($institutions ?? []),
             employer: {
                 company: @js(old('company_name', '')),
                 regId: @js(old('registration_id', '')),
                 email: @js(old('email', '')),
                 phone: @js(old('phone', '')),
             },
             institute: {
                 officialName: '',
                 adminName: '',
                 domain: '',
@@ -33,37 +32,44 @@ class="space-y-5 -mx-4 sm:mx-0 w-[calc(100%+2rem)] sm:w-full max-w-[540px] sm:ma
                     student: '{{ __('Verify & Create Student Account') }}',
                     employer: '{{ __('Submit Employer for KYB Approval') }}',
                     institute: '{{ __('Register Accredited Career Office') }}',
                 }[this.role];
             },
             resolvedName() {
                 if (this.role === 'student') return this.student.name;
                 if (this.role === 'employer') return this.employer.company;
                 return this.institute.adminName;
             },
+            selectedDomain() {
+                const match = this.institutions.find(i => String(i.id) === String(this.student.institutionId));
+                return match ? match.domain : '';
+            },
             resolvedEmail() {
-                if (this.role === 'student') return this.student.email;
+                if (this.role === 'student') {
+                    const local = (this.student.emailLocal || '').trim();
+                    const domain = this.selectedDomain();
+                    if (!local || !domain) return '';
+                    return local.split('@')[0].toLowerCase() + '@' + domain;
+                }
                 if (this.role === 'employer') return this.employer.email;
                 return this.institute.email;
             },
             fillSample(role) {
                 this.role = role;
                 this.consent = true;
                 this.password = 'VerifiedPass2026!';
                 this.passwordConfirmation = 'VerifiedPass2026!';
                 if (role === 'student') {
                     this.student.name = 'Alex Mercer';
-                    this.student.id = 'STU-2026-8492';
-                    this.student.email = 'alex.mercer@harbour-uni.test';
-                    this.student.institute = 'Polytechnic Institute';
-                    this.student.cohort = 'Enrolled Master\'s / PhD Student';
-                    this.student.workAuth = 'Student Visa — Term-Time Compliant (Max 20 hrs/wk)';
+                    this.student.institutionId = this.institutions[0]?.id ?? '';
+                    this.student.id = 'STU-2026-1001';
+                    this.student.emailLocal = 'alex.mercer';
                 } else if (role === 'employer') {
                     this.employer.company = 'Helvetia Financial Systems';
                     this.employer.regId = 'CHE-114.920.381';
                     this.employer.email = 'talent@helvetiasystems.ch';
                     this.employer.phone = '';
                 } else {
                     this.institute.officialName = 'Polytechnic Institute of Zurich';
                     this.institute.adminName = 'Dr. Elena Vance';
                     this.institute.domain = 'polytechnic.edu';
                     this.institute.email = 'careers-office@polytechnic.edu';
@@ -120,104 +126,111 @@ class="p-3.5 rounded-xl border border-hairline bg-subtle text-xs font-mono text-
 
                 <form
                     method="POST"
                     action="{{ route('register.store') }}"
                     class="space-y-4"
                     x-on:submit="if (role === 'institute') { $event.preventDefault() }"
                 >
                     @csrf
 
                     <input type="hidden" name="role" :value="role">
-                    <input type="hidden" name="name" :value="resolvedName()">
+                    <template x-if="role !== 'student'">
+                        <input type="hidden" name="name" :value="resolvedName()">
+                    </template>
                     <input type="hidden" name="email" :value="resolvedEmail()">
                     <input type="hidden" name="company_name" :value="employer.company">
                     <input type="hidden" name="registration_id" :value="employer.regId">
                     <input type="hidden" name="phone" :value="employer.phone">
 
-                    <div x-show="role === 'student'" class="space-y-4">
+                    <template x-if="role === 'student'">
+                        <div class="space-y-4">
                         <div class="space-y-1.5">
                             <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">
-                                {{ __('University student email') }}
+                                {{ __('Full Legal Name') }}
                             </label>
-                            <p class="text-xs text-muted leading-relaxed">
-                                {{ __('Use the email address your university gave you. Personal email addresses are not accepted.') }}
-                            </p>
                             <input
-                                type="email"
-                                x-model="student.email"
-                                placeholder="alex.mercer@polytechnic.edu"
-                                autocomplete="username"
-                                class="w-full px-3.5 py-2.5 text-sm bg-paper border border-hairline rounded-lg shadow-soft placeholder:text-neutral-400 focus:border-ink focus:outline-none transition-colors @error('email') border-red-500 @enderror"
+                                type="text"
+                                name="name"
+                                x-model="student.name"
+                                placeholder="Alex Mercer"
+                                autocomplete="name"
+                                class="w-full px-3.5 py-2.5 text-sm bg-paper border border-hairline rounded-lg shadow-soft placeholder:text-neutral-400 focus:border-ink focus:outline-none transition-colors @error('name') border-red-500 @enderror"
                             />
-                            @error('email')
+                            @error('name')
                                 <p class="text-xs font-mono text-red-600">{{ $message }}</p>
                             @enderror
                         </div>
-                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
-                            <div class="space-y-1.5">
-                                <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">
-                                    {{ __('Full Legal Name') }}
-                                </label>
-                                <input
-                                    type="text"
-                                    x-model="student.name"
-                                    placeholder="Alex Mercer"
-                                    class="w-full px-3.5 py-2.5 text-sm bg-paper border border-hairline rounded-lg shadow-soft placeholder:text-neutral-400 focus:border-ink focus:outline-none transition-colors"
-                                />
-                            </div>
-                            <div class="space-y-1.5">
-                                <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">
-                                    {{ __('Student / Alumni ID') }}
-                                </label>
-                                <input
-                                    type="text"
-                                    x-model="student.id"
-                                    placeholder="STU-2026-8492"
-                                    class="w-full px-3.5 py-2.5 text-sm bg-paper border border-hairline rounded-lg shadow-soft placeholder:text-neutral-400 focus:border-ink focus:outline-none transition-colors"
-                                />
-                            </div>
+                        <div class="space-y-1.5">
+                            <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">
+                                {{ __('Affiliated Institute') }}
+                            </label>
+                            <select
+                                name="institution_id"
+                                x-model="student.institutionId"
+                                class="w-full px-3.5 py-2.5 text-sm bg-paper border border-hairline rounded-lg shadow-soft focus:border-ink focus:outline-none transition-colors @error('institution_id') border-red-500 @enderror"
+                            >
+                                <option value="">{{ __('Select your university') }}</option>
+                                @foreach ($institutions ?? [] as $institution)
+                                    <option value="{{ $institution['id'] }}" @selected(old('institution_id') == $institution['id'])>
+                                        {{ $institution['name'] }}
+                                    </option>
+                                @endforeach
+                            </select>
+                            @error('institution_id')
+                                <p class="text-xs font-mono text-red-600">{{ $message }}</p>
+                            @enderror
                         </div>
-                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
-                            <div class="space-y-1.5">
-                                <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">
-                                    {{ __('Affiliated Institute') }}
-                                </label>
-                                <select x-model="student.institute" class="w-full px-3.5 py-2.5 text-sm bg-paper border border-hairline rounded-lg shadow-soft focus:border-ink focus:outline-none transition-colors">
-                                    <option>{{ __('Polytechnic Institute') }}</option>
-                                    <option>{{ __('School of Economics') }}</option>
-                                    <option>{{ __('Faculty of Engineering') }}</option>
-                                    <option>{{ __('Graduate Research Hub') }}</option>
-                                </select>
-                            </div>
-                            <div class="space-y-1.5">
-                                <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">
-                                    {{ __('Academic Status') }}
-                                </label>
-                                <select x-model="student.cohort" class="w-full px-3.5 py-2.5 text-sm bg-paper border border-hairline rounded-lg shadow-soft focus:border-ink focus:outline-none transition-colors">
-                                    <option>{{ __('Enrolled Student (BSc/BA)') }}</option>
-                                    <option>{{ __('Enrolled Graduate (MSc/PhD)') }}</option>
-                                    <option>{{ __('Verified Alumni') }}</option>
-                                </select>
-                            </div>
+                        <div class="space-y-1.5">
+                            <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">
+                                {{ __('Student / Alumni ID') }}
+                            </label>
+                            <input
+                                type="text"
+                                name="student_id"
+                                x-model="student.id"
+                                placeholder="STU-2026-1001"
+                                class="w-full px-3.5 py-2.5 text-sm bg-paper border border-hairline rounded-lg shadow-soft placeholder:text-neutral-400 focus:border-ink focus:outline-none transition-colors @error('student_id') border-red-500 @enderror"
+                            />
+                            @error('student_id')
+                                <p class="text-xs font-mono text-red-600">{{ $message }}</p>
+                            @enderror
                         </div>
                         <div class="space-y-1.5">
                             <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">
-                                {{ __('Legal Work Eligibility (Verified by Institute)') }}
+                                {{ __('University student email') }}
                             </label>
-                            <select x-model="student.workAuth" class="w-full px-3.5 py-2.5 text-sm bg-paper border border-hairline rounded-lg shadow-soft focus:border-ink focus:outline-none transition-colors">
-                                <option>{{ __('Student Visa — Term-Time Compliant (Max 20 hrs/wk)') }}</option>
-                                <option>{{ __('Post-Study Graduate Work Permit (Full-Time)') }}</option>
-                                <option>{{ __('Unrestricted Right to Work (Citizen / PR)') }}</option>
-                                <option>{{ __('Requires Employer Visa Sponsorship') }}</option>
-                            </select>
+                            <p class="text-xs text-muted leading-relaxed">
+                                {{ __('Use the email address your university gave you. Personal email addresses are not accepted.') }}
+                            </p>
+                            <div class="flex rounded-lg border border-hairline shadow-soft overflow-hidden focus-within:border-ink @error('email_local') border-red-500 @enderror @error('email') border-red-500 @enderror">
+                                <input
+                                    type="text"
+                                    name="email_local"
+                                    x-model="student.emailLocal"
+                                    autocomplete="username"
+                                    placeholder="alex.mercer"
+                                    class="min-w-0 flex-1 px-3.5 py-2.5 text-sm bg-paper border-0 focus:outline-none"
+                                />
+                                <span
+                                    class="shrink-0 px-3 py-2.5 text-sm font-mono bg-subtle border-l border-hairline text-muted whitespace-nowrap"
+                                    x-text="selectedDomain() ? '@' + selectedDomain() : '@…'"
+                                ></span>
+                            </div>
+                            @error('email_local')
+                                <p class="text-xs font-mono text-red-600">{{ $message }}</p>
+                            @enderror
+                            @error('email')
+                                <p class="text-xs font-mono text-red-600">{{ $message }}</p>
+                            @enderror
                         </div>
-                    </div>
+                        </div>
+                    </template>
 
                     <div x-show="role === 'employer'" x-cloak class="space-y-4">
                         <p class="text-xs text-muted leading-relaxed">
                             {{ __('Use a work email for your company. After you verify email, the Career Office must approve you before you can post jobs.') }}
                         </p>
                         <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                             <div class="space-y-1.5">
                                 <label class="block font-mono text-[11px] uppercase tracking-wider text-muted">
                                     {{ __('Registered Company Name') }}
                                 </label>
diff --git a/tests/Feature/Auth/StudentRegisterInstituteTest.php b/tests/Feature/Auth/StudentRegisterInstituteTest.php
index 7f0d264..fc007ce 100644
--- a/tests/Feature/Auth/StudentRegisterInstituteTest.php
+++ b/tests/Feature/Auth/StudentRegisterInstituteTest.php
@@ -41,20 +41,51 @@ protected function validStudentPayload(Institution $institution, array $override
             'role' => 'student',
             'name' => 'Alex Mercer',
             'institution_id' => $institution->id,
             'student_id' => 'STU-2026-1001',
             'email_local' => 'alex.mercer',
             'password' => 'VerifiedPass2026!',
             'password_confirmation' => 'VerifiedPass2026!',
         ], $overrides);
     }
 
+    public function test_register_page_lists_registrable_institutes_only(): void
+    {
+        [$ok] = $this->registrableInstitution('nup.ac.cy');
+        $ok->update(['name' => 'Neapolis University Pafos']);
+
+        $inactive = Institution::factory()->inactive()->create(['name' => 'Inactive Uni']);
+        InstitutionEmailDomain::factory()->create([
+            'institution_id' => $inactive->id,
+            'domain' => 'inactive.test',
+            'is_active' => true,
+        ]);
+
+        $multi = Institution::factory()->create(['name' => 'Multi Domain Uni']);
+        InstitutionEmailDomain::factory()->create([
+            'institution_id' => $multi->id,
+            'domain' => 'one.test',
+            'is_active' => true,
+        ]);
+        InstitutionEmailDomain::factory()->create([
+            'institution_id' => $multi->id,
+            'domain' => 'two.test',
+            'is_active' => true,
+        ]);
+
+        $response = $this->get(route('register'));
+        $response->assertOk();
+        $response->assertSee('Neapolis University Pafos', false);
+        $response->assertDontSee('Inactive Uni', false);
+        $response->assertDontSee('Multi Domain Uni', false);
+    }
+
     public function test_successful_register_sets_institution_and_creates_early_profile(): void
     {
         [$institution, $domain] = $this->registrableInstitution();
 
         $response = $this->post(route('register.store'), $this->validStudentPayload($institution));
 
         $response->assertSessionHasNoErrors();
         $this->assertAuthenticated();
 
         $user = User::query()->where('email', 'alex.mercer@'.$domain)->first();
```
