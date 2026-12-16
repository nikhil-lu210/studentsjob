# Applications and Hiring Pipeline — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Persist real student applications and a short employer hiring pipeline (view → shortlist → reject/offer → accept/decline), with fail-closed compliance at apply/offer/accept, Career Office internship confirmation, and a cross-employer active-hours total.

**Architecture:** One `job_applications` row per student×listing with a short status enum; offer fields live on that row; internship uses `Accepted` + `internship_awaiting_confirmation`; weekly cap adds self-declared outside hours + active platform hours; status changes go through Actions that activity-log and run under DB transactions / unique constraints for races.

**Tech Stack:** Laravel 13, Livewire 4, PHPUnit, Spatie activitylog, existing ComplianceChecker / EvaluateListingCompliance, portal Blade.

**Spec:** `docs/superpowers/specs/2026-12-09-applications-hiring-pipeline-design.md`

## Global Constraints

- Do **not** commit unless the user explicitly asks
- Pause for product-owner review when the build is done; do not push
- No passport/residence numbers or document paths on employer summary screens
- Employers see only applicants of their own listings
- Students never see other applicants
- Compliance decisions only at apply, offer, accept — never on page view
- Fail-closed compliance remains; WeeklyHourCap must include **active** platform hours
- Withdraw only in Submitted / Viewed / Shortlisted
- Listing hours/days/times immutable once any application exists
- Remove `student_applications.live` and the not-live / not-persisted apply messages
- Synthetic data only; activity-log every status change with causer
- Run focused PHPUnit + `vendor/bin/pint --dirty` before claiming done

## File map

| File | Responsibility |
|---|---|
| `database/migrations/*_create_job_applications_table.php` | Applications + unique (student, listing) + offer fields |
| `app/Enums/ApplicationStatus.php` | Short status list |
| `app/Models/JobApplication.php` | Model, scopes (`activeForHours`, for employer listing) |
| `app/Support/Applications/ActivePlatformHours.php` | Sum active offered/accepted hours for a student |
| `app/Support/Compliance/ComplianceChecker.php` | Cap = outside + active platform + this listing/offer |
| `app/Enums/ComplianceDecisionContext.php` | Add `Offer` |
| `app/Actions/Student/ApplyToJob.php` | Persist application + note; remove live/not-persisted stubs |
| `app/Actions/Student/WithdrawApplication.php` | Withdraw if allowed |
| `app/Actions/Student/AcceptOffer.php` / `DeclineOffer.php` | Accept (internship awaiting flag) / decline |
| `app/Actions/Employer/MarkApplicationViewed.php` | First open → Viewed |
| `app/Actions/Employer/ShortlistApplication.php` | Shortlist |
| `app/Actions/Employer/RejectApplication.php` | Template reason reject |
| `app/Actions/Employer/MakeOffer.php` | Offer + compliance + cap race-safe |
| `app/Actions/Institute/ConfirmInternshipMatch.php` / `RejectInternshipMatch.php` | CO internship gate |
| `app/Actions/Employer/SaveJobListing.php` | Block schedule edits when applications exist |
| `app/Livewire/Student/JobShow.php` + blade | Real apply form (note) |
| `app/Livewire/Student/Applications.php` + blade | Real list + timeline |
| `app/Livewire/Student/Offers.php` + blade | Accept / decline screen |
| `app/Livewire/Employer/Applicants.php` (+ listing applicants UI) | Filter, summary, actions |
| `app/Livewire/Institute/InternshipMatches.php` | Confirm/reject pending internships |
| `app/Livewire/Institute/StudentFirstSemester.php` or Filament reuse | First-semester confirm list |
| `config/student_applications.php` | Remove or empty live switch; reject templates |
| Routes under student/employer/institute | Wire new pages |
| Tests under `tests/Feature/Student|Employer|Institute/` | Apply, duplicate, pipeline, cap race, two-employer hours, schedule lock |

---

### Task 1: Schema, enum, model, active-hours helper

**Files:** migration, `ApplicationStatus`, `JobApplication`, factory, `ActivePlatformHours`

