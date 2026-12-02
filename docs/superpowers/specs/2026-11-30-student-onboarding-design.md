# Student onboarding (email verify + mandatory profile) — Design

**Date:** 2026-11-30  
**Status:** Approved for planning (revised after review)  
**Approach:** Livewire onboarding wizard + structured profile tables (Approach 1)

## Goal

As soon as a Student registers, they must verify their email (custom responsive verification email). After verification they must complete a mandatory multi-step profile (identity documents, education, experience, skills, contact). Without a completed profile they cannot access the student dashboard. After completion they may browse the dashboard, but cannot apply to jobs until identity documents are approved.

## Out of scope (this phase)

- Domain gating (`allowed_domains`) and semester re-verification
- Weekly availability grid
- NUP Verified badge lifecycle beyond document approve/reject
- Full Career Services Filament review queue polish (minimal approve/reject path is enough)
- Employer / Institute onboarding
- Confirming final Civil Registry / NUP document labels in production copy (see open verification note below)

## Open verification note

**Document names for EU vs third-country students must be confirmed with NUP Career Services and/or the Civil Registry (CRMD) before production copy is finalised.**

Working labels for the prototype (synthetic data only):

| `student_status` | Second identity document (working name) |
|---|---|
| `cypriot` | None (passport + student ID only; no residence upload in this prototype) |
| `third_country` | Alien Registration Card (ARC) — number + upload required |
| `eu` | EU / EEA registration certificate (or equivalent Cyprus registration document) — number + upload required |

Passport + Student ID remain required for all statuses. **All labels and required fields live in `config/student_documents.php`** — no hard-coded document rules in PHP outside that config. Until official names are confirmed, UI copy uses these working labels and a short “confirm with registry” comment in code/config so strings are easy to swap.

## End-to-end flow

```
Register (assign Spatie role: student)
  → Custom verification email
  → Verify link → email_verified_at set
  → Redirect to /student/onboarding
       ├─ Save your draft anytime (resume via onboarding_step)
       └─ Incomplete → blocked from student dashboard routes
  → Submit complete wizard
       → profile_completed_at set
       → documents_status = pending
       → Dashboard browse allowed
       → New applications blocked until documents_status = approved
```

### Access gates

1. **Unverified** → Fortify verify-email page (existing).
2. **Verified + Student + `profile_completed_at` null** → force `/student/onboarding`.
3. **Profile complete + `documents_status` ≠ `approved`** → student portal browse OK; **new** application actions blocked with a clear “documents under review / rejected” state. Active placements are unaffected (see Document re-open vs placements).
4. **`documents_status === approved`** → new applications allowed.

### Middleware allow-list (incomplete profile redirect)

`EnsureStudentProfileComplete` must **not** redirect these requests:

- Onboarding page itself (`/student/onboarding` and its Livewire actions)
- Livewire infrastructure: `/livewire/update`, Livewire file upload endpoints
- Logout
- Email verification notice + **signed** email verification route
- Password reset routes already reachable while authenticated (if any)
- Authorized private document download/view route for the student’s own files
- Fortify verification resend

Without Livewire + upload exceptions, the wizard cannot save drafts or upload files.

### Registration

- `CreateNewUser` assigns Spatie role `student` on successful registration.
- Employer / Institute options on the register UI remain presentational in this phase; self-serve register creates Student accounts only.
- Alumni accounts are out of scope for this register path (not created here; only new Student onboarding is gated).

## Data model

### `student_profiles` (1:1 `users`)

| Field | Notes |
|---|---|
| `user_id` | Unique FK |
| `student_status` | Required early: `cypriot` \| `eu` \| `third_country` — drives config-driven second-document rules |
| `passport_no` | **Encrypted** cast; required for completion |
| `passport_no_hash` | HMAC-SHA256 (app key); unique index for uniqueness checks |
| `residence_doc_no` | **Encrypted** cast; required for completion. Stores ARC number when `third_country`, or EU registration-certificate number when `eu` |
| `residence_doc_no_hash` | HMAC-SHA256; unique index |
| `residence_doc_type` | Derived/stored enum: `arc` \| `eu_registration` (mirrors status; keeps historical clarity if labels change) |
| `student_id` | Plain (institutional ID, lower sensitivity); unique index; required |
| `house_address` | Required (encrypted optional if treated as sensitive; default plain text for prototype unless policy says otherwise) |
| `passport_document_path` | Private disk; random stored name; required for completion |
| `residence_document_path` | Private disk; random stored name; required for completion (ARC or EU certificate scan) |
| `phone` | Required |
| `secondary_phone` | WhatsApp / secondary; required |
| `emergency_contact_name` | Required |
| `emergency_contact_phone` | Required |
| `preferred_contact_method` | Enum: `email`, `phone`, `whatsapp` |
| `has_no_job_experience` | Bool; allows skipping experience entries |
| `onboarding_step` | Current wizard step for resume |
| `profile_completed_at` | Nullable timestamp; null = incomplete gate |
| `documents_status` | `pending` \| `approved` \| `rejected` |
| `documents_reviewed_at` | Nullable |
| `documents_rejection_reason` | Nullable text |

