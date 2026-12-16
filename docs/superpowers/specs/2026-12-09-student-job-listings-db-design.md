# Student job listings from database — Design

**Date:** 2026-12-09  
**Status:** Implemented (pending final review)  
**Approach:** Eloquent `JobListing` (`job_listings` table) + DB-backed `sectors`; Hashids on primary key; seed synthetic published jobs; student Jobs / Overview / detail read DB only (Approach 1)

## Goal

Move student job browsing off `DemoCatalog` onto real database records. Seed a small set of synthetic jobs in hospitality, retail and food service. Jobs list, Overview recommendations and job detail all read published rows. Keep Hashids URLs and the soft unlock (browse ≠ apply). Do **not** build employer posting or rewrite the Applications page.

## Out of scope

- Employer job posting UI or workflow
- Persisted applications / Applications page rewrite (stays demo)
- SAVED jobs filter / save feature
- Compliance engine (legal rules, hour ledger, sector enforcement beyond storing sector FK)
- Rewriting Employer, Institute or Admin demo screens
- Activity log for “viewed job”
- Git commit unless explicitly requested

## Decisions locked with product owner

| Topic | Choice |
|---|---|
| Field richness | Pay min/max + currency, start/end dates, nullable `employer_id` reserved |
| Ineligible jobs (pre-compliance) | **Keep locked cards on list + readable detail** (temporary; see below) |
| Sectors | **Database table** `sectors`, FK from listings — not a PHP/config-only list |
| Employment types | `part_time`, `full_time`, `internship` |
| Unpaid roles | `is_unpaid`; pay UI shows **Unpaid** (see Pay) |
| Hashids | Encode `job_listings.id` |
| List filters | ALL / PART-TIME / FULL-TIME / INTERNSHIP / SPONSORSHIP; no SAVED |
| Overview | Published + `is_recommended` + eligible only |
| Table name | `job_listings` (queue already owns `jobs`) |
| Apply UX (until applications are real) | **No apply submit button**; plain message that applications are not live yet |
| `ApplyToJob` | Must resolve the listing and require published + student-eligible + Gate |
| Role hours column | `scheduled_hours_per_week` (not a legal cap name) |
| Implementation shape | Direct Eloquent in Livewire pages |

### Recommendation: ineligible jobs (accepted)

**Keep locked cards on the list, and allow detail for published-but-ineligible jobs.** Do not 404 them.

- Students can still **read** what the role is; the card and detail say clearly it is not open for student applications right now.
- **404 is only** for missing hashes and **non-published** listings (same 404 either way — no existence leak beyond “not available”).
- Spec marks `is_student_eligible` as a **temporary stand-in**. The compliance engine will replace this flag with real rules and a plain-language reason (e.g. “Over your hours for this week” / “This sector isn’t allowed for your status”).

Hiding + 404 for ineligible would be cleaner later when every visible job is actionable; for the dissertation prototype, locked cards teach that the platform can withhold apply without hiding the market.

## Published rule (single definition)

A listing is **published** (visible to students on list, Overview, and detail) if and only if:

```text
is_published = true
AND published_at IS NOT NULL
AND published_at <= now()
```

Anything else is **not published** → omitted from catalogue queries; detail → **404** (identical to unknown id / bad hash).

**Test every combination** of flag and date (see Testing).

### Open to students (published + not ended)

Student catalogue visibility and apply use one reusable rule: **`openToStudents`** = published **and** not past `ends_on`.

```text
published
AND (ends_on IS NULL OR ends_on >= today in business timezone)
```

Behaviour:

1. **Hide from list and Overview** when ended (same omission as unpublished for browse).
2. **Detail by Hashids → 404** when ended (same status as unpublished / missing — do not reveal that the role “used to exist”).
3. **ApplyToJob** uses the same `isOpenToStudents()` check (ended → not found).
4. A listing **stays open through the whole of its last day** (`ends_on >= today`, date-only, **business timezone** via `config('app.business_timezone')` / `BusinessClock`, default `Asia/Nicosia`). App-wide timezone stays **UTC**.
5. A **future `starts_on` does not hide** the listing from the catalogue.
6. `ends_on = null` means open-ended.
7. Do **not** auto-flip `is_published`; keep an audit trail of intentional publish vs natural expiry.

