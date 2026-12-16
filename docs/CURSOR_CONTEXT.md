# Cursor project context — NUP Student Jobs

**Purpose:** Hand-off notes for future Cursor sessions. This file describes what the product is, which features/pages exist and how mature they are, what Cursor has already built, and the conventions / constraints agents should preserve.

**Last updated:** 2026-12-11 (employer self-registration + institute collaboration)  
**Primary branch for recent work:** `develop`  
**Working environment:** Laragon on Windows (`c:\laragon\www\studentsjob`), local host often `studentsjob.test`

---

## 1. What this project is

**NUP Student Jobs** is a research prototype: an institutionally verified student employment platform for Neapolis University Pafos (NUP) and Paphos employers.

Core idea: the university is the trust intermediary. Students get institutional verification; employers are vetted; legal work-hour / eligibility rules should eventually be enforced in software.

This is also an MSc dissertation artefact (Design Science Research). **All demo and test data is synthetic.** Treat identifiers (passport, residence docs) as production-sensitive even when fake.

Canonical product vision lives in [`README.md`](../README.md). Note: parts of the README still describe an earlier stack (Laravel 12 / Livewire 3 / Breeze / Filament 3). **Trust the code and this file for current stack.**

---

## 2. Current tech stack (as implemented)

| Layer | Choice |
|---|---|
| Framework | **Laravel 13** (PHP 8.3+) |
| Auth | **Laravel Fortify** + email verification |
| UI | Blade + **Livewire 4** + Tailwind + Flux (onboarding later switched some Flux inputs to native for reliability) |
| Roles | `spatie/laravel-permission` |
| Staff review | **Filament** (Career Services / Superadmin document approve–reject) |
| Audit | `spatie/laravel-activitylog` (privacy-safe; no plaintext passport/residence numbers) |
| Opaque job URLs | `vinkla/hashids` (`JobIdEncoder`, `config/hashids.php` connection `jobs`) |
| Identifier uniqueness | HMAC via `IDENTIFIER_HASH_KEY` (not `APP_KEY`) |
| Testing | PHPUnit feature tests under `tests/Feature/Student/` |
| Formatting | Laravel Pint |

Roles in code (`App\Enums\Role`): `superadmin`, `institute`, `employer`, `student`, `alumni`.

Portal route prefixes: `/student`, `/employer`, `/institute`, `/admin`, plus Filament staff panel at `/staff`.

---

## 3. Features & pages already done

**Maturity legend**

| Tag | Meaning |
|---|---|
| **Real** | Backed by DB models, gates, and tests; production-shaped behaviour |
| **UI + demo** | Real Livewire page with polished portal UI, but data from `DemoCatalog` (not persisted) |
| **Shell** | Route + portal chrome exists; demo drawers / placeholder content |

### 3.1 Auth & account (Real)

| Page / feature | Route | Status |
|---|---|---|
| Login | `/login` | Real (Fortify) |
| Register | `/register` | Real — student: institute select + locked domain email group (`email_local` + institute domain); persists `users.institution_id` and early `student_profiles` row with `student_id`; **employer:** required phone, preferred institutes (Select2 multi, ≥1), `employers.approval_status = approved` at create, pending `employer_institution` pivot rows, post jobs after email verify only (see [`2026-12-11-employer-self-registration-collaboration-design.md`](superpowers/specs/2026-12-11-employer-self-registration-collaboration-design.md)); institute self-register creates inactive institution + domain + `institute` user (pending Super Admin `is_active`) |
| Verify email | `/email/verify` + branded mail | Real |
| Forgot / reset password | Fortify routes | Real |
| Confirm password | auth views | Real |
| Two-factor challenge | Fortify + settings | Real (starter-kit surface) |
| Settings → Profile | `/settings/profile` | Real — student email changes use the same university-domain gate |
| Settings → Appearance | `/settings/appearance` | Real |
| Settings → Security (password / 2FA) | `/settings/security` | Real |
| Delete account (+ student data purge) | settings delete form | Real for student purge path |
| Role-based dashboard redirect | `/dashboard` | Real → sends user to their portal overview |

### 3.2 Public site

| Page / feature | Route | Status |
|---|---|---|
| Marketing / home | `/` (`Home\Index`) | **UI + demo** — audience toggles, demo jobs, job drawer (not Hashids student detail) |

### 3.3 Student portal — features that are Real

