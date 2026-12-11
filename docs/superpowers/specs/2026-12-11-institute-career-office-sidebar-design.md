# Institute Career Office sidebar & pages

**Date:** 2026-12-11  
**Status:** Approved for build (user brief)  
**Commit:** Do not commit unless asked

## Goal

Replace the Institute Livewire portal IA with a Career Office–first sidebar (≤2 levels). Reuse real logic; prune demo/extra routes; keep every page and count scoped to the officer’s institution.

## Sidebar (order)

| Item | Reuse / build |
|---|---|
| **Dashboard** | Extend `Overview` with action counts |
| **Approvals** (badge = sum of children) | Group |
| → Students | Pending `documents_status` for this institution; approve/reject via `StudentDocumentReviewer` |
| → Employers | Pending `employer_institution` collaborations (current Employers Accept/Reject) |
| → Internship Confirmations | Existing `InternshipMatches` + confirm/reject actions; **add institution scope** |
| → Reported Listings | Existing Jobs reported filter / reports |
| **Students** | Registry → real search of institution students/profiles |
| **Employers** | Accepted collaborations; **Suspend** with note (scoped) |
| **Vacancies** | Jobs page → tabs Active / Paused / Closed; unpublish (already scoped) |
| **Applications & Placements** | New read-only tracker of applications for institution students |
| **Reports & Export** | CSV: students, applications, placements; activity-logged; no ID docs |
| **Academic Setup** | Group |
| → Academic Calendar | Livewire CRUD over existing `AcademicTerm` / periods for this institution |
| → Courses | Empty-state shell only (no Course model yet — no schema this pass) |
| → Class Routines | **Omit** (does not exist; clash check stays on student timetable) |
| **Settings** | Group |
| → Institution Profile | Name, support email/label (logo later if storage already easy) |
| → Allowed Email Domains | CRUD `InstitutionEmailDomain` for this institution |
| → Staff Users | List/add/remove users with `institute` role + this `institution_id` |
| **Compliance Rules** (optional) | Read-only view of rule sets; edit stays Super Admin / Filament |

## Removed / redirected

| Old | New |
|---|---|
| `institute.registry` | → `institute.students` |
| `institute.audit` | → `institute.compliance` (read-only) or remove |
| `institute.first-semester` | Fold into Students filters / remove route with redirect |
| `institute.internships` | → `institute.approvals.internships` |
| Demo-only nav children (KYB queues, term-time filters as fake badges) | Drop |

Keep old URLs as **redirects** where tests/bookmarks may hit them.

## UX rules

- One-line description under each page title (copy from product brief).
- Plain empty states + one clear action.
- Approvals + child badges from live counts.
- Active nav highlighted; open group stays expanded (`nav-item` already seeds `open` from active).
- Parent Approvals shows total badge.

## Security

- Server-side `institution_id` scope on every query, export, and mutation.
- Direct URL blocked for other institutions’ data; role `institute` (+ Super Admin where already allowed).
- CSV: no passport/residence numbers or document paths; activity-log each export.
- Domain and staff-user changes activity-logged.

## Out of scope

- New Course / ClassRoutine schema
- Changing student clash-check behaviour
- Editable compliance rules for institute
- Employer posting / collaboration product model (Accept still collaboration, not KYB gate for posting)

## Success

Sidebar matches the brief; unnecessary institute routes gone or redirected; badges real; related Feature tests green; click-through list delivered for review.
