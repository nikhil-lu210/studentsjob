# Student Register Institute + Locked Email Domain — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Student registration collects name, real institute, student ID, and a local-part email with the institute domain locked; persist `institution_id` + early `student_profiles.student_id`; make the register form responsive.

**Architecture:** Keep Fortify + Blade/Alpine. Server composes email from `email_local` + the selected institute’s single active domain (never trust client host). `CreateNewUser` creates `User` + early `StudentProfile` in one transaction. Register view receives a list of registrable institutes from `Institution::registrableForSignup()`.

**Tech Stack:** Laravel 13, Fortify, Blade, Alpine.js, PHPUnit, Pint

## Global Constraints

- Do **not** commit unless the user explicitly asks
- Spec: `docs/superpowers/specs/2026-12-11-student-register-institute-email-design.md`
- One active email domain per institute (product assumption); exclude institutes with zero or multiple active domains from the dropdown
- Always assign Spatie role `student`
- Academic standing / work-right are **out of scope** (not on form, no new columns)
- Enumeration-safe email messaging unchanged (`UniversityEmailGate`)
- Never list approved domains in errors
- Rate limits unchanged
- Employer path behaviour unchanged; Institute tab remains presentational
- Soft unlock unchanged (`profile_completed_at` stays null until onboarding completes)
- Run Auth (+ targeted Student onboarding) tests and `vendor/bin/pint --dirty` before claiming done

## File map

| File | Responsibility |
|---|---|
| `app/Models/Institution.php` | `scopeRegistrableForSignup` + helper to resolve the single active domain |
| `app/Actions/Fortify/CreateNewUser.php` | Student path: validate institute/local/student_id; compose email; persist user + profile |
| `app/Providers/FortifyServiceProvider.php` | Pass registrable institutes into register view |
| `resources/views/livewire/auth/register.blade.php` | Student field order, email group UI, responsive layout, employer/institute restyle |
| `tests/Feature/Auth/RegistrationTest.php` | Success path with new fields + profile assertions |
| `tests/Feature/Auth/UniversityEmailRegistrationTest.php` | Update posts; add institute/tamper/student_id cases |
| `tests/Feature/Auth/StudentRegisterInstituteTest.php` | Focused register GET/POST coverage (new) |
| `tests/Feature/Student/OnboardingGateTest.php` or small new test | Pre-filled student_id after register+verify |
| `docs/CURSOR_CONTEXT.md` | Note register institute + locked domain as Real |

---

### Task 1: Institution registrable query + CreateNewUser student persistence

**Files:**
- Modify: `app/Models/Institution.php`
- Modify: `app/Actions/Fortify/CreateNewUser.php`
- Create: `tests/Feature/Auth/StudentRegisterInstituteTest.php`
- Modify: `tests/Feature/Auth/RegistrationTest.php`
- Modify: `tests/Feature/Auth/UniversityEmailRegistrationTest.php` (payload helpers)

**Interfaces:**
- Consumes: `UniversityEmailGate::evaluate()`, `StudentProfile::studentIdUniquenessErrors()`, `StudentProfile::STUDENT_ID_UNIQUENESS_MESSAGE`
- Produces:
  - `Institution::scopeRegistrableForSignup($query): void` — active institutions with **exactly one** active email domain
  - `Institution::singleActiveDomain(): ?string` — domain string when relation loaded/filtered
  - `CreateNewUser::createStudent` accepts `institution_id`, `student_id`, `email_local`, `name`, `password`

- [ ] **Step 1: Write failing tests** in `tests/Feature/Auth/StudentRegisterInstituteTest.php`:

