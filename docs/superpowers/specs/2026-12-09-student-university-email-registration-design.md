# Student university email registration — design

**Status:** Implemented  
**Date:** 2026-12-09  
**Plan:** `docs/superpowers/plans/2026-12-09-student-university-email-registration.md`

## Goal

Self-registration accepts only students whose email domain is on an approved, active list managed by Super Admin. The register page stays simple, friendly, and enumeration-safe. Email verification remains mandatory. Profile email changes use the same domain gate.

## Decisions locked with product owner

| Topic | Choice |
|---|---|
| Institutions | Small real `institutions` table now; Admin/Institute Livewire portals stay on DemoCatalog |
| Subdomains | Exact host only (`user@nup.ac.cy` ≠ `user@student.nup.ac.cy` unless listed separately) |
| Alumni | Out of scope; future path noted only |
| Registration throttle | Add **5 attempts / minute / IP** (none exists today; login already uses 5/min) |
| Rejection contact | App-wide support line by default; **institution contact only** when the domain matches a known but switched-off domain/institution row |
| Register UI | Keep Student / Employer / Institute tabs for demo polish; only Student submits; university email field first on Student tab |
| Management UI | **Filament `/staff`**, Super Admin only (not Admin Livewire portal) |

## Approaches considered

1. **Shared domain gate + Fortify/profile hooks (recommended)**  
   One normalizer + checker service; `CreateNewUser` and profile update call it; Filament CRUD for institutions/domains. Reuses Fortify verify-email and student role assignment.

2. **Replace Fortify register with a custom Livewire wizard**  
   More control over email-first UX; more churn and duplicate auth surface. Not needed while tabs stay demo-shaped.

3. **Config/env domain list only**  
   Fastest, but violates “managed by Super Admin / belongs to institution / no NUP hard-coding.”

**Recommendation:** Approach 1.

## Data model

### `institutions`

| Column | Notes |
|---|---|
| `id` | PK |
| `name` | Display name (synthetic in seeds; not hard-coded in app logic) |
| `slug` | Unique |
| `is_active` | Soft switch for the whole institution |
| `support_email` | Nullable; used only for inactive-match contact copy |
| `support_label` | Nullable everyday label, e.g. “Careers Office” |
| timestamps | |

### `institution_email_domains`

| Column | Notes |
|---|---|
| `id` | PK |
| `institution_id` | FK |
| `domain` | Stored normalized (lowercase ASCII host, no trailing dot) |
| `is_active` | Per-domain switch |
| timestamps | |
| unique | `(institution_id, domain)` and globally unique `domain` |

**Approved for registration** means: domain row `is_active` **and** parent institution `is_active`, and email host **exactly equals** stored `domain`.

Nothing NUP-specific in code paths — only seed data may use a synthetic university for local demos.

## Email normalization & matching

Before any check:

1. Trim surrounding whitespace.
2. Lowercase the full address (local + domain) for storage/compare consistent with Fortify lowercase usernames where enabled.
3. Reject if there is no single `@`, or local/domain empty.
4. Domain host: strip one trailing `.` if present; reject hosts that still contain trailing dots or empty labels.
5. Exact host match only after normalization — `nup.ac.cy.example.com` does **not** match `nup.ac.cy`.
6. Plus-addressing (`name+tag@exact.domain`) **allowed** when the host matches.
7. Unicode / lookalike hosts: convert with IDN to ASCII (punycode) when possible; if conversion fails or the result is not a safe hostname, reject with the same friendly domain message (do not reveal “unicode” vs “not approved”).

## Registration behaviour

1. Student tab only posts to Fortify `register.store` (employer/institute tabs do not create accounts).
2. Field order on Student tab: **university email first**, then name, password, confirm, consent.
3. Validate domain gate **before** revealing uniqueness outcomes that differ by account existence.
4. If domain is **not** approved (unknown, inactive domain, or inactive institution): show friendly message — what kind of address is needed + who to contact; **never** list approved domains.
5. If domain **is** approved but email already registered: show the **same** wording as the default (app-wide) rejection message — not Laravel’s “email has already been taken.”
6. Inactive known domain/institution: same structural message, but contact line uses that institution’s `support_email` / `support_label` when present; otherwise app-wide fallback.
7. Success path: create user with `student` role only → mandatory email verification → existing onboarding redirect. Existing accounts untouched.
8. Throttle: `POST /register` → `throttle:register` at **5/minute by IP**.

### Default rejection copy (app-wide contact)

Everyday words, one next step, e.g.:

> Use your university student email address to create an account. If you need help, contact the careers office at {app support email}.

Exact final string in implementation; tests assert the shared constant / translation key for existence vs bad-domain cases.

App-wide contact from config (e.g. `config/registration.php` / env), not hard-coded NUP.

## Profile email change

`Livewire\Settings\Profile` (and any shared `emailRules`) must run the same domain gate. Failure uses the same friendly messaging rules (including inactive-match contact). Changing email clears `email_verified_at` as today; verification stays mandatory.

Non-student roles with profile email (if any) are out of scope for this gate unless they use the same rules trait — apply the gate when the user has the `student` role (self-serve student path).

## Super Admin management (Filament `/staff`)

- Resources: Institutions (CRUD) and nested or related Email domains (CRUD + active toggle).
- Authorize: Super Admin only (`superadmin` role). Career Services staff keep document review; they do not manage domains unless product expands later.
- Admin Livewire `/admin/institutes` remains DemoCatalog — no dual write in this feature.

## Seeding

- Idempotent seeder: 1–2 synthetic institutions + a few domains (active and inactive examples for tests/demo).
- Production: either safe seed of empty structure or skip domain rows in production (same spirit as job listing seeder guard — prefer no fake university names in production).

## Security

- No domain list in public UI or error text.
- Identical user-visible message for “bad domain” and “email already registered” on the default path.
- Registration rate limit 5/min/IP.
- Server-side checks only (UI order is UX, not trust).

## Testing

Feature/unit coverage for:

- Capital letters; spaces around the address; trailing dot on domain.
- Suffix host `approved.example.com.evil.com` / `nup.ac.cy.example.com` rejected.
- Unicode / lookalike domain rejected or normalized safely without a distinct leaky error.
- Plus-addressing accepted for an exact approved host.
- Identical message for existing account vs unapproved domain (default/app-wide path).
- Inactive domain match uses institution contact when configured.
- Profile email change rejected for bad domain.
- Registration throttle 5/minute/IP still enforced after the feature.
- Student role only; employer/institute tab cannot register.
- Existing users without approved domains are not migrated/forced in this feature.

## Out of scope

- Alumni registration / invite flow.
- Subdomain include mode.
- Replacing Admin Livewire institute demo pages.
- Employer / institute self-registration.
- Semester re-verification of email (listed elsewhere in product backlog).

## Success criteria

- Only approved active institution domains can self-register as students.
- Enumeration-safe messaging; no public domain list.
- Filament Super Admin can manage institutions and domain on/off switches.
- Same gate on register and student profile email change.
- Verify-email still required; page stays simple with one real main action on the Student tab.
