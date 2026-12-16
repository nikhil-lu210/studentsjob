# Institute Self-Registration — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Enable Institute tab registration: unique student email domain, Career Office email as local-part + locked `@domain`, create inactive institution + domain + `institute` user pending Super Admin activation.

**Architecture:** Extend Fortify `CreateNewUser` with `createInstitute()`. Domain normalized via `UniversityEmailGate::assertApprovingDomainAllowed`; uniqueness on `institution_email_domains.domain`. Compose email from `email_local` + domain. Persist institution/domain with `is_active = false`. Blade: email group UI, enable institute submit, `x-if` field isolation, pending banner on institute overview.

**Tech Stack:** Laravel 13, Fortify, Blade, Alpine, PHPUnit, Pint

## Global Constraints

- Do **not** commit unless the user explicitly asks
- Spec: `docs/superpowers/specs/2026-12-11-institute-self-registration-design.md`
- Pending = `institutions.is_active = false` and `institution_email_domains.is_active = false`
- Domain unique globally; friendly error if taken (no institution name leak)
- Free-mail / public-suffix domains rejected via existing approving-domain rules
- Exactly one domain at signup
- Student and employer register paths must keep passing
- Email verification still required
- Run Auth (+ institute overview if touched) tests and `vendor/bin/pint --dirty` before claiming done

## File map

| File | Responsibility |
|---|---|
| `app/Actions/Fortify/CreateNewUser.php` | `createInstitute()` path |
| `app/Models/Institution.php` | Optional slug helper if needed |
| `app/Models/InstitutionEmailDomain.php` | Uniqueness already on `domain` |
| `resources/views/livewire/auth/register.blade.php` | Institute fields, email group, enable submit |
| `resources/views/livewire/institute/overview.blade.php` | Pending-activation banner |
| `app/Livewire/Institute/Overview.php` | Pass `institution` / `isPendingActivation` |
| `tests/Feature/Auth/InstituteRegistrationTest.php` | New coverage |
| `docs/CURSOR_CONTEXT.md` | Mark institute register as Real (pending activation) |

---

### Task 1: CreateNewUser institute path + tests

**Files:**
- Modify: `app/Actions/Fortify/CreateNewUser.php`
- Create: `tests/Feature/Auth/InstituteRegistrationTest.php`

**Interfaces:**
- Consumes: `UniversityEmailGate::assertApprovingDomainAllowed()`, `normalize()` / email normalize pattern from student path, `PlainTextSanitizer`
- Produces: `createInstitute(array $input): User` creating inactive institution + domain + institute user

- [ ] **Step 1: Write failing tests** in `tests/Feature/Auth/InstituteRegistrationTest.php`:

```php
<?php

namespace Tests\Feature\Auth;

use App\Models\Institution;
use App\Models\InstitutionEmailDomain;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Features;
use Tests\TestCase;

class InstituteRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->skipUnlessFortifyHas(Features::registration());
    }

    protected function validPayload(array $overrides = []): array
    {
        return array_merge([
            'role' => 'institute',
            'name' => 'Dr. Elena Vance',
            'institution_name' => 'Neapolis University Pafos',
            'domain' => 'nup.ac.cy',
            'email_local' => 'career',
            'password' => 'VerifiedPass2026!',
            'password_confirmation' => 'VerifiedPass2026!',
        ], $overrides);
    }

    public function test_institute_can_register_with_unique_domain_and_grouped_email(): void
    {
        $response = $this->post(route('register.store'), $this->validPayload());

        $response->assertSessionHasNoErrors();
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'career@nup.ac.cy')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('institute'));

        $institution = Institution::query()->where('name', 'Neapolis University Pafos')->first();
        $this->assertNotNull($institution);
        $this->assertFalse($institution->is_active);
        $this->assertSame($institution->id, $user->institution_id);
        $this->assertSame('career@nup.ac.cy', $institution->support_email);

        $this->assertDatabaseHas('institution_email_domains', [
            'institution_id' => $institution->id,
            'domain' => 'nup.ac.cy',
            'is_active' => false,
        ]);

        $this->assertSame(0, Institution::query()->registrableForSignup()->whereKey($institution->id)->count());
    }

    public function test_institute_register_rejects_duplicate_domain(): void
    {
        $existing = Institution::factory()->create(['is_active' => true]);
        InstitutionEmailDomain::factory()->create([
            'institution_id' => $existing->id,
            'domain' => 'nup.ac.cy',
            'is_active' => true,
        ]);

        $response = $this->from(route('register'))->post(
            route('register.store'),
            $this->validPayload(),
        );

        $response->assertSessionHasErrors('domain');
        $this->assertGuest();
    }

    public function test_institute_register_ignores_client_email_host(): void
    {
        $response = $this->post(route('register.store'), $this->validPayload([
            'email' => 'career@gmail.com',
            'email_local' => 'career',
            'domain' => 'nup.ac.cy',
        ]));

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', ['email' => 'career@nup.ac.cy']);
    }

    public function test_institute_register_rejects_free_mail_domain(): void
    {
        $response = $this->from(route('register'))->post(
            route('register.store'),
            $this->validPayload(['domain' => 'gmail.com', 'email_local' => 'career']),
        );

        $response->assertSessionHasErrors('domain');
        $this->assertGuest();
    }

    public function test_activating_institution_and_domain_makes_it_registrable_for_students(): void
    {
        $this->post(route('register.store'), $this->validPayload());
        $institution = Institution::query()->where('name', 'Neapolis University Pafos')->firstOrFail();

        $this->assertSame(0, Institution::query()->registrableForSignup()->whereKey($institution->id)->count());

        $institution->update(['is_active' => true]);
        $institution->emailDomains()->update(['is_active' => true]);

        $this->assertSame(1, Institution::query()->registrableForSignup()->whereKey($institution->id)->count());
    }
}
```

