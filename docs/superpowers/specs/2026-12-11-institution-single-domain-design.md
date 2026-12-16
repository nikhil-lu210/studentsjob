# Institution single domain — design

**Date:** 2026-12-11  
**Status:** Approved for implementation (Approach A)  
**Approach:** Collapse `institution_email_domains` into `institutions.domain`

## Goal

Each institution has exactly one student email domain, stored on `institutions`. Career Office cannot change it. Super Admin may change it in Filament; matching user emails on that institute are rewritten in the same transaction.

## Decisions locked

| Topic | Choice |
|---|---|
| Cardinality | One domain per institute, forever |
| Storage | `institutions.domain` (unique string) |
| Child table | Drop `institution_email_domains` after data migration |
| Career Office | Domain fixed after signup; remove Settings → Domains |
| Super Admin | Can update domain on Institution edit |
| Email cascade | All users with that `institution_id` whose email ends with `@old-domain` → `{local}@{new-domain}` |
| Collisions | Abort whole update if any rewritten email would collide with existing `users.email` |
| Pending activation | `institutions.is_active = false` only (no separate domain active flag) |
| Registrable for student signup | `is_active = true` and `domain` is non-empty |
| Commit | Do not commit unless explicitly asked |

## Out of scope

- Soft history / domain-version table (activity log is enough)
- Rewriting emails that do not end with `@old-domain`
- Allowing Career Office to edit domain
- Changing student/employer register UX beyond domain source
- Multi-domain institutes

## Schema

**`institutions`**

- Add `domain` (`string`, unique)
- Existing rows: backfill from current `institution_email_domains` (prefer the active row; else first row)
- Institutions with no domain row: leave null only for migration safety; app treats non-empty domain as required for registrable institutes and new creates

**Drop**

- Table `institution_email_domains`
- Model `InstitutionEmailDomain` + factory
- Filament `EmailDomainsRelationManager`

## Behaviour

### Institute self-registration

- Validate domain (existing university-domain gate + global uniqueness on `institutions.domain`)
- Create `Institution` with `domain`, `is_active = false`
- Create Career Office user with composed `email_local@domain` and `institution_id`
- Do **not** create an `InstitutionEmailDomain` row

### Student registration

- Institute dropdown: `Institution::registrableForSignup()` → active + non-empty `domain`
- Locked email suffix from `$institution->domain` (replace `singleActiveDomain()`)

### Pending banner

- Show when institution `is_active` is false (domain presence alone does not clear pending)

### Career Office UI

- Remove route `institute.settings.domains`, Livewire `Settings\Domains`, nav item “Allowed email domains”
- Retarget any empty-state links that pointed at Domains (e.g. Students) to copy that no longer implies multi-domain management

### Super Admin domain change (Filament)

1. Edit `domain` on Institution (confirm destructive change)
2. Normalize/validate new domain (same gate rules as registration; unique excluding this institution)
3. In one DB transaction:
   - Update `institutions.domain`
   - For each user with `institution_id = this institution` and email matching `*@old-domain` (case-insensitive), set email to `{local-part}@{new-domain}` using existing email normalization
   - If any target email already exists on another user → throw validation error and roll back
4. Activity log: old domain, new domain, count of emails updated

Prefer a dedicated action/service (e.g. `UpdateInstitutionDomain`) called from Filament save/hook so behaviour is testable outside the UI.

## App touchpoints (expected)

- `app/Models/Institution.php` — `domain` fillable; remove `emailDomains()`; simplify `scopeRegistrableForSignup` / `singleActiveDomain` (or rename to `domain` accessor usage)
- `app/Actions/Fortify/CreateNewUser.php` — institute + student paths
- `app/Livewire/Institute/Overview.php` — pending check
- `database/seeders/InstitutionSeeder.php` (+ related tests)
- Filament Institution form/infolist/resource — domain field; remove relation manager
- `routes/web.php`, `PortalNav`, students empty-state
- Tests: institute/student register, pending banner, Filament domain relation tests → domain column + cascade tests
- Specs that still mention `institution_email_domains` / multi-domain Settings (update or note superseded)

## Success criteria

- No references to `InstitutionEmailDomain` / `institution_email_domains` in app code (except historical docs/diffs under `.superpowers` if left alone)
- Student signup still locks email to the institute’s single domain
- Institute signup stores domain on `institutions` only
- Career Office has no Domains settings page
- Super Admin domain change rewrites matching institute users’ emails or fails cleanly on collision
- Related auth/institution feature tests pass

## Self-review

- No placeholders; cascade rule and collision behaviour explicit
- Matches locked product: one domain, Career Office fixed, Super Admin + email rewrite option 1
- Scope excludes history table and non-matching email rewrites
