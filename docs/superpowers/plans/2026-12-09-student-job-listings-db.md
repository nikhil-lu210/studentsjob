# Student Job Listings from Database — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Move student Jobs list, Overview recommendations and job detail off `DemoCatalog` onto published `job_listings` rows with DB-backed sectors, Hashids on primary key, and honest apply UX until applications are real.

**Architecture:** `Sector` + `JobListing` models; `JobListing::scopePublished()` encodes one published rule; `JobIdEncoder` encodes/decodes listing ids; Livewire student pages query Eloquent with pagination; `ApplyToJob` resolves the listing and enforces published + eligible + Gate without claiming a successful application.

**Tech Stack:** Laravel 13, Livewire 4, PHPUnit, vinkla/hashids, portal Blade components.

**Spec:** `docs/superpowers/specs/2026-12-09-student-job-listings-db-design.md`

## Global Constraints

- Do **not** commit unless the user explicitly asks
- Do **not** build employer posting or rewrite Applications page (minimal `ApplyToJob` call-site fix only)
- Leave Employer / Institute / Admin demo screens on `DemoCatalog`
- Browse ≠ apply; document rules stay in `config/student_documents.php`
- Job URLs only via `JobIdEncoder` (never raw ids in the path)
- No passport/residence numbers in logs
- Synthetic data only; **JobListingSeeder** refuses production; **SectorSeeder** may run (idempotent)
- Both seeders safe to run twice (updateOrCreate / keyed scenarios)
- No stored `pay_display`; pay text from numerics + `pay_period`; unpaid has no figures
- Applications live behind `config('student_applications.live')` default **false**; test both states
- Detail page locks listing id from mount; `apply` only on JobShow
- Inactive sector: still show **already published** listings (stable catalogue); always `with('sector')`
- Reset list to page 1 when filter changes
- Fix clock with `Carbon::setTestNow` in published-date tests
- Run Student job tests + `vendor/bin/pint --dirty` on touched PHP before claiming done
- **Pause for user review after Task 3 and after Task 5**

## File map

| File | Responsibility |
|---|---|
| `database/migrations/*_create_sectors_table.php` | Sector list |
| `database/migrations/*_create_job_listings_table.php` | Listings + indexes + FK to sectors |
| `app/Models/Sector.php` | Sector model |
| `app/Models/JobListing.php` | Listing model, casts, `published()` scope, pay formatter |
| `app/Enums/EmploymentType.php` | `part_time`, `full_time`, `internship` |
| `app/Support/Jobs/JobIdEncoder.php` | Hashids encode/decode id; find published |
| `app/Support/Jobs/JobPayFormatter.php` (or model method) | Build pay text from numerics / Unpaid |
| `app/Actions/Student/ApplyToJob.php` | Resolve listing; published + eligible + Gate; no fake success |
| `app/Livewire/Student/Jobs.php` + `jobs.blade.php` | Paginated DB list + filters |
| `app/Livewire/Student/Overview.php` + `overview.blade.php` | Recommended published eligible |
| `app/Livewire/Student/JobShow.php` + `job-show.blade.php` | Detail; no submit / not-live message |
| `database/factories/JobListingFactory.php`, `SectorFactory.php` | Tests |
| `database/seeders/SectorSeeder.php`, `JobListingSeeder.php` | Synthetic data + production guard |
| `database/seeders/DatabaseSeeder.php` | Call sector + listing seeders in local/testing |
| `tests/Feature/Student/JobListingPublishedScopeTest.php` | All published flag/date combos |
| `tests/Feature/Student/JobListingsBrowseTest.php` | List/Overview/filters/pagination/escape |
| `tests/Feature/Student/JobShowTest.php` | Update for DB + 404 parity + apply |
| `tests/Feature/Student/ApplyAuthorizationTest.php` | ApplyToJob listing checks |

---

### Task 1: Sectors + JobListing schema, enums, published scope, pay formatter

**Files:**
- Create migrations, models, `EmploymentType` enum, factory stubs, pay helper
- Test: `tests/Feature/Student/JobListingPublishedScopeTest.php`

