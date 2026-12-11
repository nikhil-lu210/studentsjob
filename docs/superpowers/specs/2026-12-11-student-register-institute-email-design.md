# Student register: institute + locked email domain — design

**Date:** 2026-12-11  
**Status:** Implemented  
**Approach:** Blade + Alpine + Fortify `CreateNewUser` (Approach 1)

## Goal

Improve Student / Alumni registration so the student picks a real institute, enters a student ID, and builds their university email as a local-part with the institute’s domain locked in the UI. Persist institute and student ID at register. Make the register form properly responsive. Restyle Employer / Institute tabs to the same layout system without changing their behaviour.

## Decisions locked

| Topic | Choice |
|---|---|
| Implementation | Keep Fortify register + Alpine Blade form |
| Institute domains | One domain on `institutions.domain` (see 2026-12-11-institution-single-domain-design) |
| Persist at register | `users.institution_id` + early `student_profiles` with `student_id` |
| Role | Always `student` (alumni self-register path out of scope; tab label stays) |
| Academic standing / work-right | **Not** on register; collect later after email verify (separate delivery) |
| Onboarding student ID | Pre-filled from register; editable; uniqueness enforced |
| Employer / Institute tabs | Same responsive visual system; behaviour unchanged |
| Commit | Do not commit unless explicitly asked |

## Out of scope

- Academic standing / work-right claim columns or onboarding fields
- Alumni role assignment
- Multi-domain institutes / domain picker
- Changing employer submit rules or enabling institute self-register
- Semester re-verification

## Student field order

1. Full name  
2. Institute (select from active institutions that have exactly one active email domain)  
3. Student / Alumni ID  
4. Student email group: local-part input + locked `@domain` from selected institute  
5. Password  
6. Confirm password  
7. Consent  

Remove from the student register tab: Academic Status, Legal Work Eligibility (demo selects).

## Data written on successful student register

**`users`**

- `name`, `email` (composed + normalized), `password`
- `institution_id` = selected active institute

**`student_profiles`** (early row)

- `user_id`, `institution_id`, `student_id`
- `profile_completed_at` remains `null` (onboarding gate unchanged)
- Other identity/doc fields remain for onboarding

**Role:** Spatie `student` only.

## Email composition & validation

1. Client: when institute changes, show that institute’s single active domain as a non-editable suffix; compose hidden/full `email` = `local + '@' + domain` on submit.  
2. Server (`CreateNewUser` student path):  
   - Require posted `institution_id`, `student_id`, `name`, `password`, and `email_local` (local-part only; strip `@` / domain if pasted).  
   - Institution must be active and have **exactly one** active `institution_email_domains` row.  
   - Compose email from `email_local` + that domain (do not trust a client-supplied host). A posted full `email` may be ignored or overwritten by the composed value.  
   - Run existing `UniversityEmailGate` on the composed address (must be approved).  
   - Assert composed host equals the institute’s domain (tamper guard).  
3. Keep enumeration-safe messaging for unapproved / already-registered emails.  
4. Rate limits unchanged.

## Uniqueness

- Email: same enumeration-safe path as today.  
- `student_id`: enforce unique on `student_profiles` with the existing student-ID uniqueness message.

## UI / responsive

- Guest card stays ink / paper / hairline; mono field labels.  
- Role tabs retained; Employer and Institute panels restyled to the same spacing/input system.  
- Email control: single grouped input (local | `@domain` addon). Domain empty/disabled until institute chosen.  
- Mobile: single column, full-width controls, no horizontal overflow; fix existing width calc quirks.  
- `sm+`: name + student ID may share one row; email group full width; passwords stacked.  
- Field-level errors under name, institute, student_id, email, password.  
- Quick-fill sample (if kept): uses a real seeded institute id + local-part; not for production trust.

## Onboarding impact (minimal)

- Identity step loads existing `student_id` (and institution already on user/profile).  
- Student ID remains editable; uniqueness checks unchanged.  
- Soft unlock unchanged: verify → onboarding → browse; apply still needs approved documents.

## Security

- Server is source of truth for domain and institution.  
- Never list approved domains in error text.  
- Do not accept a free-typed full email host that disagrees with the selected institute.  
- No plaintext passport/residence handling in this feature.

## Testing

- Register GET shows real active institutes (with one domain).  
- Successful register sets `users.institution_id`, creates profile with `student_id`, correct composed email, `student` role.  
- Reject: missing institute, inactive institute, empty local-part, host tampering, duplicate student ID, existing email (shared friendly message).  
- Update existing Auth registration / university-email tests for new required fields.  
- Employer register path still works.  
- Onboarding still opens with pre-filled student ID after verify.

## Success criteria

- Student can register with: name → institute → student ID → locked-domain email → passwords.  
- Email domain always matches the selected institute’s one active domain.  
- Institute and student ID are stored before onboarding.  
- Form is usable on phone and desktop without overflow.  
- Employer/Institute tabs look consistent; only student path creates student accounts as today.
