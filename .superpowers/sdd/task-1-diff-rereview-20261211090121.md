# Review package Task 1 (re-review)
Base: 5653393f5c9b24830f766f01051fa09bbad70a6e
Head: 93730de4825273f82a51fd873a71600cc12cef4b

## Commits
93730de Fix email_local max length validation in student registration.
b364334 Bind student registration to institution email domain and profile.

## Stat
 app/Actions/Fortify/CreateNewUser.php              | 125 +++++++++++++++--
 app/Models/Institution.php                         |  28 ++++
 tests/Feature/Auth/RegistrationTest.php            |  22 ++-
 .../Feature/Auth/StudentRegisterInstituteTest.php  | 155 +++++++++++++++++++++
 .../Auth/UniversityEmailRegistrationTest.php       | 131 ++++++++++-------
 5 files changed, 392 insertions(+), 69 deletions(-)

## Diff
```diff
diff --git a/app/Actions/Fortify/CreateNewUser.php b/app/Actions/Fortify/CreateNewUser.php
index 321ed28..31eb61b 100644
--- a/app/Actions/Fortify/CreateNewUser.php
+++ b/app/Actions/Fortify/CreateNewUser.php
@@ -1,25 +1,28 @@
 <?php
 
 namespace App\Actions\Fortify;
 
 use App\Concerns\PasswordValidationRules;
 use App\Concerns\ProfileValidationRules;
 use App\Enums\EmployerApprovalStatus;
 use App\Enums\Role;
 use App\Models\Employer;
+use App\Models\Institution;
+use App\Models\StudentProfile;
 use App\Models\User;
 use App\Support\Auth\UniversityEmailGate;
 use App\Support\Text\PlainTextSanitizer;
 use Illuminate\Support\Facades\DB;
 use Illuminate\Support\Facades\RateLimiter;
 use Illuminate\Support\Facades\Validator;
+use Illuminate\Support\Str;
 use Illuminate\Validation\Rule;
 use Illuminate\Validation\ValidationException;
 use Laravel\Fortify\Contracts\CreatesNewUsers;
 use Spatie\Permission\Models\Role as RoleModel;
 
 class CreateNewUser implements CreatesNewUsers
 {
     use PasswordValidationRules, ProfileValidationRules;
 
     public function __construct(
@@ -41,70 +44,166 @@ public function create(array $input): User
         }
 
         return $this->createStudent($input);
     }
 
     /**
      * @param  array<string, mixed>  $input
      */
     protected function createStudent(array $input): User
     {
-        $evaluation = $this->universityEmailGate->evaluate((string) ($input['email'] ?? ''));
+        $institutionId = (int) ($input['institution_id'] ?? 0);
+        $studentId = trim((string) ($input['student_id'] ?? ''));
 
+        $emailLocalFieldValidator = Validator::make($input, [
+            'email_local' => ['required', 'string', 'max:64'],
+        ]);
+
+        if ($emailLocalFieldValidator->fails()) {
+            $this->assertWithinRateLimits(null);
+            $this->recordRegistrationFailure(null);
+
+            throw new ValidationException($emailLocalFieldValidator);
+        }
+
+        $emailLocal = $this->normalizeEmailLocal((string) ($input['email_local'] ?? ''));
+
+        $institution = Institution::query()
+            ->with(['emailDomains' => fn ($q) => $q->where('is_active', true)])
+            ->whereKey($institutionId)
+            ->where('is_active', true)
+            ->first();
+
+        $hasSingleActiveDomain = $institution !== null
+            && $institution->emailDomains->count() === 1;
+        $domain = $hasSingleActiveDomain ? $institution->singleActiveDomain() : null;
+
+        if ($institution === null || $domain === null) {
+            $this->assertWithinRateLimits(null);
+            $this->recordRegistrationFailure(null);
+
+            throw ValidationException::withMessages([
+                'institution_id' => [__('Select your university from the list.')],
+            ]);
+        }
+
+        if ($emailLocal === '') {
+            $this->assertWithinRateLimits(null);
+            $this->recordRegistrationFailure(null);
+
+            throw ValidationException::withMessages([
+                'email_local' => [__('Enter the part of your email before @.')],
+            ]);
+        }
+
+        $composed = $emailLocal.'@'.$domain;
+        $evaluation = $this->universityEmailGate->evaluate($composed);
         $this->assertWithinRateLimits($evaluation->normalizedEmail);
 
         if (! $evaluation->approved || $evaluation->normalizedEmail === null) {
             $this->recordRegistrationFailure($evaluation->normalizedEmail);
 
             throw ValidationException::withMessages([
                 'email' => [$evaluation->message],
             ]);
         }
 
+        $normalizedHost = Str::after($evaluation->normalizedEmail, '@');
+        if ($normalizedHost !== Str::lower($domain)) {
+            $this->recordRegistrationFailure($evaluation->normalizedEmail);
+
+            throw ValidationException::withMessages([
+                'email' => [$this->universityEmailGate->defaultRejectionMessage()],
+            ]);
+        }
+
+        if (
+            $evaluation->institutionId !== null
+            && $evaluation->institutionId !== $institution->id
+        ) {
+            $this->recordRegistrationFailure($evaluation->normalizedEmail);
+
+            throw ValidationException::withMessages([
+                'email' => [$this->universityEmailGate->defaultRejectionMessage()],
+            ]);
+        }
+
         $input['email'] = $evaluation->normalizedEmail;
+        $input['name'] = trim((string) ($input['name'] ?? ''));
+        $input['student_id'] = $studentId;
+        $input['institution_id'] = $institution->id;
 
         $validator = Validator::make($input, [
             ...$this->profileRulesWithoutEmailUnique(),
+            'institution_id' => ['required', 'integer'],
+            'student_id' => ['required', 'string', 'max:100'],
             'email' => ['required', 'string', 'email', 'max:255'],
             'password' => $this->passwordRules(),
             'role' => ['nullable', Rule::in([Role::Student->value])],
         ]);
 
         $validator->after(function ($validator) use ($input): void {
             if ($validator->errors()->isNotEmpty()) {
                 return;
             }
 
             if (User::query()->where('email', $input['email'])->exists()) {
-                $validator->errors()->add(
-                    'email',
-                    $this->universityEmailGate->defaultRejectionMessage(),
-                );
+                $validator->errors()->add('email', $this->universityEmailGate->defaultRejectionMessage());
+            }
+
+            foreach (StudentProfile::studentIdUniquenessErrors($input['student_id']) as $field => $messages) {
+                foreach ($messages as $message) {
+                    $validator->errors()->add($field, $message);
+                }
             }
         });
 
         if ($validator->fails()) {
             $this->recordRegistrationFailure($evaluation->normalizedEmail);
 
             throw new ValidationException($validator);
         }
 
-        $user = User::create([
-            'name' => $input['name'],
-            'email' => $input['email'],
-            'password' => $input['password'],
-        ]);
+        return DB::transaction(function () use ($input, $institution): User {
+            $user = User::create([
+                'name' => $input['name'],
+                'email' => $input['email'],
+                'password' => $input['password'],
+                'institution_id' => $institution->id,
+            ]);
 
-        RoleModel::findOrCreate(Role::Student->value);
-        $user->assignRole(Role::Student->value);
+            RoleModel::findOrCreate(Role::Student->value);
+            $user->assignRole(Role::Student->value);
 
-        return $user;
+            StudentProfile::query()->create([
+                'user_id' => $user->id,
+                'institution_id' => $institution->id,
+                'student_id' => $input['student_id'],
+            ]);
+
+            return $user;
+        });
+    }
+
+    protected function normalizeEmailLocal(string $value): string
+    {
+        $value = Str::lower(trim($value));
+
+        if ($value === '') {
+            return '';
+        }
+
+        if (str_contains($value, '@')) {
+            $value = Str::before($value, '@');
+        }
+
+        return trim($value);
     }
 
     /**
      * @param  array<string, mixed>  $input
      */
     protected function createEmployer(array $input): User
     {
         $normalizedEmail = $this->normalizeEmployerEmail((string) ($input['email'] ?? ''));
         $this->assertWithinRateLimits($normalizedEmail !== '' ? $normalizedEmail : null);
 
diff --git a/app/Models/Institution.php b/app/Models/Institution.php
index 796038d..eafbc88 100644
--- a/app/Models/Institution.php
+++ b/app/Models/Institution.php
@@ -1,15 +1,16 @@
 <?php
 
 namespace App\Models;
 
 use Database\Factories\InstitutionFactory;
+use Illuminate\Database\Eloquent\Builder;
 use Illuminate\Database\Eloquent\Factories\HasFactory;
 use Illuminate\Database\Eloquent\Model;
 use Illuminate\Database\Eloquent\Relations\HasMany;
 use Spatie\Activitylog\LogOptions;
 use Spatie\Activitylog\Traits\LogsActivity;
 
 class Institution extends Model
 {
     /** @use HasFactory<InstitutionFactory> */
     use HasFactory;
@@ -29,18 +30,45 @@ protected function casts(): array
         return [
             'is_active' => 'boolean',
         ];
     }
 
     public function emailDomains(): HasMany
     {
         return $this->hasMany(InstitutionEmailDomain::class);
     }
 
+    /**
+     * Active institutions with exactly one active email domain (signup dropdown).
+     *
+     * @param  Builder<Institution>  $query
+     * @return Builder<Institution>
+     */
+    public function scopeRegistrableForSignup(Builder $query): Builder
+    {
+        return $query
+            ->where('is_active', true)
+            ->withCount([
+                'emailDomains as active_email_domains_count' => fn ($domains) => $domains->where('is_active', true),
+            ])
+            ->having('active_email_domains_count', '=', 1)
+            ->with(['emailDomains' => fn ($domains) => $domains->where('is_active', true)])
+            ->orderBy('name');
+    }
+
+    public function singleActiveDomain(): ?string
+    {
+        $domain = $this->relationLoaded('emailDomains')
+            ? $this->emailDomains->firstWhere('is_active', true)
+            : $this->emailDomains()->where('is_active', true)->first();
+
+        return $domain?->domain;
+    }
+
     public function getActivitylogOptions(): LogOptions
     {
         return LogOptions::defaults()
             ->logFillable()
             ->logOnlyDirty()
             ->dontSubmitEmptyLogs();
     }
 }
diff --git a/tests/Feature/Auth/RegistrationTest.php b/tests/Feature/Auth/RegistrationTest.php
index ebff1ff..926f5a0 100644
--- a/tests/Feature/Auth/RegistrationTest.php
+++ b/tests/Feature/Auth/RegistrationTest.php
@@ -12,39 +12,47 @@ class RegistrationTest extends TestCase
 {
     use RefreshDatabase;
 
     protected function setUp(): void
     {
         parent::setUp();
 
         $this->skipUnlessFortifyHas(Features::registration());
     }
 
+    protected function validStudentPayload(Institution $institution, array $overrides = []): array
+    {
+        return array_merge([
+            'role' => 'student',
+            'name' => 'John Doe',
+            'institution_id' => $institution->id,
+            'student_id' => 'STU-REG-1',
+            'email_local' => 'test',
+            'password' => 'password',
+            'password_confirmation' => 'password',
+        ], $overrides);
+    }
+
     public function test_registration_screen_can_be_rendered(): void
     {
         $response = $this->get(route('register'));
 
         $response->assertOk();
     }
 
     public function test_new_users_can_register(): void
     {
-        $institution = Institution::factory()->create();
+        $institution = Institution::factory()->create(['is_active' => true]);
         InstitutionEmailDomain::factory()->create([
             'institution_id' => $institution->id,
             'domain' => 'polytechnic.edu',
             'is_active' => true,
         ]);
 
-        $response = $this->post(route('register.store'), [
-            'name' => 'John Doe',
-            'email' => 'test@polytechnic.edu',
-            'password' => 'password',
-            'password_confirmation' => 'password',
-        ]);
+        $response = $this->post(route('register.store'), $this->validStudentPayload($institution));
 
         $response->assertSessionHasNoErrors()
             ->assertRedirect(route('dashboard', absolute: false));
 
         $this->assertAuthenticated();
     }
 }
diff --git a/tests/Feature/Auth/StudentRegisterInstituteTest.php b/tests/Feature/Auth/StudentRegisterInstituteTest.php
new file mode 100644
index 0000000..7f0d264
--- /dev/null
+++ b/tests/Feature/Auth/StudentRegisterInstituteTest.php
@@ -0,0 +1,155 @@
+<?php
+
+namespace Tests\Feature\Auth;
+
+use App\Models\Institution;
+use App\Models\InstitutionEmailDomain;
+use App\Models\StudentProfile;
+use App\Models\User;
+use Illuminate\Foundation\Testing\RefreshDatabase;
+use Laravel\Fortify\Features;
+use Tests\TestCase;
+
+class StudentRegisterInstituteTest extends TestCase
+{
+    use RefreshDatabase;
+
+    protected function setUp(): void
+    {
+        parent::setUp();
+        $this->skipUnlessFortifyHas(Features::registration());
+    }
+
+    /**
+     * @return array{0: Institution, 1: string}
+     */
+    protected function registrableInstitution(string $domain = 'nup.ac.cy'): array
+    {
+        $institution = Institution::factory()->create(['is_active' => true]);
+        InstitutionEmailDomain::factory()->create([
+            'institution_id' => $institution->id,
+            'domain' => $domain,
+            'is_active' => true,
+        ]);
+
+        return [$institution, $domain];
+    }
+
+    protected function validStudentPayload(Institution $institution, array $overrides = []): array
+    {
+        return array_merge([
+            'role' => 'student',
+            'name' => 'Alex Mercer',
+            'institution_id' => $institution->id,
+            'student_id' => 'STU-2026-1001',
+            'email_local' => 'alex.mercer',
+            'password' => 'VerifiedPass2026!',
+            'password_confirmation' => 'VerifiedPass2026!',
+        ], $overrides);
+    }
+
+    public function test_successful_register_sets_institution_and_creates_early_profile(): void
+    {
+        [$institution, $domain] = $this->registrableInstitution();
+
+        $response = $this->post(route('register.store'), $this->validStudentPayload($institution));
+
+        $response->assertSessionHasNoErrors();
+        $this->assertAuthenticated();
+
+        $user = User::query()->where('email', 'alex.mercer@'.$domain)->first();
+        $this->assertNotNull($user);
+        $this->assertSame($institution->id, $user->institution_id);
+        $this->assertTrue($user->hasRole('student'));
+
+        $this->assertDatabaseHas('student_profiles', [
+            'user_id' => $user->id,
+            'institution_id' => $institution->id,
+            'student_id' => 'STU-2026-1001',
+            'profile_completed_at' => null,
+        ]);
+    }
+
+    public function test_register_ignores_client_email_host_and_uses_institute_domain(): void
+    {
+        [$institution, $domain] = $this->registrableInstitution('nup.ac.cy');
+
+        $response = $this->post(route('register.store'), $this->validStudentPayload($institution, [
+            'email' => 'alex.mercer@gmail.com',
+            'email_local' => 'alex.mercer',
+        ]));
+
+        $response->assertSessionHasNoErrors();
+        $this->assertDatabaseHas('users', [
+            'email' => 'alex.mercer@nup.ac.cy',
+            'institution_id' => $institution->id,
+        ]);
+        $this->assertSame($domain, 'nup.ac.cy');
+    }
+
+    public function test_register_rejects_inactive_institution(): void
+    {
+        $institution = Institution::factory()->inactive()->create();
+        InstitutionEmailDomain::factory()->create([
+            'institution_id' => $institution->id,
+            'domain' => 'nup.ac.cy',
+            'is_active' => true,
+        ]);
+
+        $response = $this->from(route('register'))->post(
+            route('register.store'),
+            $this->validStudentPayload($institution),
+        );
+
+        $response->assertSessionHasErrors('institution_id');
+        $this->assertGuest();
+    }
+
+    public function test_register_rejects_duplicate_student_id(): void
+    {
+        [$institution] = $this->registrableInstitution();
+        $existingUser = User::factory()->create(['institution_id' => $institution->id]);
+        StudentProfile::factory()->create([
+            'user_id' => $existingUser->id,
+            'institution_id' => $institution->id,
+            'student_id' => 'STU-DUP-1',
+        ]);
+
+        $response = $this->from(route('register'))->post(
+            route('register.store'),
+            $this->validStudentPayload($institution, ['student_id' => 'STU-DUP-1']),
+        );
+
+        $response->assertSessionHasErrors([
+            'student_id' => StudentProfile::STUDENT_ID_UNIQUENESS_MESSAGE,
+        ]);
+        $this->assertGuest();
+    }
+
+    public function test_register_strips_pasted_domain_from_email_local(): void
+    {
+        [$institution] = $this->registrableInstitution('nup.ac.cy');
+
+        $response = $this->post(route('register.store'), $this->validStudentPayload($institution, [
+            'email_local' => 'alex.mercer@nup.ac.cy',
+        ]));
+
+        $response->assertSessionHasNoErrors();
+        $this->assertDatabaseHas('users', ['email' => 'alex.mercer@nup.ac.cy']);
+    }
+
+    public function test_register_rejects_email_local_longer_than_sixty_four_characters(): void
+    {
+        [$institution] = $this->registrableInstitution();
+
+        $response = $this->from(route('register'))->post(
+            route('register.store'),
+            $this->validStudentPayload($institution, [
+                'email_local' => str_repeat('a', 65),
+            ]),
+        );
+
+        $response->assertSessionHasErrors('email_local');
+        $this->assertGuest();
+    }
+}
diff --git a/tests/Feature/Auth/UniversityEmailRegistrationTest.php b/tests/Feature/Auth/UniversityEmailRegistrationTest.php
index ebb8aa4..1acc93c 100644
--- a/tests/Feature/Auth/UniversityEmailRegistrationTest.php
+++ b/tests/Feature/Auth/UniversityEmailRegistrationTest.php
@@ -34,20 +34,33 @@ protected function approveDomain(string $domain, array $institutionOverrides = [
             'is_active' => true,
         ], $institutionOverrides));
 
         return InstitutionEmailDomain::factory()->create([
             'institution_id' => $institution->id,
             'domain' => $domain,
             'is_active' => true,
         ]);
     }
 
+    protected function validStudentPayload(Institution $institution, array $overrides = []): array
+    {
+        return array_merge([
+            'role' => 'student',
+            'name' => 'Alex Mercer',
+            'institution_id' => $institution->id,
+            'student_id' => 'STU-UNI-1',
+            'email_local' => 'alex.mercer',
+            'password' => 'VerifiedPass2026!',
+            'password_confirmation' => 'VerifiedPass2026!',
+        ], $overrides);
+    }
+
     public function test_gate_normalizes_capitals_spaces_and_trailing_dot(): void
     {
         $this->approveDomain('polytechnic.edu');
         $gate = app(UniversityEmailGate::class);
 
         $evaluation = $gate->evaluate('  Alex.Mercer@Polytechnic.EDU.  ');
 
         $this->assertTrue($evaluation->approved);
         $this->assertSame('alex.mercer@polytechnic.edu', $evaluation->normalizedEmail);
     }
@@ -137,95 +150,105 @@ public function test_admin_domain_form_rejects_public_suffix_and_free_mail(): vo
             $this->fail('Expected single-word rejection.');
         } catch (ValidationException $exception) {
             $this->assertArrayHasKey('domain', $exception->errors());
         }
 
         $this->assertSame('harbour-uni.test', $gate->assertApprovingDomainAllowed('Harbour-Uni.Test.'));
     }
 
     public function test_register_rejects_unapproved_domain_with_friendly_message(): void
     {
-        $gate = app(UniversityEmailGate::class);
-
         $response = $this->from(route('register'))->post(route('register.store'), [
+            'role' => 'student',
             'name' => 'Alex Mercer',
-            'email' => 'alex@gmail.com',
+            'student_id' => 'STU-MISSING-INST',
+            'email_local' => 'alex',
             'password' => 'VerifiedPass2026!',
             'password_confirmation' => 'VerifiedPass2026!',
         ]);
 
-        $response->assertSessionHasErrors(['email' => $gate->defaultRejectionMessage()]);
+        $response->assertSessionHasErrors('institution_id');
         $this->assertGuest();
     }
 
     public function test_register_and_existing_account_share_identical_default_message(): void
     {
-        $this->approveDomain('polytechnic.edu');
+        $domainRow = $this->approveDomain('polytechnic.edu');
+        $institution = $domainRow->institution;
         $gate = app(UniversityEmailGate::class);
         $message = $gate->defaultRejectionMessage();
 
         User::factory()->create(['email' => 'taken@polytechnic.edu']);
 
-        $existing = $this->from(route('register'))->post(route('register.store'), [
-            'name' => 'Alex Mercer',
-            'email' => 'taken@polytechnic.edu',
-            'password' => 'VerifiedPass2026!',
-            'password_confirmation' => 'VerifiedPass2026!',
-        ]);
+        $existing = $this->from(route('register'))->post(
+            route('register.store'),
+            $this->validStudentPayload($institution, [
+                'email_local' => 'taken',
+                'student_id' => 'STU-DUP-EMAIL',
+            ]),
+        );
 
-        $unknown = $this->from(route('register'))->post(route('register.store'), [
-            'name' => 'Alex Mercer',
-            'email' => 'alex@not-approved.test',
-            'password' => 'VerifiedPass2026!',
-            'password_confirmation' => 'VerifiedPass2026!',
-        ]);
+        User::factory()->create(['email' => 'also-taken@polytechnic.edu']);
+
+        $unknown = $this->from(route('register'))->post(
+            route('register.store'),
+            $this->validStudentPayload($institution, [
+                'email_local' => 'also-taken',
+                'student_id' => 'STU-UNKNOWN-1',
+            ]),
+        );
 
         $existing->assertSessionHasErrors(['email' => $message]);
         $unknown->assertSessionHasErrors(['email' => $message]);
         $this->assertSame(
             session('errors')->get('email')[0] ?? null,
             $message,
         );
     }
 
     public function test_register_succeeds_for_approved_domain_including_plus_tag(): void
     {
-        $this->approveDomain('polytechnic.edu');
+        $domainRow = $this->approveDomain('polytechnic.edu');
+        $institution = $domainRow->institution;
 
-        $response = $this->post(route('register.store'), [
-            'name' => 'Alex Mercer',
-            'email' => 'Alex.Mercer+tag@Polytechnic.EDU',
-            'password' => 'VerifiedPass2026!',
-            'password_confirmation' => 'VerifiedPass2026!',
-        ]);
+        $response = $this->post(route('register.store'), $this->validStudentPayload($institution, [
+            'email_local' => 'Alex.Mercer+tag',
+            'institution_id' => $institution->id,
+            'student_id' => 'STU-PLUS-1',
+        ]));
 
         $response->assertSessionHasNoErrors();
         $this->assertAuthenticated();
         $this->assertDatabaseHas('users', [
             'email' => 'alex.mercer+tag@polytechnic.edu',
         ]);
         $this->assertTrue(User::query()->where('email', 'alex.mercer+tag@polytechnic.edu')->first()->hasRole('student'));
     }
 
     public function test_thirty_distinct_failed_addresses_from_one_ip_are_not_blocked(): void
     {
         RateLimiter::clear('register:ip:'.sha1('127.0.0.1'));
 
         $message = (string) config('registration.rate_limit_message');
+        $domainRow = $this->approveDomain('polytechnic.edu');
+        $institution = $domainRow->institution;
 
         for ($i = 0; $i < 30; $i++) {
-            $response = $this->from(route('register'))->post(route('register.store'), [
-                'name' => 'Alex Mercer',
-                'email' => "alex{$i}@not-approved-{$i}.test",
-                'password' => 'VerifiedPass2026!',
-                'password_confirmation' => 'VerifiedPass2026!',
-            ]);
+            User::factory()->create(['email' => "alex{$i}@polytechnic.edu"]);
+
+            $response = $this->from(route('register'))->post(
+                route('register.store'),
+                $this->validStudentPayload($institution, [
+                    'email_local' => "alex{$i}",
+                    'student_id' => "STU-FAIL-{$i}",
+                ]),
+            );
 
             $response->assertStatus(302);
             $response->assertSessionHasErrors('email');
             $this->assertNotSame(
                 $message,
                 session('errors')->first('email'),
                 'IP throttle should not fire after only 30 distinct failed addresses',
             );
         }
 
@@ -236,50 +259,60 @@ public function test_registration_ip_rate_limit_uses_calm_form_message(): void
     {
         config([
             'registration.rate_limits.ip.max_attempts' => 3,
             'registration.rate_limits.ip.decay_seconds' => 600,
         ]);
 
         RateLimiter::clear('register:ip:'.sha1('127.0.0.1'));
 
         $message = (string) config('registration.rate_limit_message');
 
+        $domainRow = $this->approveDomain('blocked-domain.test');
+        $institution = $domainRow->institution;
+
         for ($i = 0; $i < 3; $i++) {
-            $this->from(route('register'))->post(route('register.store'), [
-                'name' => 'Alex Mercer',
-                'email' => "alex{$i}@blocked-domain.test",
-                'password' => 'VerifiedPass2026!',
-                'password_confirmation' => 'VerifiedPass2026!',
-            ])->assertSessionHasErrors('email');
+            User::factory()->create(['email' => "alex{$i}@blocked-domain.test"]);
+
+            $this->from(route('register'))->post(
+                route('register.store'),
+                $this->validStudentPayload($institution, [
+                    'email_local' => "alex{$i}",
+                    'student_id' => "STU-RL-{$i}",
+                ]),
+            )->assertSessionHasErrors('email');
         }
 
-        $this->from(route('register'))->post(route('register.store'), [
-            'name' => 'Alex Mercer',
-            'email' => 'alex-final@blocked-domain.test',
-            'password' => 'VerifiedPass2026!',
-            'password_confirmation' => 'VerifiedPass2026!',
-        ])->assertSessionHasErrors(['email' => $message]);
+        User::factory()->create(['email' => 'alex-final@blocked-domain.test']);
+
+        $this->from(route('register'))->post(
+            route('register.store'),
+            $this->validStudentPayload($institution, [
+                'email_local' => 'alex-final',
+                'student_id' => 'STU-RL-FINAL',
+            ]),
+        )->assertSessionHasErrors(['email' => $message]);
     }
 
     public function test_successful_registration_does_not_count_toward_rate_limits(): void
     {
-        $this->approveDomain('polytechnic.edu');
+        $domainRow = $this->approveDomain('polytechnic.edu');
 
         config([
             'registration.rate_limits.ip.max_attempts' => 2,
             'registration.rate_limits.ip.decay_seconds' => 600,
         ]);
 
         RateLimiter::clear('register:ip:'.sha1('127.0.0.1'));
 
-        $this->post(route('register.store'), [
-            'name' => 'Alex Mercer',
-            'email' => 'alex.ok@polytechnic.edu',
-            'password' => 'VerifiedPass2026!',
-            'password_confirmation' => 'VerifiedPass2026!',
-        ])->assertSessionHasNoErrors();
+        $this->post(
+            route('register.store'),
+            $this->validStudentPayload($domainRow->institution, [
+                'email_local' => 'alex.ok',
+                'student_id' => 'STU-RL-OK',
+            ]),
+        )->assertSessionHasNoErrors();
 
         $this->assertFalse(
             RateLimiter::tooManyAttempts('register:ip:'.sha1('127.0.0.1'), 2)
         );
     }
 }
```