| Feature | Notes |
|---|---|
| Email verify → force onboarding | Incomplete profiles cannot enter portal routes |
| Onboarding wizard (6 steps) | Identity → Education → Experience → Skills → Contact → Review; save/resume |
| Profile tables | `student_profiles`, educations, experiences, skills, pivot |
| Config-driven identity docs | `config/student_documents.php` by `cypriot` / `eu` / `third_country` |
| Private document uploads | Opaque filenames; student download of own files |
| Soft unlock / apply gate | Browse after complete; apply only if `documents_status = approved` |
| Document re-open | New applications blocked; active placements not unwound |
| Identifier privacy | Encrypted + HMAC (`IDENTIFIER_HASH_KEY`); uniqueness without leaking numbers |
| Current enrolment | profile `degree_type_id` / `program_id` / `academic_session_id` / `start_year` |
| Activity log (privacy-safe) | Profile/document events without plaintext IDs |
| Staff approve / reject | Filament at `/staff` + staff document download |
| University email domain gate | Self-register + student profile email; exact host on `institutions.domain`; Super Admin manages institutions in Filament |
| Job detail by Hashids | `/student/jobs/{hash}` full page; apply gated; compliance result with plain-language reason |
| DB job listings + sectors | `job_listings` / `sectors`; student browse from DB; `DemoCatalog::jobs()` unused on student Jobs/Overview/detail |
| Class timetable | `/student/schedule` — weekly grid + outside hours; private to student |
| Compliance engine | DB rule sets; view advisory (no decision saved); enforce + save at apply / offer / accept; weekly cap includes active platform hours |
| Applications + hiring | Real `job_applications` pipeline; Offers screen; employer applicants; CO internship confirm + first-semester flags |

### 3.4 Student pages (routes)

| Page | Route | Name | Status | Notes |
|---|---|---|---|---|
| Onboarding | `/student/onboarding` | `student.onboarding` | **Real** | Dedicated `layouts.onboarding` |
| Overview / dashboard | `/student` | `student.overview` | **Mixed** | Real profile/docs banners + apply gate; recommended jobs from `job_listings` (published + recommended + eligible) |
| Jobs list | `/student/jobs` | `student.jobs` | **Real/Mixed** | Paginated published `job_listings` + sector relation; Hashids links; locked cards have no link; apply not on this page |
| Job detail | `/student/jobs/{hash}` | `student.jobs.show` | **Real** | Hashids detail; apply with short note; compliance advisory on view |
| Applications | `/student/applications` | `student.applications` | **Real** | Status list + withdraw (pre-offer) |
| Offers | `/student/offers` | `student.offers` | **Real** | Accept / decline open offers |
| Credentials / work-right | `/student/credentials` | `student.credentials` | **UI + demo** | Seal / credential presentation with demo data |
| Career office | `/student/office` | `student.office` | **Shell / UI + demo** | Portal page with demo-style content |
| Own document download | `/student/documents/{profile}/{kind}` | `student.documents.download` | **Real** | Authorized private file download |

### 3.5 Staff / Career Services (Filament)

| Page / feature | Route | Status |
|---|---|---|
| Staff panel | `/staff` | **Real** (Filament) |
| Document review list | `/staff/student-profiles` (Filament resource) | **Real** — navigation label “Document review” |
| View profile + Approve / Reject | Filament view page | **Real** |
| Institutions | `/staff/institutions` | **Real** — Super Admin only; one domain per institute; active toggle; domain change rewrites matching emails |
| Staff document download | `/staff/student-documents/{profile}/{kind}` | **Real** |

### 3.6 Employer portal

| Page | Route | Status |
|---|---|---|
| Overview | `/employer` | **Real** — rejected / suspended / approved states; optional muted banner when pending institute collaborations; Post a job when approved + verified |
| Jobs | `/employer/jobs` | **Real** — own listings; publish / pause / close |
| Post / edit job | `/employer/jobs/create`, `/employer/jobs/{hash}/edit` | **Real** — draft, preview, publish after email verify (`approval_status = approved` at register; no institute Accept required to post) |
| Candidates / Institutes / Office | existing routes | Still UI + demo shells; gated behind `employer.approved` middleware |

**Employer self-reg + collaboration:** pivot `employer_institution` (`EmployerInstitution`, `EmployerInstitutionStatus`); institutes notified on `Verified` only (`SendEmployerCollaborationRequests`). Spec: [`2026-12-11-employer-self-registration-collaboration-design.md`](superpowers/specs/2026-12-11-employer-self-registration-collaboration-design.md). Account **reject/suspend** is Super Admin only (`/admin/employers`); `/institute/employers` is **collaboration** Accept/Reject only (see Employers row). Posting no longer waits on Career Office KYB for new self-registrations.