```php
<?php

namespace Tests\Feature\Auth;

use App\Models\Institution;
use App\Models\InstitutionEmailDomain;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Features;
use Tests\TestCase;

class StudentRegisterInstituteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->skipUnlessFortifyHas(Features::registration());
    }

    /**
     * @return array{0: Institution, 1: string}
     */
    protected function registrableInstitution(string $domain = 'nup.ac.cy'): array
    {
        $institution = Institution::factory()->create(['is_active' => true]);
        InstitutionEmailDomain::factory()->create([
            'institution_id' => $institution->id,
            'domain' => $domain,
            'is_active' => true,
        ]);

        return [$institution, $domain];
    }

    protected function validStudentPayload(Institution $institution, array $overrides = []): array
    {
        return array_merge([
            'role' => 'student',
            'name' => 'Alex Mercer',
            'institution_id' => $institution->id,
            'student_id' => 'STU-2026-1001',
            'email_local' => 'alex.mercer',
            'password' => 'VerifiedPass2026!',
            'password_confirmation' => 'VerifiedPass2026!',
        ], $overrides);
    }

    public function test_successful_register_sets_institution_and_creates_early_profile(): void
    {
        [$institution, $domain] = $this->registrableInstitution();

        $response = $this->post(route('register.store'), $this->validStudentPayload($institution));

        $response->assertSessionHasNoErrors();
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'alex.mercer@'.$domain)->first();
        $this->assertNotNull($user);
        $this->assertSame($institution->id, $user->institution_id);
        $this->assertTrue($user->hasRole('student'));

        $this->assertDatabaseHas('student_profiles', [
            'user_id' => $user->id,
            'institution_id' => $institution->id,
            'student_id' => 'STU-2026-1001',
            'profile_completed_at' => null,
        ]);
    }

    public function test_register_ignores_client_email_host_and_uses_institute_domain(): void
    {
        [$institution, $domain] = $this->registrableInstitution('nup.ac.cy');

        $response = $this->post(route('register.store'), $this->validStudentPayload($institution, [
            'email' => 'alex.mercer@gmail.com',
            'email_local' => 'alex.mercer',
        ]));

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', [
            'email' => 'alex.mercer@nup.ac.cy',
            'institution_id' => $institution->id,
        ]);
        $this->assertSame($domain, 'nup.ac.cy');
    }

    public function test_register_rejects_inactive_institution(): void
    {
        $institution = Institution::factory()->inactive()->create();
        InstitutionEmailDomain::factory()->create([
            'institution_id' => $institution->id,
            'domain' => 'nup.ac.cy',
            'is_active' => true,
        ]);

        $response = $this->from(route('register'))->post(
            route('register.store'),
            $this->validStudentPayload($institution),
        );

        $response->assertSessionHasErrors('institution_id');
        $this->assertGuest();
    }

    public function test_register_rejects_duplicate_student_id(): void
    {
        [$institution] = $this->registrableInstitution();
        $existingUser = User::factory()->create(['institution_id' => $institution->id]);
        StudentProfile::factory()->create([
            'user_id' => $existingUser->id,
            'institution_id' => $institution->id,
            'student_id' => 'STU-DUP-1',
        ]);

        $response = $this->from(route('register'))->post(
            route('register.store'),
            $this->validStudentPayload($institution, ['student_id' => 'STU-DUP-1']),
        );

        $response->assertSessionHasErrors([
            'student_id' => StudentProfile::STUDENT_ID_UNIQUENESS_MESSAGE,
        ]);
        $this->assertGuest();
    }

    public function test_register_strips_pasted_domain_from_email_local(): void
    {
        [$institution] = $this->registrableInstitution('nup.ac.cy');

        $response = $this->post(route('register.store'), $this->validStudentPayload($institution, [
            'email_local' => 'alex.mercer@nup.ac.cy',
        ]));

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', ['email' => 'alex.mercer@nup.ac.cy']);
    }
}
```

- [ ] **Step 2: Run failing tests**

Run: `php artisan test --filter=StudentRegisterInstituteTest`  
Expected: FAIL (missing validation / profile not created / institution_id null)

- [ ] **Step 3: Add Institution query helpers**

In `app/Models/Institution.php` add:

```php
use Illuminate\Database\Eloquent\Builder;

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
        ->withCount([
            'emailDomains as active_email_domains_count' => fn ($domains) => $domains->where('is_active', true),
        ])
        ->having('active_email_domains_count', '=', 1)
        ->with(['emailDomains' => fn ($domains) => $domains->where('is_active', true)])
        ->orderBy('name');
}

public function singleActiveDomain(): ?string
{
    $domain = $this->relationLoaded('emailDomains')
        ? $this->emailDomains->firstWhere('is_active', true)
        : $this->emailDomains()->where('is_active', true)->first();

    return $domain?->domain;
}
```