**Sensitive identifiers**

- `passport_no` and `residence_doc_no` use Laravel `encrypted` casts.
- Encrypted columns **cannot** carry a unique index → uniqueness via separate `*_hash` columns (HMAC-SHA256 with application key / dedicated hashing secret). Compare and validate uniqueness against hashes only.
- Never log plaintext passport/residence numbers.

### `student_educations` (1:N)

- `institution`, `programme`, `level` (Bachelor / Master / PhD / Other), `field_of_study`
- `start_year`, `end_year` (nullable), `is_current`
- **`is_current_nup_enrolment`** (bool): marks the student’s current Neapolis University Pafos enrolment
- Completion requires **≥ 1** education row
- **Exactly one** row per student may have `is_current_nup_enrolment = true` (enforced in validation + partial unique index / application guard). Compliance and matching resolve “current NUP programme” via this flag, not by guessing `is_current`.

### `student_experiences` (1:N, optional)

- `employer_name`, `title`, `start_date`, `end_date` (nullable), `is_current`, `description`
- Completion requires **≥ 1** experience row **or** `has_no_job_experience = true`

### `student_skills` (1:N)

- `name` (free-text label / display)
- `type` (`skill` \| `other_experience`)
- **`skill_id`** nullable FK to a skills taxonomy table (seeded / maintained for matching). Free-text alone is allowed during onboarding if taxonomy match is unknown; matching prefers `skill_id` and does not rely on parsing `name`.
- Completion requires **≥ 1** row

If a full `skills` taxonomy table does not exist yet, add a minimal `skills` table (id, slug, name, active) in this phase so `skill_id` is real, even if the picker starts as searchable select + “other” free-text fallback.

### Files

- Store on Laravel `private` disk
- Allowed types: PDF, JPG, PNG; max size 5MB per file
- Validate by **real MIME type** (server-side content sniffing / `mimetypes` + finfo), not extension alone
- Store under **random opaque filenames**; never put the original client filename in the path (keep original name only in a non-path metadata column if needed for UI)
- Rate-limit uploads (per user)
- On draft save: move Livewire temporary uploads into permanent private storage immediately; do not leave completion dependent on temp file lifetime
- Download/view only via authorized route (owner; later Career Services)
- **Every** document view or download is written to the **activity log** (actor, student profile id, document kind, timestamp, IP/user-agent as available)

### Retention and deletion (GDPR-minded)

- Students (or staff on request) can delete the account / export data via existing delete-user flow extended to wipe profile rows and private document files
- Retention rule for this prototype: when a user account is deleted, immediately purge `student_profiles` identifiers, related education/experience/skills rows, private document files, and document-access activity entries tied to those files (or anonymise activity if audit retention requires a stub)
- Document files for rejected/superseded uploads are deleted when replaced
- No indefinite orphan files on the private disk
- Research note: prototype uses synthetic data only; production would need a formal retention schedule agreed with NUP

### Completion rule

Identity (`student_status` + passport number/file + residence document number/file for the status + student ID + address)  
+ ≥1 education including exactly one `is_current_nup_enrolment`  
+ (experiences **or** `has_no_job_experience`)  
+ ≥1 skill/other  
+ full contact  
→ set `profile_completed_at`, set `documents_status = pending`.

## Wizard UI

**Component:** Livewire `App\Livewire\Student\Onboarding`  
**Route:** `/student/onboarding`  
**Shell:** Onboarding-focused layout (portal nav disabled / minimal) so incomplete users cannot navigate into Jobs/Applications.