### 3.7 Institute (Career Services Livewire portal)

| Page | Route | Status |
|---|---|---|
| Dashboard | `/institute` | **Real** — pending-activation banner; action count cards → Approvals |
| Approvals → Students | `/institute/approvals/students` | **Real** — pending documents; `StudentDocumentReviewer` |
| Approvals → Employers | `/institute/approvals/employers` | **Real** — collaboration Accept/Reject |
| Approvals → Internships | `/institute/approvals/internships` | **Real** — confirm/reject; institution-scoped |
| Approvals → Reported | `/institute/approvals/reported` | **Real** — reported listings; unpublish only if Career Office posted the listing |
| Students | `/institute/students` | **Real** — searchable institution registry |
| Employers | `/institute/employers` | **Real** — accepted collaborations; suspend |
| Vacancies | `/institute/vacancies`, `/create`, `/{hash}/edit` | **Real** — Active/Paused/Closed; post on behalf of accepted employers; publish/unpublish only Career Office–created listings (`posted_by_institution_id`) |
| Applications | `/institute/applications` | **Real** — read-only tracker |
| Reports | `/institute/reports` | **Real** — CSV exports (no ID docs); activity-logged |
| Academic calendar | `/institute/academic/calendar` | **Real** — `AcademicTerm` / periods CRUD |
| Courses | `/institute/academic/courses` | Shell — empty state only |
| Settings (profile / domains / staff) | `/institute/settings/*` | **Real** |
| Compliance rules | `/institute/compliance` | **Real** — read-only rule sets |

Legacy redirects: `/institute/registry` → students; `/institute/audit` → compliance; `/institute/internships` → approvals/internships; `/institute/jobs` → vacancies (or reported approvals if `?filter=reported`).

Filament `/staff` still has extended admin tools; institute portal is the Career Office day-to-day UI.

### 3.8 Superadmin Livewire portal

| Page | Route | Status |
|---|---|---|
| Overview | `/admin` | UI + demo |
| Institutes | `/admin/institutes` | UI + demo |
| Employers | `/admin/employers` | **Real** — same approve / reject as institute |
| Students | `/admin/students` | UI + demo |
| Jobs | `/admin/jobs` | **Real** — unpublish oversight |
| Governance | `/admin/governance` | UI + demo |

### 3.9 Data model already in DB

**Real student domain models:** `User`, `StudentProfile`, `StudentEducation`, `StudentExperience`, `Skill`, `StudentSkill`, `Sector`, `JobListing`, `Institution` (single `domain` column), plus Spatie permission + activity log tables.

**Employer collaboration:** `employer_institution` pivot links employers to preferred institutes with `pending` / `accepted` / `rejected` status.

**Not built yet as domain tables:** Surveys (Laravel queue table remains `jobs`; vacancies are `job_listings`). Employer posting + compliance timetable/rules are real; `job_applications` pipeline is real for student apply.

### 3.10 Demo catalog surfaces (shared fake data)

`App\Support\Demo\DemoCatalog` currently feeds: jobs, applications, candidates, employers, institutes, students, audit logs — used across student browse pages and all employer/institute/admin shells.

---

## 4. What Cursor has done so far

Work was driven through Superpowers-style **design specs → plans → implementation commits**, mostly on the **Student** path. Employer / Institute / Admin areas still largely use **demo catalog / shell Livewire pages**.

### 4.1 Foundation (pre-onboarding Cursor work)

- Dynamic roles & permissions feature (`Feature/dynamic-roles permissions` merged toward `develop`).
- Multi-role Livewire portal shells (Student, Employer, Institute, Admin) with shared portal layout, demo data (`DemoCatalog`), drawers on many non-student screens.
- Cleanup of older unrelated HTML/ML notebook artefacts from the repo history.

### 4.2 Student onboarding + hardening (major Cursor delivery)

**Specs / plans**

- [`docs/superpowers/specs/2026-11-30-student-onboarding-design.md`](superpowers/specs/2026-11-30-student-onboarding-design.md)
- [`docs/superpowers/plans/2026-11-30-student-onboarding-hardening.md`](superpowers/plans/2026-11-30-student-onboarding-hardening.md)

**Approach chosen with the user**

- Livewire multi-step wizard (not a separate SPA).
- Save/resume drafts.
- Soft unlock after profile complete: **browse OK**, **apply only after document approval**.
- Config-driven identity documents by `student_status` (`cypriot` / `eu` / `third_country`).
- Greenfield + harden (server gates, encrypted identifiers, private files, staff review, retention).