- [ ] **Step 4: Rewrite `createStudent` in `CreateNewUser`**

Replace the student path so it:

1. Validates `institution_id` (required, exists), `student_id` (required, string, max:100), `email_local` (required, string, max:64), `name`, `password`, `role` in `[student]`.
2. Loads institution with active domains; if not active or active domain count !== 1, error on `institution_id`: `__('Select your university from the list.')`.
3. Normalize local-part: trim, lowercase; if it contains `@`, keep only the substring before the first `@`.
4. Reject empty local-part after strip with error on `email` or `email_local`.
5. `$domain = $institution->singleActiveDomain()`; `$composed = $local.'@'.$domain`.
6. `$evaluation = $this->universityEmailGate->evaluate($composed)`; keep existing rate-limit + approved checks; also fail if `$evaluation->institutionId` is set and !== `$institution->id` (optional strictness — at minimum assert host equals `$domain`).
7. After validation, uniqueness: email (enumeration-safe default message) + `StudentProfile::studentIdUniquenessErrors($studentId)`.
8. `DB::transaction`: create `User` with `institution_id`; assign `student` role; create `StudentProfile` with `user_id`, `institution_id`, `student_id` only (no `profile_completed_at`).

Sketch (adapt to existing class style):

```php
protected function createStudent(array $input): User
{
    $institutionId = (int) ($input['institution_id'] ?? 0);
    $studentId = trim((string) ($input['student_id'] ?? ''));
    $emailLocal = $this->normalizeEmailLocal((string) ($input['email_local'] ?? ''));

    $institution = Institution::query()
        ->with(['emailDomains' => fn ($q) => $q->where('is_active', true)])
        ->whereKey($institutionId)
        ->where('is_active', true)
        ->first();

    $domain = $institution?->emailDomains->count() === 1
        ? $institution->emailDomains->first()->domain
        : null;

    if ($institution === null || $domain === null) {
        $this->assertWithinRateLimits(null);
        $this->recordRegistrationFailure(null);

        throw ValidationException::withMessages([
            'institution_id' => [__('Select your university from the list.')],
        ]);
    }

    if ($emailLocal === '') {
        $this->assertWithinRateLimits(null);
        $this->recordRegistrationFailure(null);

        throw ValidationException::withMessages([
            'email_local' => [__('Enter the part of your email before @.')],
        ]);
    }

    $composed = $emailLocal.'@'.$domain;
    $evaluation = $this->universityEmailGate->evaluate($composed);
    $this->assertWithinRateLimits($evaluation->normalizedEmail);

    if (! $evaluation->approved || $evaluation->normalizedEmail === null) {
        $this->recordRegistrationFailure($evaluation->normalizedEmail);

        throw ValidationException::withMessages([
            'email' => [$evaluation->message],
        ]);
    }

    // Host must match selected institute domain after gate normalize
    $normalizedHost = Str::after($evaluation->normalizedEmail, '@');
    if ($normalizedHost !== Str::lower($domain)) {
        $this->recordRegistrationFailure($evaluation->normalizedEmail);

        throw ValidationException::withMessages([
            'email' => [$this->universityEmailGate->defaultRejectionMessage()],
        ]);
    }

    $input['email'] = $evaluation->normalizedEmail;
    $input['name'] = trim((string) ($input['name'] ?? ''));
    $input['student_id'] = $studentId;
    $input['institution_id'] = $institution->id;

    $validator = Validator::make($input, [
        ...$this->profileRulesWithoutEmailUnique(),
        'institution_id' => ['required', 'integer'],
        'student_id' => ['required', 'string', 'max:100'],
        'email' => ['required', 'string', 'email', 'max:255'],
        'password' => $this->passwordRules(),
        'role' => ['nullable', Rule::in([Role::Student->value])],
    ]);

    $validator->after(function ($validator) use ($input): void {
        if ($validator->errors()->isNotEmpty()) {
            return;
        }

        if (User::query()->where('email', $input['email'])->exists()) {
            $validator->errors()->add('email', $this->universityEmailGate->defaultRejectionMessage());
        }

        foreach (StudentProfile::studentIdUniquenessErrors($input['student_id']) as $field => $messages) {
            foreach ($messages as $message) {
                $validator->errors()->add($field, $message);
            }
        }
    });

    if ($validator->fails()) {
        $this->recordRegistrationFailure($evaluation->normalizedEmail);

        throw new ValidationException($validator);
    }

    return DB::transaction(function () use ($input, $institution): User {
        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => $input['password'],
            'institution_id' => $institution->id,
        ]);

        RoleModel::findOrCreate(Role::Student->value);
        $user->assignRole(Role::Student->value);

        StudentProfile::query()->create([
            'user_id' => $user->id,
            'institution_id' => $institution->id,
            'student_id' => $input['student_id'],
        ]);

        return $user;
    });
}

protected function normalizeEmailLocal(string $value): string
{
    $value = Str::lower(trim($value));

    if ($value === '') {
        return '';
    }

    if (str_contains($value, '@')) {
        $value = Str::before($value, '@');
    }

    return trim($value);
}
```