### Steps

1. **Identity** — `student_status` first; Passport No + passport upload; Student ID; house address; second document number + upload **conditional** on status (`arc` vs `eu_registration` working labels)
2. **Education** — repeatable add/remove; ≥1 required; exactly one marked current NUP enrolment
3. **Job experience** — “I have no work experience” **or** ≥1 entry
4. **Skills / other experience** — taxonomy picker where possible (`skill_id`) + free-text fallback; ≥1 required
5. **Contact** — phone, secondary/WhatsApp, emergency name + phone, preferred method
6. **Review & submit** — read-only summary; Submit completes onboarding

### UX rules

- Validate the current step before Continue
- Save draft persists without advancing; remember `onboarding_step`; promote temp uploads to private storage on save
- After submit → student dashboard + banner: profile complete, documents under review; browse OK, new applications locked
- Later edits of passport / residence document numbers or re-upload of those files reset `documents_status` to `pending` and re-lock **new** applications (see below)

## Document re-open vs placements

When identity document fields or files change (or staff rejects docs) and `documents_status` returns to `pending` or `rejected`:

- **New applications** are blocked until documents are approved again
- **Active placements continue** — the student is not removed from an in-progress placement solely because documents were re-opened
- Offers already accepted remain valid unless a separate compliance process (out of scope here) suspends them
- UI copy states clearly: “You cannot submit new applications until documents are re-approved. Current placements are unaffected.”

## Email verification template

- Custom notification (Blade/Markdown HTML) replacing Laravel’s default verify-email content
- Responsive layout, StudentsJob branding, primary CTA button, plain-text fallback link
- Mailer remains env-driven (`log` locally; SMTP when configured)
- Fortify resend rate limiting unchanged

## Document approval (minimal this phase)

- On submit: `documents_status = pending`
- Staff/admin can **approve** or **reject** (minimal Filament action and/or demo seeder path)
- Reject: dashboard remains accessible; banner shows reason; student updates docs/identity and resubmits → `pending` again; active placements continue
- Approve: unlock new applications

## Application gating

- Helper/policy `StudentCanApply` (or equivalent): requires `profile_completed_at` and `documents_status === approved`
- Student Applications UI disables Apply and shows status chip when pending/rejected
- Placement continuation does not depend on this helper

## Error handling

- Per-step validation with field-level messages
- Upload: real MIME + size; rate limits; private storage; opaque filenames
- Uniqueness via hash columns for passport / residence doc numbers; unique `student_id`
- Clear redirect messages when middleware forces onboarding

## Testing (feature)

1. Register assigns `student` role; verification uses custom notification/template  
2. Verified incomplete student hitting student dashboard routes is redirected to onboarding; Livewire update/upload and document download are not redirected  
3. Draft save + resume restores step and data; temp uploads are persisted to private disk  
4. `eu` vs `third_country` require different second-document validation  
5. Submit without required uploads fails; full submit sets `profile_completed_at` and `documents_status = pending`  
6. Exactly one `is_current_nup_enrolment` enforced  
7. Completed + pending cannot start new applications; approved can  
8. Document view/download creates activity log entries  
9. Re-opening documents blocks new applications but does not cancel an active placement (asserted once placements exist; until then assert helper behaviour + documented contract)

## Key touchpoints in existing codebase

- `app/Actions/Fortify/CreateNewUser.php` — assign `student` role  
- `app/Models/User.php` — `MustVerifyEmail`, relations to profile  
- `routes/web.php` — onboarding route + middleware on `student.*`  
- Custom verify-email notification registration  
- Student Livewire portal (`Applications`, etc.) for apply gate  
- Activity log (existing package or app logger) for document access  
- New migrations/models under `database/migrations` and `app/Models`

## Success criteria

- New Student cannot use the portal until email is verified and onboarding is submitted  
- Verification email is branded and readable on mobile  
- Incomplete drafts are resumable without Livewire/upload breakage  
- Second identity document is conditional on `student_status` (ARC not forced on EU students)  
- Sensitive IDs are encrypted at rest with hash-based uniqueness  
- Document access is audited; deletion purges files and identifiers  
- Skills rows can link to taxonomy via `skill_id`  
- Current NUP enrolment is uniquely flagged for compliance/matching  
- Browse vs Apply soft unlock matches documents status; active placements survive document re-open  