**Produces:**
- `JobListing::scopePublished($query)` implementing: `is_published = true AND published_at IS NOT NULL AND published_at <= now()`
- `JobListing::payLabel(): string` — unpaid → `Unpaid` or `Unpaid internship`; paid → format from `pay_min`/`pay_max`/`currency`
- Column `scheduled_hours_per_week` (never named as a legal cap)

- [ ] **Step 1: Write failing published-scope tests** covering every combination:

| `is_published` | `published_at` | Expected in `published()` |
|---|---|---|
| true | past | yes |
| true | now (or −1 second) | yes |
| true | future | no |
| true | null | no |
| false | past | no |
| false | future | no |
| false | null | no |

Also assert unpaid pay label and paid label built from numerics (e.g. min=8 max=10 currency EUR → contains `8` and `10` and euro styling consistent with formatter).

- [ ] **Step 2: Run** `php artisan test --filter=JobListingPublishedScopeTest` — expect FAIL (no table/model).

- [ ] **Step 3: Migrate + implement**

`sectors`: `id`, `slug` unique, `name`, `is_active`, `sort_order`, timestamps.

`job_listings`: columns per spec; `sector_id` FK; indexes on `(is_published, published_at)`, `sector_id`, `employment_type`, `sponsorship_offered`, `is_recommended`, `is_student_eligible`.

```php
public function scopePublished(Builder $query): Builder
{
    return $query
        ->where('is_published', true)
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now());
}
```

Pay: single formatter used by UI; if `pay_display` column kept, factory/seeder set it equal to formatter output and test equality for paid rows.

- [ ] **Step 4: Re-run published/pay tests — PASS.** Pint dirty files. **Do not commit.**

---

### Task 2: JobIdEncoder on listing id + findPublished

**Files:**
- Modify: `app/Support/Jobs/JobIdEncoder.php`
- Test: extend JobShow or dedicated encoder tests in `JobListingsBrowseTest` / `JobShowTest`

**Produces:**
- `encode(int $id): string`
- `decode(string $hash): ?int`
- `findPublished(string $hash): ?JobListing` — decode then `JobListing::query()->published()->find($id)`

- [ ] **Step 1: Failing tests** — encode/decode round-trip; `findPublished` returns model for published past; null for bad hash; null for unpublished (flag false or future date).

- [ ] **Step 2: Implement encoder** — remove `JOB-####` / DemoCatalog paths.

- [ ] **Step 3: Tests PASS.** Pint. **Do not commit.**

---

### Task 3: Harden ApplyToJob (resolve listing, no fake success)

**Files:**
- Modify: `app/Actions/Student/ApplyToJob.php`
- Modify: `tests/Feature/Student/ApplyAuthorizationTest.php` (and JobShow apply tests)

**Produces:**
- `apply(User $user, JobListing $listing): void` (prefer model over bare string id)

Behaviour:

1. If not `$listing` published (use same rule / `$listing` must satisfy published query or model method `isCurrentlyPublished()`), throw `AuthorizationException` or `ModelNotFoundException` consistently with “not available”.
2. If `! $listing->is_student_eligible`, authorize fail with clear path.
3. `Gate::forUser($user)->authorize('student-can-apply')`.
4. Applications not live: throw a dedicated exception or `AuthorizationException` with message that applications are not open yet — **never** toast/success “Application submitted.”

- [ ] **Step 1: Failing tests** for unpublished, ineligible, docs pending, and “not live” outcome when docs approved + eligible.

- [ ] **Step 2: Implement action.**

- [ ] **Step 3: Tests PASS.** Pint. **Do not commit.**

---

### Task 4: Seeder with production guard + synthetic listings

**Files:**
- Create: `database/seeders/SectorSeeder.php`, `JobListingSeeder.php`
- Modify: `database/seeders/DatabaseSeeder.php`
- Factories as needed

**Produces:** Active sectors hospitality/retail/food_service; 8–12 listings mixed types (incl. internship), paid/unpaid, sponsorship, eligible/ineligible, recommended; ≥1 unpublished.

```php
// Top of JobListingSeeder / SectorSeeder
if (app()->environment('production')) {
    $this->command?->warn('Refusing to seed job listings in production.');
    return;
}
```