Add missing imports: `Institution`, `StudentProfile`, `Str`.

- [ ] **Step 5: Update existing Auth registration posts**

In `RegistrationTest` and `UniversityEmailRegistrationTest`, every **successful** student `register.store` post must include `institution_id`, `student_id`, `email_local` (and may omit trusting `email`, or keep `email` ignored). Add a private helper on those test classes mirroring `validStudentPayload`.

For rejection tests that use unapproved domains: still send a registrable `institution_id` + `email_local` that would compose to a bad address **or** post without matching institution — prefer: create registrable institute with domain `polytechnic.edu`, and for “gmail” rejection use a **different** path: inactive/missing institution is covered in new tests; for unapproved host, post `email_local` + institution whose domain is approved is the happy path. Update `test_register_rejects_unapproved_domain_with_friendly_message` to use missing/invalid `institution_id` **or** keep posting full email only if CreateNewUser still evaluates composed address — with the new API, “gmail” case becomes: user selects institute A (`nup.ac.cy`) but somehow — they can’t pick gmail. Change that test to: **missing institution_id** errors, and keep enumeration test using registrable institute + duplicate email local.

Update plus-tag success test:

```php
'email_local' => 'Alex.Mercer+tag',
'institution_id' => $institution->id,
'student_id' => 'STU-PLUS-1',
```

- [ ] **Step 6: Re-run tests**

Run: `php artisan test --filter=StudentRegisterInstituteTest`  
Run: `php artisan test tests/Feature/Auth/RegistrationTest.php`  
Run: `php artisan test tests/Feature/Auth/UniversityEmailRegistrationTest.php`  
Expected: PASS

- [ ] **Step 7: Pint**

Run: `vendor/bin/pint --dirty`  
**Do not commit** unless the user asks.

---

### Task 2: Register view data + student form UI (email group)

**Files:**
- Modify: `app/Providers/FortifyServiceProvider.php`
- Modify: `resources/views/livewire/auth/register.blade.php`
- Extend: `tests/Feature/Auth/StudentRegisterInstituteTest.php` (GET asserts)

**Interfaces:**
- Consumes: `Institution::registrableForSignup()`
- Produces: `$institutions` array of `{id, name, domain}` in the register view

- [ ] **Step 1: Failing GET assertion**

```php
public function test_register_page_lists_registrable_institutes_only(): void
{
    [$ok] = $this->registrableInstitution('nup.ac.cy');
    $ok->update(['name' => 'Neapolis University Pafos']);

    $inactive = Institution::factory()->inactive()->create(['name' => 'Inactive Uni']);
    InstitutionEmailDomain::factory()->create([
        'institution_id' => $inactive->id,
        'domain' => 'inactive.test',
        'is_active' => true,
    ]);

    $multi = Institution::factory()->create(['name' => 'Multi Domain Uni']);
    InstitutionEmailDomain::factory()->create([
        'institution_id' => $multi->id,
        'domain' => 'one.test',
        'is_active' => true,
    ]);
    InstitutionEmailDomain::factory()->create([
        'institution_id' => $multi->id,
        'domain' => 'two.test',
        'is_active' => true,
    ]);

    $response = $this->get(route('register'));
    $response->assertOk();
    $response->assertSee('Neapolis University Pafos', false);
    $response->assertDontSee('Inactive Uni', false);
    $response->assertDontSee('Multi Domain Uni', false);
}
```