**Implemented behaviour**

1. Register → Spatie role `student` → custom branded verify-email → `/student/onboarding`.
2. Mandatory wizard steps: identity/docs, education, experience, skills, contact.
3. `EnsureStudentProfileComplete` middleware on student portal HTTP + Livewire allow-list so drafts/uploads work.
4. `StudentCanApply` Gate (`student-can-apply`) blocks new applications until `documents_status === approved`.
5. Document rules live only in `config/student_documents.php`.
6. Passport / residence numbers: encrypted casts + HMAC hashes (`IDENTIFIER_HASH_KEY`); generic uniqueness error copy.
7. Private disk uploads with opaque filenames; student + staff download routes.
8. Filament staff approve/reject for Career Services / Superadmin.
9. Document re-open: blocks **new** applications only; does not unwind active placements.
10. Current enrolment = profile degree/program/session/year (education history is separate; no NUP flag required).
11. Privacy-safe activity logging.
12. Account deletion purges student data / orphan files.
13. Onboarding UI polish (native inputs where Flux was invisible; dedicated onboarding layout; step navigation / progress).

**Key commits (representative)**

- `9e770b4` profile-complete gates + apply authorization  
- `7ba7a12` identifier hashing with dedicated secret  
- `e7b5fa1` / `754e319` config-driven document rules  
- `e6eda3f` private document storage  
- `9a14170` Filament staff review  
- `4a12907` document re-open vs applications  
- `d49040c` purge on account delete  
- `403c3dc` wizard completion + security gap fixes  
- `eb080e3` onboarding step navigation / progress  

**Tests:** broad coverage under `tests/Feature/Student/` (gates, wizard, uploads, review, identifiers, activity log privacy, apply auth, account deletion, etc.).

### 4.3 Student job detail page (latest Cursor delivery)

**Specs / plans**

- [`docs/superpowers/specs/2026-12-09-student-job-detail-page-design.md`](superpowers/specs/2026-12-09-student-job-detail-page-design.md) — status: Implemented  
- [`docs/superpowers/plans/2026-12-09-student-job-detail-page.md`](superpowers/plans/2026-12-09-student-job-detail-page.md)

**Decision:** full page (not modal/drawer); opaque Hashids URL; same page from Jobs list and Overview.

**Implemented**

- Route: `GET /student/jobs/{hash}` → `App\Livewire\Student\JobShow` (`student.jobs.show`).
- `App\Support\Jobs\JobIdEncoder` encodes catalog ids like `JOB-1001` → Hashids (never put raw `JOB-####` in the path).
- Jobs + Overview cards navigate with `wire:navigate`; student job drawers removed.
- `DemoCatalog` jobs expanded with `description`, `responsibilities`, `requirements`.
- Apply on show page uses existing `ApplyToJob` + `StudentCanApply`.
- Invalid hash → 404.
- Tests: `tests/Feature/Student/JobShowTest.php`.

**Commit:** `7047492` `feat(student): open jobs on Hashids detail page instead of drawer`

---

## 5. Architecture Cursor should keep in mind

### Student access ladder

```
Register (role: student)
  → Email verified
  → Complete onboarding wizard (profile_completed_at)
  → Browse portal
  → documents_status = approved → may apply to jobs
```

### Soft unlock

- Incomplete profile → forced to `/student/onboarding` (except allow-listed Livewire/auth/doc routes).
- Complete + docs pending/rejected → browse OK; apply blocked with clear messaging (`StudentCanApply::APPLY_BLOCKED_MESSAGE`).
- Rejected docs can show reason; student can re-upload / resubmit.

### Jobs / applications status

- Student Jobs / Overview / detail read published `job_listings` (open-to-students rule + business timezone for `ends_on`).
- `DemoCatalog::jobs()` is unused on those student pages; other portals may still use DemoCatalog.
- Apply persists `job_applications` (unique per student×listing); employer applicants at `/employer/jobs/{hash}/applicants`; CO internship confirm at `/institute/internships`.

### Design tokens / UI

- Student portal uses ink / paper / hairline / subtle tokens and mono labels.
- Prefer matching existing portal components (`x-ui.*`, `x-student.*`, layouts) over inventing a new visual system.
- For new branded marketing surfaces, follow the user’s frontend design rules; for portal work, **preserve the established portal language**.

### Privacy / security invariants