- [ ] **Step 1: Test** (optional unit/feature) that seeder early-returns when `App::detectEnvironment` forced to production, **or** document manual check + feature test that factories create published rows used by browse tests.

- [ ] **Step 2: Implement seeders;** `php artisan migrate:fresh --seed` on local — verify counts.

- [ ] **Step 3: Pint. Do not commit.**

---

### Task 5: Wire Jobs list + Overview to DB (paginated, filters, locked cards)

**Files:**
- Modify: `app/Livewire/Student/Jobs.php`, `resources/views/livewire/student/jobs.blade.php`
- Modify: `app/Livewire/Student/Overview.php`, `resources/views/livewire/student/overview.blade.php`
- Test: `tests/Feature/Student/JobListingsBrowseTest.php`

**Behaviour:**
- Jobs: `JobListing::query()->published()->with('sector')->orderByDesc('published_at')->paginate(10)` (or similar page size).
- Filters: all / part_time / full_time / internship / sponsorship; drop SAVED.
- Eligible → Hashids link; ineligible → locked card copy.
- Overview: published + recommended + eligible; empty state + link to jobs.
- Escape titles/summaries with `{{ }}`.

- [ ] **Step 1: Failing browse tests** — published appears; unpublished absent; filter internship; pagination if > page size; Overview skips ineligible recommended; assertSee escaped when title is `Hi <script>alert(1)</script>` (see raw text / assertDontSee unescaped `<script>` execution form as appropriate for Laravel `assertDontSee` on raw tag if escaped to entities).

- [ ] **Step 2: Implement Livewire + Blade.**

- [ ] **Step 3: Tests PASS.** Pint. **Do not commit.**

---

### Task 6: JobShow from DB + honest apply UX + 404 parity

**Files:**
- Modify: `app/Livewire/Student/JobShow.php`, `resources/views/livewire/student/job-show.blade.php`
- Modify: `tests/Feature/Student/JobShowTest.php`

**Behaviour:**
- `mount`: `findPublished` or abort 404.
- Ineligible published: page OK; locked messaging; no submit.
- Eligible + canApply: **no** submit button; message that applications are not live yet + next step (e.g. keep documents ready / check back).
- Docs blocked: existing documents message.
- If `apply` still exists for abuse testing: call `ApplyToJob` — assert not successful submission copy.

- [ ] **Step 1: Failing tests** — published OK; **unpublished and missing hash both `assertNotFound()`** (same status); HTML escaped on detail; apply Livewire call does not assert success toast “Application submitted.”

- [ ] **Step 2: Implement show page.**

- [ ] **Step 3: Run** `php artisan test --filter=Student` (or at least Job* + Apply* tests) **and** `vendor/bin/pint --dirty`. **Do not commit.**

---

### Task 7: Spec/context tidy (optional, same change-set)

**Files:**
- Modify: `docs/CURSOR_CONTEXT.md` maturity notes for Jobs/Overview/detail → Real/Mixed with DB
- Spec status already Approved

- [ ] Update CURSOR_CONTEXT job pages section to mention `job_listings` + sectors.
- [ ] **Do not commit** unless user asks.

---

## Spec coverage checklist

| Spec requirement | Task |
|---|---|
| `sectors` table + FK | 1, 4 |
| Rich listing columns + `scheduled_hours_per_week` | 1 |
| Published rule + all flag/date combos | 1 |
| Pay from numerics / unpaid label | 1, 5–6 |
| Hashids on id | 2, 5–6 |
| ApplyToJob resolves + published + eligible + no fake success | 3, 6 |
| Production seeder guard | 4 |
| Paginated indexed list + filters incl. internship | 5 |
| Locked ineligible cards; Overview eligible recommended | 5 |
| Same 404 unpublished vs missing | 6 |
| HTML escaped | 5, 6 |
| No employer posting / Applications rewrite | all (out of scope) |
| No commit unless asked | all |

## Execution

After the user says to build: prefer **inline execution** in this session (small steps, pause on failures) unless they ask for subagent-driven.