- [ ] **Step 2: Pass institutes from Fortify**

In `FortifyServiceProvider::configureViews()`:

```php
Fortify::registerView(function () {
    $institutions = Institution::query()
        ->registrableForSignup()
        ->get()
        ->map(fn (Institution $institution): array => [
            'id' => $institution->id,
            'name' => $institution->name,
            'domain' => $institution->singleActiveDomain(),
        ])
        ->values();

    return view('livewire.auth.register', [
        'institutions' => $institutions,
    ]);
});
```

Import `App\Models\Institution`.

- [ ] **Step 3: Rewrite student tab in `register.blade.php`**

Alpine state changes (student object):

```js
student: {
    name: @js(old('name', '')),
    institutionId: @js(old('institution_id', '')),
    id: @js(old('student_id', '')),
    emailLocal: @js(old('email_local', '')),
},
institutions: @js($institutions),
selectedDomain() {
    const match = this.institutions.find(i => String(i.id) === String(this.student.institutionId));
    return match ? match.domain : '';
},
resolvedEmail() {
    if (this.role !== 'student') { /* employer/institute as today */ }
    const local = (this.student.emailLocal || '').trim();
    const domain = this.selectedDomain();
    if (!local || !domain) return '';
    return local.split('@')[0].toLowerCase() + '@' + domain;
},
```

Hidden inputs for student path: keep `name`, add real fields (prefer visible `name=` inputs instead of only hidden mirrors where possible):

- Visible `name="name"` (student) / keep employer resolved name pattern if needed  
- `name="institution_id"` select  
- `name="student_id"`  
- `name="email_local"`  
- Optional hidden `name="email" :value="resolvedEmail()"` for backwards compatibility  

**Student field markup order:** name → institute select → student ID → email group → (shared password block).

Email group example:

```html
<div class="flex rounded-lg border border-hairline shadow-soft overflow-hidden focus-within:border-ink">
    <input
        type="text"
        name="email_local"
        x-model="student.emailLocal"
        autocomplete="username"
        placeholder="alex.mercer"
        class="min-w-0 flex-1 px-3.5 py-2.5 text-sm bg-paper border-0 focus:outline-none"
    />
    <span
        class="shrink-0 px-3 py-2.5 text-sm font-mono bg-subtle border-l border-hairline text-muted whitespace-nowrap"
        x-text="selectedDomain() ? '@' + selectedDomain() : '@…'"
    ></span>
</div>
```

Remove Academic Status + Legal Work Eligibility blocks.

Institute `<select name="institution_id">`:

```html
<select name="institution_id" x-model="student.institutionId" ...>
    <option value="">{{ __('Select your university') }}</option>
    <template x-for="inst in institutions" :key="inst.id">
        <option :value="inst.id" x-text="inst.name" :selected="String(inst.id) === String(student.institutionId)"></option>
    </template>
</select>
```

(Alternatively render `@foreach ($institutions as $institution)` server-side options — preferred for no-JS progressive enhancement.)

**Prefer server-rendered options:**

```blade
<select name="institution_id" x-model="student.institutionId" ...>
    <option value="">{{ __('Select your university') }}</option>
    @foreach ($institutions as $institution)
        <option value="{{ $institution['id'] }}" @selected(old('institution_id') == $institution['id'])>
            {{ $institution['name'] }}
        </option>
    @endforeach
</select>
```

Update `fillSample('student')` to set `institutionId` from `institutions[0]?.id`, `emailLocal` to `alex.mercer`, and a sample `student.id`.

Ensure student submit button enabled when `role === 'student'` (employer may already be enabled in current code — leave employer behaviour as-is from latest code; do not re-disable employer if currently working).

- [ ] **Step 4: Run GET + Auth student tests**

Run: `php artisan test --filter=StudentRegisterInstituteTest`  
Expected: PASS

- [ ] **Step 5: Pint; no commit unless asked**

---

### Task 3: Responsive layout + Employer/Institute visual alignment

