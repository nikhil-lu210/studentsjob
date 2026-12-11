# Institution Single Domain Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Store one email domain on `institutions.domain`, drop `institution_email_domains`, and cascade user email rewrites when Super Admin changes the domain.

**Architecture:** Data migration backfills `institutions.domain` then drops the child table. `UniversityEmailGate` and registration resolve domain from `Institution`. `UpdateInstitutionDomain` performs validated domain change + email rewrite in one transaction. Career Office Domains settings UI is removed.

**Tech Stack:** Laravel 12, Livewire, Filament, PHPUnit, Spatie activity log

## Global Constraints

- One domain per institute forever; Career Office cannot edit it
- Super Admin may update domain; rewrite all institute users whose email ends with `@old-domain`
- Collision on rewritten email → abort entire update
- Pending = `institutions.is_active = false` only
- Do not commit unless explicitly asked

## File map

| File | Role |
|---|---|
| `database/migrations/*_move_domain_onto_institutions.php` | Add `domain`, backfill, drop child table |
| `app/Models/Institution.php` | `domain` fillable; remove `emailDomains`; simplify scopes |
| `app/Support/Auth/UniversityEmailGate.php` | Lookup by `institutions.domain` |
| `app/Actions/Institution/UpdateInstitutionDomain.php` | Domain change + email cascade |
| `app/Actions/Fortify/CreateNewUser.php` | Write/read `institutions.domain` |
| Filament Institution form/edit | Domain field; hook update action |
| Remove Domains Livewire/route/nav/relation manager/model/factory |

---

### Task 1: Migration + Institution model

**Files:**
- Create: `database/migrations/2026_12_11_140000_move_domain_onto_institutions.php`
- Modify: `app/Models/Institution.php`
- Modify: `database/factories/InstitutionFactory.php`
- Delete after cutover: model/factory usage of `InstitutionEmailDomain` (deletion in Task 5)

- [ ] **Step 1: Write migration**

```php
public function up(): void
{
    Schema::table('institutions', function (Blueprint $table) {
        $table->string('domain')->nullable()->after('slug');
    });

    $rows = DB::table('institution_email_domains')
        ->orderByDesc('is_active')
        ->orderBy('id')
        ->get();

    $seen = [];
    foreach ($rows as $row) {
        if (isset($seen[$row->institution_id])) {
            continue;
        }
        $seen[$row->institution_id] = true;
        DB::table('institutions')->where('id', $row->institution_id)->update([
            'domain' => $row->domain,
        ]);
    }

    Schema::table('institutions', function (Blueprint $table) {
        $table->unique('domain');
    });

    Schema::dropIfExists('institution_email_domains');
}
```

- [ ] **Step 2: Update Institution model**

- Add `domain` to `$fillable`
- Remove `emailDomains()`
- `scopeRegistrableForSignup`: `where('is_active', true)->whereNotNull('domain')->where('domain', '!=', '')`
- Replace `singleActiveDomain()` with returning `$this->domain` (keep method name temporarily for fewer call-site churns, or use `$institution->domain` everywhere)

- [ ] **Step 3: Factory** — default `domain` => unique fake domain host (e.g. `Str::lower(fake()->unique()->domainName())`)

- [ ] **Step 4: Run migrate** — `php artisan migrate`

---

### Task 2: UniversityEmailGate + registration

**Files:**
- Modify: `app/Support/Auth/UniversityEmailGate.php`
- Modify: `app/Actions/Fortify/CreateNewUser.php`
- Modify: tests under `tests/Feature/Auth/*` that seed domains

- [ ] **Step 1: Gate `evaluate()`** — find `Institution::query()->where('domain', $host)->first()`; approve if `is_active`; else support-message reject

- [ ] **Step 2: `createInstitute`** — uniqueness on `Institution::where('domain', $domain)`; create institution with `'domain' => $domain`; remove `InstitutionEmailDomain::create`

- [ ] **Step 3: `createStudent`** — load active institution with non-empty domain; use `$institution->domain`

- [ ] **Step 4: Update tests** — set `domain` on Institution factory; remove `InstitutionEmailDomain::factory()`; assert `institutions.domain`; pending banner only needs inactive institution

- [ ] **Step 5: Run** `php artisan test --filter="InstituteRegistration|StudentRegister|UniversityEmail|InstituteOverview|RegistrationTest|RegisterThenOnboard"`

---

### Task 3: `UpdateInstitutionDomain` + Filament

**Files:**
- Create: `app/Actions/Institution/UpdateInstitutionDomain.php`
- Modify: `app/Filament/Resources/Institutions/Schemas/InstitutionForm.php`
- Modify: `app/Filament/Resources/Institutions/Pages/EditInstitution.php`
- Modify: `app/Filament/Resources/Institutions/InstitutionResource.php` (remove relation manager)
- Modify: Filament infolist/table if domain should display
- Test: `tests/Feature/Auth/InstitutionFilamentAccessTest.php` (+ new cascade test)

**`UpdateInstitutionDomain` signature:**

```php
public function __invoke(Institution $institution, string $newDomain): int
// returns count of emails updated; throws ValidationException on bad domain / uniqueness / email collision
```

Logic:
1. `$new = $gate->assertApprovingDomainAllowed($newDomain)`
2. If another institution has same domain → error
3. If `$new === $institution->domain` → return 0
4. Transaction: load users with `institution_id` and email `like`/`whereRaw` ending `@old`; for each build new email; if any target exists on other user → throw; update users; update institution.domain; activity log properties `old_domain`, `new_domain`, `emails_updated`

- [ ] **Step 1: Failing tests** for cascade success + collision abort + Filament edit with domain field (replace relation-manager test)

- [ ] **Step 2: Implement action + Filament** — form `domain` required unique; `EditInstitution::mutateFormDataBeforeSave` or `handleRecordUpdate` calling action when domain changes

- [ ] **Step 3: Pass tests**

---

### Task 4: Remove Career Office Domains UI + seeder

**Files:**
- Delete: `app/Livewire/Institute/Settings/Domains.php`, `resources/views/livewire/institute/settings/domains.blade.php`
- Modify: `routes/web.php`, `app/Support/Navigation/PortalNav.php`, students empty-state
- Modify: `database/seeders/InstitutionSeeder.php`
- Update: related specs (note superseded multi-domain settings)

Seeder: set `domain` on each institution. Legacy college: `is_active => false` with domain set (replaces inactive domain row behaviour for gate messaging).

---

### Task 5: Delete dead code + full test sweep

- Delete: `app/Models/InstitutionEmailDomain.php`, factory, `EmailDomainsRelationManager.php`, original create migration can stay historically but table dropped by new migration
- Grep app/tests for `InstitutionEmailDomain` / `institution_email_domains` / `emailDomains` — zero hits outside `.superpowers` historical diffs and updated specs
- Run: `php artisan test --filter="Institution|Institute|UniversityEmail|Registration|ProfileEmail|RegisterThenOnboard"`

---

## Spec coverage check

| Spec item | Task |
|---|---|
| `institutions.domain` + drop child table | 1 |
| Gate + register paths | 2 |
| Super Admin cascade + collisions | 3 |
| Remove Domains settings | 4 |
| Remove model/relation manager | 5 |
| Pending = is_active only | 2, 4 |