**Produces:**
- Unique index on `(student_profile_id, job_listing_id)`
- Statuses: `submitted`, `viewed`, `shortlisted`, `offered`, `accepted`, `declined`, `rejected`, `withdrawn`
- Columns: `note`, `rejection_reason`, `offered_hours_per_week`, `offer_starts_on`, `internship_awaiting_confirmation` (bool, default false), timestamps as needed
- `ActivePlatformHours::forProfile(StudentProfile): int` sums `offered_hours_per_week` (fallback listing hours) where status=accepted AND NOT internship_awaiting_confirmation

- [ ] Write failing unit/feature test for active hours (internship awaiting excluded; confirmed included)
- [ ] Migrate + implement model/helper
- [ ] Tests pass

---

### Task 2: Compliance cap includes platform hours + Offer context

**Files:** `ComplianceChecker`, `ComplianceDecisionContext`, `EvaluateListingCompliance` callers

**Produces:**
- Weekly cap proposed hours = outside + active platform + **this** listing/offer hours (parameterise offer hours when evaluating an offer)
- Context enum adds `Offer`
- View path still `persist: false`

- [ ] Failing test: two active accepted jobs from different employers leave remaining capacity; third offer that exceeds cap blocks
- [ ] Failing test: two accepted under-cap jobs from different employers both pass
- [ ] Implement checker changes
- [ ] Tests pass

---

### Task 3: Apply + withdraw (replace live switch)

**Files:** `ApplyToJob`, `WithdrawApplication`, JobShow Livewire/blade, config cleanup, ApplyAuthorization/JobShow/Compliance tests

**Produces:**
- Apply creates `submitted` row with sanitised note; compliance persist Apply; unique constraint handles duplicate race
- Withdraw only from submitted/viewed/shortlisted
- Remove NOT_LIVE / NOT_PERSISTED messages and `student_applications.live`

- [ ] Failing tests: successful apply; duplicate blocked; withdraw allowed/forbidden after offer
- [ ] Implement
- [ ] Update obsolete live-switch tests
- [ ] Tests pass

---

### Task 4: Employer pipeline actions + listing schedule lock

**Files:** MarkViewed, Shortlist, Reject, MakeOffer; Applicants Livewire; `SaveJobListing` lock; Employer tests

**Produces:**
- Scoped to employer’s listings; summary without docs/IDs
- Viewed on first summary open
- Reject templates from config
- MakeOffer: hours ≤ listing hours, compliance Offer context, lock student row for cap race
- Schedule fields immutable when `job_applications` exist for listing

- [ ] Failing tests: scope, viewed once, offer, concurrent over-cap offers, schedule lock
- [ ] Implement
- [ ] Tests pass

---

### Task 5: Student Offers + Applications UI; accept/decline

**Files:** `AcceptOffer`, `DeclineOffer`, Applications + Offers Livewire, routes

**Produces:**
- Accept runs compliance Accept context; non-internship hours active immediately; internship sets awaiting confirmation
- Decline → declined
- Applications page shows timeline from status + activity (plain labels)

- [ ] Failing tests: accept/decline; internship awaiting excluded from hours until confirm
- [ ] Implement
- [ ] Tests pass

---

### Task 6: Career Office internship confirm + first-semester screen

**Files:** Confirm/Reject internship actions; Institute Livewire pages; wire nav

**Produces:**
- Confirm clears awaiting → hours active
- Reject → rejected with reason; hours never count
- Simple first-semester list/toggle (may reuse Filament toggle + a plain institute list)

- [ ] Failing tests: confirm activates hours; reject does not
- [ ] Implement
- [ ] Tests pass

---

### Task 7: Full suite, pint, pause for review

- [ ] `php artisan test`
- [ ] `vendor/bin/pint --dirty`
- [ ] Update `docs/CURSOR_CONTEXT.md` maturity notes for Applications / Offers / Applicants
- [ ] Update spec status to Building/Built pending review
- [ ] **Stop. Do not commit. Paste test summary for review.**
