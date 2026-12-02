# Student Onboarding + Revision-2 Hardening Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build greenfield Student email-verify + mandatory onboarding wizard and harden it per revision-2 (server-side gates, encrypted identifiers, config-driven documents, private files, staff review, retention).

**Architecture:** Fortify registration assigns `student`; custom verify email; Livewire multi-step onboarding with draft resume; `EnsureStudentProfileComplete` on HTTP + Livewire persistent middleware; `StudentCanApply` Gate for apply paths; private document storage with activitylog auditing; config-driven document requirements by `student_status`; minimal Filament Approve/Reject for Career Services / Superadmin.

**Tech Stack:** Laravel 13, Livewire 4, Fortify, Spatie Permission, Spatie Activitylog (install), Filament 4 (install), PHPUnit, Pint.

## Global Constraints

- Synthetic data only; treat identifiers as production-sensitive
- One git commit per numbered section (§1–§9); docs/README updates with final section or dedicated docs commit after §9
- No hard-coded document rules outside `config/student_documents.php`
- No plaintext passport/residence numbers in logs, activity log, or exception messages
- MySQL- and PostgreSQL-safe (no partial unique indexes)
- HMAC uses `IDENTIFIER_HASH_KEY`, not `APP_KEY`
- Generic uniqueness message: `These details could not be used. Please contact Career Services.`
- Livewire allow-list must not leave other student portal components unprotected

## Foundation (folded into §1 commit)

Create core schema/models/wizard skeleton so §1 gates are testable, including columns required by later sections where cheap to add upfront (nullable residence fields, hash columns, `documents_reviewed_by`, `documents_last_reviewed_file_hash`, `nup_current_key`).

---

### Task 1: Server-side enforcement (§1) + foundation

**Files:**
- Create: `database/migrations/*_create_skills_table.php`
- Create: `database/migrations/*_create_student_profiles_table.php`
- Create: `database/migrations/*_create_student_educations_table.php`
- Create: `database/migrations/*_create_student_experiences_table.php`
- Create: `database/migrations/*_create_student_skills_table.php`
- Create: `app/Models/{Skill,StudentProfile,StudentEducation,StudentExperience,StudentSkill}.php`
- Create: `app/Enums/StudentStatus.php`, `app/Enums/DocumentsStatus.php`
- Create: `app/Http/Middleware/EnsureStudentProfileComplete.php`
- Create: `app/Policies/StudentProfilePolicy.php` (viewOwnDocument)
- Create: `app/Support/Student/StudentCanApply.php` or Gate in `AppServiceProvider`
- Create: `app/Actions/Student/ApplyToJob.php` (stub apply path that authorizes)
- Create: `app/Livewire/Student/Onboarding.php` + `resources/views/livewire/student/onboarding.blade.php`
- Create: `app/Http/Controllers/Student/DocumentController.php` (own download stub)
- Create: `app/Notifications/VerifyEmail.php` + email markdown view
- Create: factories for User/StudentProfile
- Create: `tests/Feature/Student/OnboardingGateTest.php`, `ApplyAuthorizationTest.php`
- Modify: `app/Actions/Fortify/CreateNewUser.php` — assign `Role::Student`
- Modify: `app/Models/User.php` — relations, custom verify notification
- Modify: `app/Providers/FortifyServiceProvider.php` — `Livewire::addPersistentMiddleware([EnsureStudentProfileComplete::class])`
- Modify: `bootstrap/app.php` — alias middleware
- Modify: `routes/web.php` — onboarding + document route; middleware on student group
- Modify: `app/Livewire/Student/Applications.php` — call apply action / Gate

**Allow-list:** onboarding + its Livewire component, Livewire upload endpoints, logout, verification notice, signed `verification.verify`, resend, own document download. `/livewire/update` alone is NOT a free pass for other components — persistent middleware enforces profile complete on student portal components except Onboarding.

- [ ] **Step 1:** Install nothing yet for Filament/activitylog (later sections). Add migrations/models with revision-2 columns nullable where needed.
- [ ] **Step 2:** Implement middleware + persistent registration + Gate `StudentCanApply`.
- [ ] **Step 3:** Minimal Onboarding Livewire (enough to set draft / complete later sections fill steps).
- [ ] **Step 4:** Wire Applications `apply()` through Gate; reject 403 when pending.
- [ ] **Step 5:** Tests for redirect, Livewire bypass fail, allow-list.
- [ ] **Step 6:** Commit: `feat(student): enforce profile-complete gates and apply authorization`