**My Applications (later):** A student who already applied must still be able to open an ended job from My Applications (read-only status / history). That path must **not** use the catalogue `openToStudents` rule alone — it will resolve by application ownership. Do not block that future flow when tightening catalogue visibility.

## Data model

### `sectors`

| Column | Type | Notes |
|---|---|---|
| `id` | bigint PK | |
| `slug` | string unique | e.g. `hospitality`, `retail`, `food_service` |
| `name` | string | Everyday label for UI |
| `is_active` | boolean | Inactive sectors not offered for new seeds/UI |
| `sort_order` | unsigned int | Display order |
| timestamps | | |

**Why DB, not config:** README and product rules require domains / sector lists to live in the database (or config only when truly static app wiring). Sectors will gain compliance metadata and effective dating later; a table avoids a migration-from-config later and keeps seed/admin updates data-only. Config may still hold **non-domain** app wiring (e.g. Hashids); it must not be the source of truth for sector identity.

### `job_listings` / `JobListing`

| Column | Type | Notes |
|---|---|---|
| `id` | bigint PK | Hashids encode this |
| `employer_id` | nullable unsigned bigint | Reserved; **no FK** yet |
| `sector_id` | FK → `sectors.id` | Required |
| `title` | string | |
| `company_name` | string | Synthetic business name |
| `location` | string | Everyday place text |
| `employment_type` | string | `part_time` \| `full_time` \| `internship` (PHP enum OK for **type** vocabulary; sectors stay DB) |
| `sponsorship_offered` | boolean | |
| `is_unpaid` | boolean | If true, pay shows as Unpaid |
| `is_student_eligible` | boolean | Temporary lock until compliance |
| `is_recommended` | boolean | Overview |
| `is_published` | boolean | Part of published rule |
| `published_at` | nullable timestamp | Part of published rule |
| `summary` | text | |
| `description` | text | |
| `responsibilities` | JSON array | |
| `requirements` | JSON array | |
| `pay_min` / `pay_max` | decimal nullable | Null when unpaid; paid requires `pay_min`; `pay_max` ≥ `pay_min` when set |
| `currency` | char(3) | Default `EUR` |
| `pay_period` | string nullable | `hourly` \| `daily` \| `monthly` — required when paid; null when unpaid. (Student roles are often hourly; period still stored so monthly stipends / daily rates stay honest.) |
| `scheduled_hours_per_week` | unsigned smallint | **Scheduled hours for this role**, not a legal student cap |
| `scenario_key` | string nullable **unique** | Internal key for idempotent seeders and named test scenarios (e.g. `unpaid-internship`, `locked-full-time`). **Never shown on student screens.** |
| `starts_on` / `ends_on` | date nullable | |
| timestamps | | |

**Indexes (list performance):** composite suited to published list + common filters (e.g. `(is_published, published_at)`, `sector_id`, `employment_type`, `sponsorship_offered`, `is_recommended`, `is_student_eligible`).

**Scopes:** `published()` implements the publish flag/date rule; `openToStudents()` = published + not past `ends_on` (catalogue + apply); query helpers for filters.

## Pay

- **No stored `pay_display` column.** UI uses `JobListing::payLabel()` / `JobPayFormatter` only.
- **Paid:** `is_unpaid = false`; `pay_min` required; `pay_period` required; `pay_max` optional but must not be below `pay_min`. Label like `€8–10/hour`.
- **Unpaid:** `is_unpaid = true`; `pay_min`, `pay_max`, and `pay_period` all null; label **`Unpaid`** or **`Unpaid internship`**.
- **Applications live:** `config('student_applications.live')` (env `STUDENT_APPLICATIONS_LIVE`, default `false`).

## Student reads

### Access

- Middleware unchanged: `auth`, `verified`, `role:student|alumni`, `student.profile.complete`.
- List / Overview / detail use `openToStudents()` for visibility of the open catalogue.
- Ineligible **open** jobs: visible as locked on list; detail OK; apply not offered.
- Missing hash, bad hash, not published, or ended → **same 404**.

### Jobs list (`student.jobs`)