- [ ] **Step 2: Run** `php artisan test --filter=InstituteRegistrationTest` — expect FAIL

- [ ] **Step 3: Implement `createInstitute` in CreateNewUser**

In `create()`:

```php
if ($role === Role::Institute->value) {
    return $this->createInstitute($input);
}
```

`createInstitute` sketch:

1. Sanitize `institution_name`, representative `name`.
2. Normalize `email_local` (reuse student `normalizeEmailLocal`).
3. `$domain = $this->universityEmailGate->assertApprovingDomainAllowed((string) ($input['domain'] ?? ''));` — catch ValidationException / rethrow on `domain`.
4. If `InstitutionEmailDomain::query()->where('domain', $domain)->exists()` → error on `domain`: `__('That university email domain is already registered. Contact support if you need access.')`
5. Compose `$email = $emailLocal.'@'.$domain`; run rate limits; check user email uniqueness with enumeration-safe default message.
6. Validate password + required fields.
7. Transaction:
   - Unique slug: `Str::slug($institutionName)` + suffix if taken
   - `Institution::create([..., 'is_active' => false, 'support_email' => $email, 'support_label' => config('registration.support_label')])`
   - `InstitutionEmailDomain::create([..., 'is_active' => false])`
   - `User::create([name, email, password, institution_id])` + assign `institute` role

Posted field names: `institution_name`, `domain`, `email_local`, `name`, `password`, `role=institute`.

- [ ] **Step 4: Tests PASS** + pint. No commit unless asked.

---

### Task 2: Register Blade — institute UI + submit enable

**Files:**
- Modify: `resources/views/livewire/auth/register.blade.php`

- [ ] **Step 1: Alpine state** — ensure `institute` has `officialName`, `adminName`, `domain`, `emailLocal` (not full email). Update `resolvedEmail()` for institute: `local@domain`. Update `fillSample('institute')` accordingly. Remove `x-on:submit` preventDefault for institute.

- [ ] **Step 2: Institute panel** — wrap in `<template x-if="role === 'institute'">`. Fields full-width:
  - `institution_name` ← officialName  
  - `name` ← adminName  
  - `domain` input (host only; strip leading `@`)  
  - Email group: `email_local` + `@` + `institute.domain` (or `…` if empty)  
  Hidden/composed email via existing hidden `email` binding.

- [ ] **Step 3: Submit button** — enable for `student` **or** `institute` (employer stays as today: still disabled if currently student-only for employer UI, OR enable employer if already working via direct POST — check current CreateNewUser; employer path exists — enable employer submit too if fields post correctly, otherwise only unlock institute):

```js
x-bind:disabled="!['student','institute'].includes(role)"
```

Update button label via `submitLabel()` for institute. Replace footer note so only employer (if still locked) shows staff message.

- [ ] **Step 4: Fix named-input collisions** — student `x-if`, institute `x-if`, employer `x-show`/`x-if`; non-active roles must not POST overlapping `name` / `email_local` / `domain`.

- [ ] **Step 5: Manual / feature** — GET register shows institute fields; POST institute succeeds. Re-run `InstituteRegistrationTest` + `StudentRegisterInstituteTest` + employer registration test if present.

- [ ] **Step 6: Pint; no commit unless asked.**

---

### Task 3: Institute overview pending banner + docs

**Files:**
- Modify: `app/Livewire/Institute/Overview.php`
- Modify: `resources/views/livewire/institute/overview.blade.php` (or shared portal banner partial)
- Modify: `docs/CURSOR_CONTEXT.md`
- Modify: spec status → Implemented when done

- [x] **Step 1:** In Overview, load `$this->user->institution`; compute `$pendingActivation = $institution && (! $institution->is_active || ! $institution->emailDomains()->where('is_active', true)->exists())`.

- [x] **Step 2:** Banner copy (everyday words): institution registered; waiting for Super Admin to activate; students cannot use the domain yet.

- [x] **Step 3:** Feature test (optional light): acting as institute user with inactive institution, GET `institute.overview`, `assertSee` waiting/activation wording.

- [x] **Step 4:** Update CURSOR_CONTEXT register row: institute self-register Real (pending `is_active`).

- [x] **Step 5:** `php artisan test tests/Feature/Auth` (+ overview test); pint; **stop for review; do not commit unless asked.**

---

## Spec coverage checklist

| Spec item | Task |
|---|---|
| Unique domain | 1 |
| Email group local@domain | 1, 2 |
| Inactive until Admin activates | 1, 3 |
| Institute role + institution_id | 1 |
| Enable institute submit / UI | 2 |
| Pending banner | 3 |
| Student/employer paths intact | 1–2 |
| Tests | 1–3 |

## Success criteria

- Institute self-registers with unique domain and grouped Career Office email  
- Domain reserved but not student-usable until Admin activates institution + domain  
- Auth suite green
