# Institute self-registration — design

**Date:** 2026-12-11  
**Status:** Implemented  
**Approach:** Fortify `CreateNewUser` institute path; pending via `is_active = false` until Super Admin activates (Approach 1)

## Goal

Enable the Institute tab on `/register` to create a real Career Office account and a new institution with one student email domain. The domain must be globally unique. The Career Office email is entered as a local-part with the domain locked (e.g. `career` + `@nup.ac.cy`). The institution stays inactive until Super Admin turns it on.

## Decisions locked

| Topic | Choice |
|---|---|
| Approval | Pending: institution + domain created with `is_active = false`; Super Admin activates in Filament |
| Domain uniqueness | Reject if domain already exists in `institution_email_domains` (any row) |
| Email UI | Grouped: `email_local` + locked `@domain` from the domain field |
| Role | Spatie `institute` |
| One domain | Exactly one domain at signup (matches product assumption) |
| Commit | Do not commit unless explicitly asked |

## Out of scope

- Dedicated `approval_status` / reject / request-info queue beyond inactive until Admin activates  
- Multi-domain at signup  
- Changing student or employer register behaviour (except shared form submit wiring)  
- Alumni path  

## Field order (Institute tab)

1. Accredited university / college name  
2. Career Office representative (full name)  
3. Official student email domain (e.g. `nup.ac.cy`)  
4. Career Office email group: local-part + locked `@` + domain from (3)  
5. Password / confirm password  
6. Consent  

## Data written on success

**`institutions`**

- `name` (sanitised university name)  
- `slug` (unique, derived from name)  
- `is_active = false`  
- `support_email` = composed Career Office email  
- `support_label` default e.g. `the careers office` (or config)

**`institution_email_domains`**

- `institution_id`  
- `domain` = normalized host  
- `is_active = false`  

**`users`**

- `name` = representative name  
- `email` = composed `local@domain`  
- `password`  
- `institution_id`  
- Spatie role `institute`  

Email verification remains mandatory (Fortify).

## Validation & security

1. Normalize domain via existing `UniversityEmailGate` host rules (`assertApprovingDomainAllowed` / `normalizeDomain`); reject free-mail / unsafe hosts with the same approving-domain rules Super Admin uses.  
2. Domain must be unique across `institution_email_domains.domain`; friendly message if taken (do not leak other institution names).  
3. Compose email from `email_local` + domain; ignore client-supplied host; strip pasted `@domain` from local-part (same pattern as student).  
4. `email_local` required, max 64 after normalize.  
5. Rate limits unchanged.  
6. Activity log institution/domain create where models already log.  

## UI

- Enable institute submit (remove presentational-only preventDefault / disable).  
- Email group matches student styling.  
- Domain field updates the locked suffix live.  
- Institute fields use `x-if` (or equivalent) so named inputs do not collide with student/employer POSTs.  
- Empty / error states: field-level messages for name, domain, email_local, email, password.  

## After login (minimal)

- Institute portal works for an inactive institution; overview (or banner) should state that Super Admin has not activated the institute yet and students cannot register with that domain until then.  
- `Institution::registrableForSignup()` already requires active institution + one active domain — no change needed for student gate once Admin activates both toggles.

## Super Admin

- Existing Filament Institutions + Email domains: set `is_active` true on institution and domain when ready.  
- No new Filament resource required for this phase.

## Testing

- Successful institute register creates inactive institution + inactive domain + institute user linked by `institution_id`.  
- Duplicate domain rejected.  
- Composed email uses domain field; client host ignored.  
- Student registrable list does not include the new inactive institute.  
- After activating institution + domain in DB/Filament, institute appears in student signup list (feature or unit assertion).  
- Student and employer register paths still pass.  
- Submit enabled for institute role.

## Success criteria

- Institute can self-register with unique domain and grouped Career Office email.  
- Domain is reserved but not usable for student signup until Super Admin activates.  
- Form matches student email-group UX.