**Files:**
- Modify: `resources/views/livewire/auth/register.blade.php`
- Modify: `resources/views/components/layouts/guest.blade.php` only if width overflow originates there

- [ ] **Step 1: Fix outer width**

Replace brittle wrapper classes like  
`w-[calc(100%+2rem)] sm:w-full -mx-4 sm:mx-0`  
with a stable full-width card:

```html
<div class="w-full max-w-lg mx-auto space-y-5" x-data="{ ... }">
```

(Adjust `max-w-lg` / `max-w-xl` to match guest column; avoid negative margins.)

- [ ] **Step 2: Responsive grids**

- Mobile: all fields `grid-cols-1`  
- `sm:`: name + student_id on one row; institute full width; email group full width  
- Shared password + consent full width  
- Role tabs: keep 3 columns but allow wrapping text (`text-[10px] sm:text-xs`, `leading-tight`) so labels don’t overflow on narrow phones  

- [ ] **Step 3: Employer / Institute panels**

Apply the same label/input/gap classes as the student tab (no behaviour change). Institute tab still `preventDefault` on submit if that remains product behaviour; employer continues to post `role=employer` fields.

- [ ] **Step 4: Manual spot-check** (or browser): `/register` at ~375px and desktop — no horizontal scroll; domain suffix visible.

- [ ] **Step 5: Re-run** `php artisan test tests/Feature/Auth` — Expected: PASS. Pint. No commit unless asked.

---

### Task 4: Onboarding prefill + context docs

**Files:**
- Modify or extend: `tests/Feature/Student/OnboardingGateTest.php` (or new `RegisterThenOnboardTest.php`)
- Modify: `docs/CURSOR_CONTEXT.md` (auth/register maturity note)
- Modify: spec status line to Implemented when done

- [ ] **Step 1: Test prefilled student_id**

```php
public function test_onboarding_prefills_student_id_from_registration(): void
{
    [$institution] = /* same helper or inline factory */;
    $this->post(route('register.store'), [/* valid payload */]);
    $user = User::query()->where('email', 'alex.mercer@nup.ac.cy')->first();
    $user->forceFill(['email_verified_at' => now()])->save();

    $this->actingAs($user)
        ->get(route('student.onboarding'))
        ->assertOk()
        ->assertSee('STU-2026-1001');
}
```

(If Livewire doesn’t echo the value as HTML text, assert via Livewire test: `Livewire::actingAs($user)->test(Onboarding::class)->assertSet('student_id', 'STU-2026-1001')`.)

Preferred Livewire assertion:

```php
use App\Livewire\Student\Onboarding;
use Livewire\Livewire;

Livewire::actingAs($user)
    ->test(Onboarding::class)
    ->assertSet('student_id', 'STU-2026-1001');
```

- [ ] **Step 2: Confirm Onboarding `mount`/load already sets `$this->student_id` from profile** (it does today). Only fix if the test fails (e.g. profile relation missing institution).

- [ ] **Step 3: Update `docs/CURSOR_CONTEXT.md`**

Under Auth & account / registration: note Student register uses institute select + locked domain email group; persists `institution_id` + early `student_id` profile row.

- [ ] **Step 4: Full verification**

Run: `php artisan test tests/Feature/Auth`  
Run: `php artisan test --filter=Onboarding` (or the new test file)  
Run: `vendor/bin/pint --dirty`  
Expected: all PASS  

- [ ] **Step 5: Stop for review. Do not commit unless asked.**

---

## Spec coverage checklist

| Spec item | Task |
|---|---|
| Field order name → institute → student ID → email group → passwords | 2 |
| Persist `users.institution_id` + early profile `student_id` | 1 |
| Compose email from local + institute domain; ignore client host | 1 |
| Exactly one active domain; exclude others from list | 1, 2 |
| Unique student_id + enumeration-safe email | 1 |
| Remove academic/work fields from register | 2 |
| Responsive layout; employer/institute restyle | 3 |
| Onboarding prefill editable student_id | 4 |
| Tests listed in spec | 1–4 |
| No commit unless asked | all |

## Success criteria

- Register creates student tied to institute with composed `@domain` email and early profile student ID  
- Domain suffix locked in UI; server authoritative  
- Form usable on mobile and desktop  
- Existing Auth suite green