---

### Task 2: One current NUP enrolment (§2)

**Files:**
- Modify: `StudentEducation` model — boot saving sets `nup_current_key` to `user_id` when `is_current_nup_enrolment`, else null; unique index on `nup_current_key`
- Modify: Onboarding education step — validate exactly one flag; save in DB::transaction
- Create: `tests/Feature/Student/CurrentNupEnrolmentTest.php`

- [ ] Implement model hook + validation + test + commit: `feat(student): enforce one current NUP enrolment via nup_current_key`

---

### Task 3: Safe activity logging (§3)

**Files:**
- Composer: `spatie/laravel-activitylog`
- Modify: StudentProfile LogsActivity with explicit `logOnly` safe attributes; `dontSubmitEmptyLogs()`
- Create: `app/Services/Student/DocumentAccessLogger.php`
- Create: `tests/Feature/Student/ActivityLogPrivacyTest.php`

- [ ] Install package, configure, wire document access logs, privacy test, commit: `feat(student): add privacy-safe activity logging for profiles and documents`

---

### Task 4: IdentifierHasher (§4)

**Files:**
- Create: `app/Services/Identifiers/IdentifierHasher.php`
- Create: `config/identifiers.php`
- Modify: `.env.example`, `README.md` (key rotation note)
- Modify: StudentProfile mutators / Onboarding validation uniqueness via hashes
- Create: `tests/Feature/Student/IdentifierUniquenessTest.php`

- [ ] Implement hasher (fail if key missing outside testing), wire uniqueness, commit: `feat(student): hash and normalize student identifiers with dedicated secret`

---

### Task 5: Status + config-driven documents (§5)

**Files:**
- Create: `config/student_documents.php`
- Modify: `StudentStatus` enum — `cypriot`, `eu`, `third_country`
- Modify: Onboarding identity step, completion rule, review summary
- Migration tweak if needed (nullable residence columns)
- Create: `tests/Feature/Student/DocumentRequirementsByStatusTest.php`

- [ ] Implement config map, wire validation, commit: `feat(student): drive identity documents from student_status config`

---

### Task 6: Private file handling (§6)

**Files:**
- Modify: `config/livewire.php` temporary upload disk private + cleanup
- Create: `app/Services/Student/StudentDocumentStorage.php`
- Modify: Onboarding draft save; rate limiter
- Migration: `documents_last_reviewed_file_hash` if not in §1
- Create: `tests/Feature/Student/DocumentUploadTest.php`

- [ ] Implement storage service + tests, commit: `feat(student): store onboarding documents privately with opaque names`

---

### Task 7: Staff document review (§7)

**Files:**
- Composer: `filament/filament` (minimal panel)
- Create: Filament StudentProfile resource + Approve/Reject actions
- Create: staff document download route + policy
- Modify: StudentProfile `documents_reviewed_by`
- Create: dashboard banner for rejection reason
- Create: `tests/Feature/Student/DocumentReviewTest.php`
- Note: Role enum has `institute` as Career Services — map staff roles to `superadmin` + `institute` unless a dedicated role is added

- [ ] Implement review path, commit: `feat(student): add staff document review and Filament approve/reject`

---

### Task 8: Account deletion + orphans (§8)

**Files:**
- Modify: `DeleteUserForm` / delete Action — purge profile graph + files; anonymise document-access activity
- Create: `app/Console/Commands/PurgeOrphanStudentDocuments.php` + schedule
- Create: `tests/Feature/Student/AccountDeletionTest.php`

- [ ] Implement purge + command, commit: `feat(student): purge student data on account delete and orphan files`

---

### Task 9: Document re-open vs placements (§9)

**Files:**
- Modify: Gate + UI copy on Applications/Overview
- Create: `tests/Feature/Student/DocumentReopenApplyGateTest.php` (placement test skipped + TODO)
- Modify: design doc + `README.md` Stage 1 / permission matrix

- [x] Implement copy + tests + docs, commit: `feat(student): document re-open blocks new applications only`
- [ ] Final: `php artisan test`, `./vendor/bin/pint --dirty`, summary for user

## Role mapping assumption

Career Services Officer → existing Spatie role `institute` (label: Institute Career Office). Super Admin → `superadmin`. If wrong, stop and ask before changing Role enum.