- Paginated open-to-students listings (indexed query), newest `published_at` first.
- Show escaped `summary` on each card when present.
- Filters: `all` | `part_time` | `full_time` | `internship` | `sponsorship`.
- Eligible: Hashids link to detail.
- Ineligible: locked card; everyday copy, e.g. “This role isn’t open for student applications right now.” (temporary until compliance gives a specific reason).
- Documents banner unchanged (`StudentCanApply`).
- Empty: why + show all / browse next step.

### Overview

- Open to students + `is_recommended` + `is_student_eligible` only.
- Empty: why + link to browse all jobs.
- Hashids links.

### Job detail

- Open-to-students listing by Hashids or 404.
- Show sector name from relation, type, sponsorship, scheduled hours/week, pay per Pay rules, description, lists, dates.
- **Apply CTA:** Until applications are persisted, **do not show a submit button** that can claim success. When the student would otherwise be allowed to apply (`is_student_eligible` && `StudentCanApply`), show a clear message: applications are **not live on the site yet** (what to do next: e.g. keep documents approved / check back). When docs block apply, keep the existing documents message. When ineligible, keep locked messaging.
- Livewire `apply` must not toast “Application submitted.”

### `ApplyToJob`

Even while the UI hides submit:

1. Resolve the `JobListing` (by id from the show page).
2. Require **open to students** (`isOpenToStudents()`) and **`is_student_eligible`**.
3. `Gate::authorize('student-can-apply')`.
4. If applications are not live, do **not** pretend success — abort with a clear domain outcome (exception or result the UI/tests assert). No “Application submitted” path until Applications are real.

Abuse: calling `apply` via Livewire without the button still hits these checks.

### `JobIdEncoder`

- Encode/decode integer `job_listings.id`.
- `findPublished(hash)` → model or null (**open to students** rule — name kept for call-site stability).
- No `JOB-####` / DemoCatalog encoding.

## Seeding

- Synthetic only; seed active sectors then ~8–12 listings across those sectors.
- Mix types (including internship), paid/unpaid, sponsorship, eligible/ineligible, recommended.
- At least one **not published** row (flag false and/or future `published_at`) for tests.
- **Production guard:** seeder must refuse to run (or no-op with explicit warning) when `app()->environment('production')`.
- Factory for tests.

## UX

- Portal components; phone-first; keyboard usable; one clear main action (read / prepare — not a fake apply).
- Everyday words: “hours a week” for `scheduled_hours_per_week`, never “ledger” / “cap” for this field.
- Empty and error states: why + next step.
- Prefer full pages (detail already).

## Security

- Server-side middleware + Gate + ApplyToJob listing checks.
- Published rule on all student reads; ineligible ≠ unpublished.
- Escape all student-facing text fields in Blade (`{{ }}`); test HTML/script in title/description is escaped.
- No passport/residence logging.
- Leave other role demo UIs on `DemoCatalog`.

## Testing

- Published combinations for `is_published` × `published_at` (null, past, future) — every case.
- Open-to-students: last day of `ends_on` still visible; day after hidden; future `starts_on` still visible.
- Unpublished, ended, and missing/invalid hash → **same 404**.
- List pagination; filters including internship and sponsorship.
- Locked ineligible on list; detail readable; no fake apply success.
- `ApplyToJob` / Livewire apply: rejects unpublished/ended, ineligible, docs-pending; does not claim submitted while applications are not live.
- Pay formatter / unpaid display; paid display matches numerics.
- HTML in text fields escaped (including list-card summary).
- Overview only recommended + eligible + open to students.
- Run Student job-related tests; Pint on touched PHP.

## Success criteria

- Student Jobs, Overview, detail read DB (`job_listings` + `sectors`), not `DemoCatalog::jobs()`.
- Published rule is one definition, fully tested.
- Ineligible behaviour documented as temporary locked cards.
- Internship + unpaid supported with clear pay copy.
- No false “Application submitted”; ApplyToJob resolves and checks the listing.
- Indexed, paginated list; production-safe seeder.
- Employer posting and Applications page untouched.

## Implementation note

Plan: `docs/superpowers/plans/2026-12-09-student-job-listings-db.md`. Build in small steps. **Do not commit unless asked.**
