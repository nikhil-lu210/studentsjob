# Student onboarding (email verify + mandatory profile) — Design

**Date:** 2026-11-30  
**Status:** Approved for planning  
**Approach:** Livewire onboarding wizard + structured profile tables (Approach 1)

## Goal

As soon as a Student registers, they must verify their email (custom responsive verification email). After verification they must complete a mandatory multi-step profile (identity documents, education, experience, skills, contact). Without a completed profile they cannot access the student dashboard. After completion they may browse the dashboard, but cannot apply to jobs until Passport/ARC documents are approved.

## Out of scope (this phase)

- Domain gating (`allowed_domains`) and semester re-verification
- Weekly availability grid
- NUP Verified badge lifecycle beyond document approve/reject
- Full Career Services Filament review queue polish (minimal approve/reject path is enough)
- Employer / Institute onboarding

## End-to-end flow

```
Register (assign Spatie role: student)
  → Custom verification email
  → Verify link → email_verified_at set
  → Redirect to /student/onboarding
       ├─ Save draft anytime (resume via onboarding_step)
       └─ Incomplete → blocked from student dashboard routes
  → Submit complete wizard
       → profile_completed_at set
       → documents_status = pending
       → Dashboard browse allowed
       → Apply blocked until documents_status = approved
```

### Access gates

1. **Unverified** → Fortify verify-email page (existing).
2. **Verified + Student + `profile_completed_at` null** → force `/student/onboarding`. Allowed exceptions: onboarding itself, logout, email verification, password reset.
3. **Profile complete + `documents_status` ≠ `approved`** → student portal browse OK; application actions blocked with a clear “documents under review / rejected” state.
4. **`documents_status === approved`** → apply allowed.

### Registration

- `CreateNewUser` assigns Spatie role `student` on successful registration.
- Employer / Institute options on the register UI remain presentational in this phase; self-serve register creates Student accounts only.
- Alumni accounts are out of scope for this register path (not created here; existing alumni portal access is unchanged unless they lack a completed student profile — only new Student onboarding is gated).

## Data model

### `student_profiles` (1:1 `users`)

| Field | Notes |
|---|---|
| `user_id` | Unique FK |
| `passport_no` | Required for completion; unique among students |
| `arc_no` | Required for completion; unique among students |
| `student_id` | Required for completion; unique among students |
| `house_address` | Required |
| `passport_document_path` | Private disk; required for completion |
| `arc_document_path` | Private disk; required for completion |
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

### `student_educations` (1:N)

- `institution`, `programme`, `level` (Bachelor / Master / PhD / Other), `field_of_study`
- `start_year`, `end_year` (nullable), `is_current`
- Completion requires **≥ 1** education row

### `student_experiences` (1:N, optional)

- `employer_name`, `title`, `start_date`, `end_date` (nullable), `is_current`, `description`
- Completion requires **≥ 1** experience row **or** `has_no_job_experience = true`

### `student_skills` (1:N)

- `name`, `type` (`skill` \| `other_experience`)
- Completion requires **≥ 1** row

### Files

- Store on Laravel `private` disk
- Allowed types: PDF, JPG, PNG; max size 5MB per file
- Download only via authorized route (owner; later Career Services)

### Completion rule

Identity (all three IDs + address + both document files)  
+ ≥1 education  
+ (experiences **or** `has_no_job_experience`)  
+ ≥1 skill/other  
+ full contact  
→ set `profile_completed_at`, set `documents_status = pending`.

## Wizard UI

**Component:** Livewire `App\Livewire\Student\Onboarding`  
**Route:** `/student/onboarding`  
**Shell:** Onboarding-focused layout (portal nav disabled / minimal) so incomplete users cannot navigate into Jobs/Applications.

### Steps

1. **Identity** — Passport No, ARC No, Student ID, house address; required Passport + ARC uploads  
2. **Education** — repeatable add/remove; ≥1 required  
3. **Job experience** — “I have no work experience” **or** ≥1 entry  
4. **Skills / other experience** — repeatable; ≥1 required  
5. **Contact** — phone, secondary/WhatsApp, emergency name + phone, preferred method  
6. **Review & submit** — read-only summary; Submit completes onboarding  

### UX rules

- Validate the current step before Continue
- Save draft persists without advancing; remember `onboarding_step`
- After submit → student dashboard + banner: profile complete, documents under review; browse OK, apply locked
- Later edits of Passport/ARC numbers or re-upload of those files reset `documents_status` to `pending` and re-lock Apply

## Email verification template

- Custom notification (Blade/Markdown HTML) replacing Laravel’s default verify-email content
- Responsive layout, StudentsJob branding, primary CTA button, plain-text fallback link
- Mailer remains env-driven (`log` locally; SMTP when configured)
- Fortify resend rate limiting unchanged

## Document approval (minimal this phase)

- On submit: `documents_status = pending`
- Staff/admin can **approve** or **reject** (minimal Filament action and/or demo seeder path)
- Reject: dashboard remains accessible; banner shows reason; student updates docs/identity and resubmits → `pending` again
- Approve: unlock Apply

## Application gating

- Helper/policy `StudentCanApply` (or equivalent): requires `profile_completed_at` and `documents_status === approved`
- Student Applications UI disables Apply and shows status chip when pending/rejected

## Error handling

- Per-step validation with field-level messages
- Upload mime + size validation; private storage only
- Unique constraints on `passport_no`, `arc_no`, `student_id` among student profiles
- Clear redirect messages when middleware forces onboarding

## Testing (feature)

1. Register assigns `student` role; verification uses custom notification/template  
2. Verified incomplete student hitting student dashboard routes is redirected to onboarding  
3. Draft save + resume restores step and data  
4. Submit without required uploads fails; full submit sets `profile_completed_at` and `documents_status = pending`  
5. Completed + pending cannot apply; approved can  

## Key touchpoints in existing codebase

- `app/Actions/Fortify/CreateNewUser.php` — assign `student` role  
- `app/Models/User.php` — `MustVerifyEmail`, relations to profile  
- `routes/web.php` — onboarding route + middleware on `student.*`  
- Custom verify-email notification registration  
- Student Livewire portal (`Applications`, etc.) for apply gate  
- New migrations/models under `database/migrations` and `app/Models`

## Success criteria

- New Student cannot use the portal until email is verified and onboarding is submitted  
- Verification email is branded and readable on mobile  
- Incomplete drafts are resumable  
- Browse vs Apply soft unlock matches the documents approval state  
