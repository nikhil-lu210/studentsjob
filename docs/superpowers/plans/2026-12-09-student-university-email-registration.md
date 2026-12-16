# Student University Email Registration — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Allow self-registration only for students with an approved, active university email domain, with enumeration-safe messaging, Filament Super Admin management, and the same gate on profile email change.

**Architecture:** Real `institutions` + `institution_email_domains` tables; a shared `UniversityEmailGate` (normalize + exact-host approve/reject + rejection message); Fortify `CreateNewUser` + student profile email rules call the gate; Filament `/staff` CRUD for Super Admin; registration throttle 5/min/IP.

**Tech Stack:** Laravel 13, Fortify, Livewire 4 (register Blade + settings Profile), Filament staff panel, PHPUnit, Pint.

**Spec:** `docs/superpowers/specs/2026-12-09-student-university-email-registration-design.md`

## Global Constraints

- Do **not** commit unless the user explicitly asks
- Do **not** hard-code NUP (or any university) in app logic — synthetic names only in seeders/tests
- Admin / Institute Livewire portals stay on `DemoCatalog` (no dual write)
- Self-registration remains **student** role only; employer/institute tabs do not create accounts
- Email verification stays mandatory; existing accounts are not migrated or forced
- Alumni path out of scope (note only)
- Exact host match only (no subdomain include)
- Never list approved domains in UI or errors
- Identical default rejection message for unapproved domain and already-registered email
- Inactive known domain/institution may use that institution’s support contact; otherwise app-wide config contact
- Registration rate limit: **5 attempts per minute per IP**
- Run Auth + Student registration/profile tests + `vendor/bin/pint --dirty` before claiming done
- **Pause for user review after Task 3 and after Task 5**

## File map

| File | Responsibility |
|---|---|
| `database/migrations/*_create_institutions_table.php` | Institutions |
| `database/migrations/*_create_institution_email_domains_table.php` | Domains FK + unique `domain` |
| `app/Models/Institution.php` | Institution model + domains relation |
| `app/Models/InstitutionEmailDomain.php` | Domain model + institution relation |
| `config/registration.php` | App-wide support email/label; gate message keys |
| `.env.example` | `REGISTRATION_SUPPORT_EMAIL` (and optional label) |
| `app/Support/Auth/UniversityEmailGate.php` | Normalize, lookup, approved?, rejection message |
| `app/Actions/Fortify/CreateNewUser.php` | Domain gate + enumeration-safe unique failure |
| `app/Concerns/ProfileValidationRules.php` | Shared email rules / gate for students |
| `app/Livewire/Settings/Profile.php` | Student email change uses gate |
| `app/Providers/FortifyServiceProvider.php` | `RateLimiter::for('register')` |
| `config/fortify.php` | Wire register limiter if needed via route middleware |
| Fortify register route middleware **or** `AppServiceProvider` / provider boot | Attach `throttle:register` to `register.store` |
| `resources/views/livewire/auth/register.blade.php` | Email first on Student tab; tabs kept; only student posts |
| `database/factories/InstitutionFactory.php`, `InstitutionEmailDomainFactory.php` | Tests |
| `database/seeders/InstitutionSeeder.php` | Idempotent synthetic institutions/domains; production-safe |
| `database/seeders/DatabaseSeeder.php` | Call institution seeder locally |
| `app/Filament/Resources/Institutions/*` | Super Admin CRUD institutions + domains |
| `tests/Feature/Auth/UniversityEmailRegistrationTest.php` | Gate + register messaging + throttle + edges |
| `tests/Feature/Auth/RegistrationTest.php` | Update for approved domain requirement |
| `tests/Feature/Student/ProfileEmailDomainTest.php` (or Settings) | Profile email change gate |
| `docs/CURSOR_CONTEXT.md` | Note domain gating as Real |

---

### Task 1: Schema, models, config, UniversityEmailGate

**Files:**
- Create migrations, models, factories, `config/registration.php`, `UniversityEmailGate`
- Test: `tests/Feature/Auth/UniversityEmailRegistrationTest.php` (gate unit-style cases first)

**Produces:**
- `UniversityEmailGate::normalize(string $email): ?string` — trim, lowercase, strip one trailing `.` on host, IDN→ASCII; `null` if unusable
- `UniversityEmailGate::evaluate(string $email): UniversityEmailEvaluation` (or array) with:
  - `approved: bool`
  - `normalizedEmail: ?string`
  - `message: string` (always safe to show; never lists domains)
- Approved iff active domain row + active institution + exact host match
- Inactive known host → message uses institution support when set; else app-wide
- Unknown / unusable / lookalike failure → app-wide message (same constant as “already registered” default path)

**Config shape (`config/registration.php`):**

```php
return [
    'support_email' => env('REGISTRATION_SUPPORT_EMAIL', 'careers@example.edu'),
    'support_label' => env('REGISTRATION_SUPPORT_LABEL', 'the careers office'),
    'rejection_message' => 'Use your university student email address to create an account. If you need help, contact :label at :email.',
];
```

Message builder replaces `:label` / `:email`. Keep a public constant or method `defaultRejectionMessage()` used by register uniqueness failures.

- [ ] **Step 1: Write failing gate tests** for: capitals; spaces; trailing dot; `approved.example.com.evil.com`; plus-addressing allowed; unicode lookalike rejected with default message; active exact host approved; inactive domain → institution contact when configured.