- Never log plaintext passport or residence numbers.
- Never hard-code document requirements outside `config/student_documents.php`.
- HMAC uses `IDENTIFIER_HASH_KEY`.
- Job public URLs use Hashids, not sequential or raw catalog ids.
- Synthetic data only in demos/tests.

### Required env

```
IDENTIFIER_HASH_KEY=   # required; generate a dedicated 32-byte hex secret
# HASHIDS_JOBS_SALT=   # optional; defaults to APP_KEY + :student-jobs
# REGISTRATION_SUPPORT_EMAIL= / REGISTRATION_SUPPORT_LABEL=  # app-wide rejected-email contact
# APP_BUSINESS_TIMEZONE=Asia/Nicosia  # listing calendar days; app timezone stays UTC
```

If `IDENTIFIER_HASH_KEY` is missing, onboarding uniqueness hashing fails — clear config after setting it.

---

## 6. Important paths

| Area | Path |
|---|---|
| Student Livewire | `app/Livewire/Student/` |
| Onboarding | `app/Livewire/Student/Onboarding.php` + views |
| Job detail | `JobShow.php`, `resources/views/livewire/student/job-show.blade.php` |
| Job id encoding | `app/Support/Jobs/JobIdEncoder.php` |
| Apply gate | `app/Support/Student/StudentCanApply.php` |
| Apply action | `app/Actions/Student/ApplyToJob.php` |
| University email gate | `app/Support/Auth/UniversityEmailGate.php`, `config/registration.php` |
| Institutions (Filament) | `app/Filament/Resources/Institutions/` |
| Document config | `config/student_documents.php` |
| Hashids | `config/hashids.php` |
| Demo jobs/apps | `app/Support/Demo/DemoCatalog.php` |
| Student routes | `routes/web.php` (`student.*` group) |
| Student tests | `tests/Feature/Student/` |
| Auth / registration tests | `tests/Feature/Auth/` |
| Design specs | `docs/superpowers/specs/` |
| Implementation plans | `docs/superpowers/plans/` |

---

## 7. What is intentionally not done yet

From onboarding / product specs (still open or later phases):

- Employer job posting → student apply persistence (applications table)
- Semester re-verification of university email; alumni self-registration path
- Weekly availability grid + match scoring
- ~~Full compliance engine~~ (prototype live: caps, sector, first-semester, class clash; rules unverified until Super Admin confirms)
- Employer / Institute onboarding flows; wire Admin Livewire institutes off DemoCatalog
- Survey / research export module
- Final Civil Registry / NUP document labels (working labels in config until confirmed)
- Replacing remaining drawers on Employer / Institute / Admin demo screens
- README stack section sync to Laravel 13 / Livewire 4 / Fortify / Filament 5

---

## 8. How Cursor has been working with the user

Typical loop on this project:

1. Clarify requirements (often multiple-choice approaches).
2. Write a design spec under `docs/superpowers/specs/`.
3. Get explicit user approval (“Yes” / “Approved”).
4. Write an implementation plan under `docs/superpowers/plans/`.
5. Implement (often task-by-task / subagent-driven for large hardening).
6. Add PHPUnit coverage for gates and critical paths.
7. Commit with focused `feat(student):` / `fix(student):` / `docs:` messages (user asked for commits as part of approved plans).

Do **not** invent large features without a short design pass when the change is behavioural. Do **not** commit unless the user (or an approved plan that includes a commit step) asks for it.

---

## 9. Quick “continue from here” checklist

When starting a new Cursor chat on this repo:

1. Read this file + the relevant spec under `docs/superpowers/specs/`.
2. Prefer extending Student flows that already have real models/gates over rewriting demo shells.
3. Keep soft-unlock semantics: browse ≠ apply.
4. Keep identifiers private and document rules config-driven.
5. For student job links, always go through `JobIdEncoder` / `student.jobs.show`.
6. Run targeted tests: `php artisan test --filter=Student` (or a specific `*Test`).
7. Run Pint on touched PHP: `vendor/bin/pint --dirty`.

---

## 10. One-line status

**Student Stage 1 is real:** approved university email register → verify email → mandatory onboarding → gated portal → staff document review → DB job listings + Hashids detail → class timetable + compliance check on view/apply. **Employer self-reg is real:** phone + preferred institutes → verify email → post without institute Accept; institutes see jobs only after collaboration Accept. Some Institute/Admin Livewire pages remain DemoCatalog. Filament `/staff` has document review, institutions/domains, academic calendar, and Super Admin compliance rules. Alumni path and surveys are not built yet.