- [ ] **Step 2: Run** `php artisan test --filter=UniversityEmail`  
  Expected: FAIL (missing classes)

- [ ] **Step 3: Migrations + models + factories + config + gate implementation**

- [ ] **Step 4: Run gate tests** — Expected: PASS

- [ ] **Step 5: Pint dirty** — no commit unless user asks

---

### Task 2: CreateNewUser + registration throttle + register view

**Files:**
- Modify: `app/Actions/Fortify/CreateNewUser.php`
- Modify: `app/Providers/FortifyServiceProvider.php` (register limiter)
- Attach throttle to Fortify register POST (prefer `Fortify::ignoreRoutes()` alternative **or** `RateLimiter::for('register')` + middleware on the named route via `Route::middleware` in provider boot using `Router` / `Fortify` customize — implement the cleanest Laravel 13 approach: define limiter `register` as `Limit::perMinute(5)->by($request->ip())` and ensure `register.store` uses `throttle:register`)
- Modify: `resources/views/livewire/auth/register.blade.php` — Student tab: email field first; form posts only student fields; employer/institute tabs do not submit a working registration (disable submit or no action)
- Modify: `tests/Feature/Auth/RegistrationTest.php` — use approved seeded/factory domain
- Extend: `UniversityEmailRegistrationTest` for HTTP register flows

**Behaviour in `CreateNewUser`:**
1. Normalize/evaluate email via gate
2. If not approved → `ValidationException` on `email` with gate message
3. If approved → validate name/password as today
4. If unique email fails → same **default** rejection message as unknown domain (not “has already been taken”)
5. Create user + assign `student` only

- [ ] **Step 1: Failing tests** — register rejected for bad domain; identical message for existing user vs bad domain; plus-address succeeds; throttle after 5 posts/IP returns 429; employer tab does not create user

- [ ] **Step 2: Implement CreateNewUser + throttle + view**

- [ ] **Step 3: Run** `php artisan test tests/Feature/Auth` — Expected: PASS

- [ ] **Step 4: Pint** — pause checkpoint optional

---

### Task 3: Seeder + wire DatabaseSeeder

**Files:**
- Create: `database/seeders/InstitutionSeeder.php`
- Modify: `database/seeders/DatabaseSeeder.php`
- Test: seeder idempotency + production guard (skip fake universities in production, same spirit as JobListingSeeder)

**Seed content (synthetic, not hard-coded in app logic):**
- One active institution with ≥1 active domain (tests/demo register)
- One inactive domain and/or inactive institution with support contact (message tests)

- [ ] **Step 1: Failing seeder test**

- [ ] **Step 2: Implement seeder + DatabaseSeeder call**

- [ ] **Step 3: Tests PASS**

**Pause for user review after Task 3**

---

### Task 4: Profile email change gate (students)

**Files:**
- Modify: `app/Concerns/ProfileValidationRules.php` and/or `app/Livewire/Settings/Profile.php`
- Test: student changing to unapproved domain gets friendly message; approved domain works; non-student out of scope (skip or leave unchanged)

Apply gate when authenticating user has `student` role (or always for this settings page if only students use it — prefer role check).

- [ ] **Step 1: Failing profile test**

- [ ] **Step 2: Implement**

- [ ] **Step 3: Tests PASS**

---

### Task 5: Filament Super Admin institutions + domains

**Files:**
- Create Filament resources under `app/Filament/Resources/Institutions/`
- Restrict resource `canAccess` / `shouldRegisterNavigation` to `superadmin`
- Institute role keeps document review only
- Domains: manage as relation manager or separate resource with institution select; toggles for `is_active`; normalize domain on save via gate normalizer (host only)

- [ ] **Step 1: Feature test** — superadmin can create institution + domain; institute role cannot access resource (403 or hidden)

- [ ] **Step 2: Implement Filament UI**

- [ ] **Step 3: Tests PASS + Pint**

**Pause for user review after Task 5**

---

### Task 6: CURSOR_CONTEXT + Auth suite polish

**Files:**
- Modify: `docs/CURSOR_CONTEXT.md` — registration domain gating Real; Filament institutions; note alumni still open
- Ensure `RegistrationTest` and gate tests green together

- [ ] **Step 1: Update CURSOR_CONTEXT**

- [ ] **Step 2: Run** `php artisan test tests/Feature/Auth` and any new Student profile email test + `vendor/bin/pint --dirty`

- [ ] **Step 3: Stop for browser review** — do not commit unless asked

---

## Spec coverage checklist

| Spec item | Task |
|---|---|
| Institutions + domains tables | 1, 3 |
| Exact host; normalize; IDN; plus-addressing | 1, 2 |
| CreateNewUser gate + identical messages | 2 |
| Throttle 5/min/IP | 2 |
| Register UI email first; tabs kept; student only | 2 |
| Seeder synthetic + production-safe | 3 |
| Profile email change | 4 |
| Filament Super Admin management | 5 |
| CURSOR_CONTEXT | 6 |
| Alumni / Admin demo / subdomain include | Out of scope |

## Success criteria

- Students can register only with approved active domains
- Bad domain and existing email share default message
- Super Admin manages institutions/domains in `/staff`
- Profile email change uses the same gate
- Throttle enforced; verify-email unchanged; no NUP hard-coding in logic
