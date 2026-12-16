# Academic cohort routines (Courses + Calendar) — design

**Date:** 2026-12-11  
**Status:** Superseded for admin/student binding by `2026-12-11-academic-season-model-design.md` (season model). Keep for historical slice 1–3 notes until migrated.  
**Approach:** Cohort-centric catalog + intake semester dates + official CSV routines; CO-approved exceptions; student-confirmed availability; employers see schedule (no location) + free windows

## Goal

Let each institute manage degree types, programs, intakes (sessions), and semester date plans. Career Office uploads an official class routine (CSV/XLSX template) per intake-semester. After email verification, students must bind themselves to Degree → Program → Intake. The official routine **suggests** free time; the student **confirms availability windows**. Job matching requires those windows to **fully cover** the shift. Weekly hour limit comes from the student profile (`max_weekly_hours`, default 20), not from AcademicPeriod or legal rules. Employers see semester label, course titles, day/times, and free windows — never location. Students are told at apply that their schedule will be shared with that employer.

## Decisions locked

| Topic | Choice |
|---|---|
| Architecture | Approach A — cohort academic model |
| Routine ownership | Official for whole Program + Intake + Semester cohort |
| Student edits | Request exception only; Career Office approves/rejects |
| Free time | Official routine suggests free windows; student confirms **availability windows** used for matching |
| Job match | Availability windows must **fully cover** the shift |
| Weekly hours | `student_profiles.max_weekly_hours` (default **20**); not AcademicPeriod / legal rule tables |
| First-semester | **Do not** add a derived first-semester condition from intake plan |
| Semester resolution | From the **job’s start date** (business timezone), not “today” |
| Job spanning semesters | If the job runs into a semester with no published routine, show a plain note |
| Fail closed | Only `break` and `no_classes` with no slots count as free. A **teaching** semester with **no upload** blocks apply: “Your routine has not been published yet” |
| Overlapping semesters | **Reject** overlapping date rows on the same intake |
| After last semester | Date after the last semester end → studies finished |
| Gap between semesters | Treated as a **break** (no classes) |
| Employer visibility | Semester label, course title, day, times, free windows — **never location** |
| Apply disclosure | Tell the student their schedule will be shared with that employer |
| Pending exception | Matching / employer view still use official routine until approved |
| Upload format | CSV first; same columns via downloadable Excel template |
| Upload safety | Size + row limits; reject cell values starting with `=`, `+`, `-`, or `@` |
| Re-upload | Replaces official slots; flag approved exceptions that no longer match; notify students and staff about open applications / accepted jobs that now clash |
| Empty teaching upload | Zero rows after headers is a published empty routine (allowed for teaching only when explicitly published) |
| Unpublished teaching | No `SemesterRoutine` row yet → fail closed on apply |
| Existing calendar | `AcademicTerm` / `AcademicPeriod` may remain for display/other uses; **not** the source of weekly hour limits |
| Self-drawn grid | Keep working as **fallback until slice 4 tests pass**; then cohort effective schedule (+ availability) becomes source of truth |
| Build now | Slices **1–3** only |
| Commit | Do not commit unless explicitly asked |

## Example (NUP)

- Degree: MSc  
- Program: Information Systems & Digital Innovation  
- Intake: Oct 2025  
- Semesters: Sem 1 Oct 2025–Jan 2026 (teaching + published routine); Sem 2 Feb–May 2026 (teaching + routine); gap or explicit summer break Jun–Sep 2026; Sem 3 Oct 2026–Jan 2027 (`no_classes` or teaching with published empty routine)  
- Job starting 11 Dec 2026 → resolve Sem 3 for clash/availability; hour check uses student’s `max_weekly_hours`

## Out of scope (this design / later slices)

- Live SIS / Moodle sync  
- Excel macros beyond flat template  
- Per-elective personal timetables without exception flow  
- Derived first-semester condition  
- Using AcademicPeriod for weekly hour caps  
- Slices 4–6 implementation until 1–3 are done (except keeping self-drawn fallback)

## Data model

### Catalog (per institution)

- **DegreeType** — `institution_id`, name, sort_order  
- **Program** — `institution_id`, `degree_type_id`, name, optional department label, `is_active`  
- **Intake** — `program_id`, label (e.g. Oct 2025), optional `starts_on`, `is_open` (students may select), `is_closed`/archived as needed  
- **IntakeSemester** — `intake_id`, label, kind (`teaching` \| `break` \| `no_classes`), `starts_on`, `ends_on`, `sort_order`  
  - Validation: no overlapping `[starts_on, ends_on]` on the same intake  
  - Gaps between semesters ⇒ treat as break when resolving  
  - Date after last semester end ⇒ studies finished  

### Routines

- **SemesterRoutine** — `intake_semester_id` (unique), `uploaded_by`, `original_filename`, `uploaded_at`, optional checksum  
- **RoutineSlot** — `semester_routine_id`, `day`, `start_time`, `end_time`, optional `course_code`, `course_title`, optional `location` (stored for CO/student; **never shown to employers**)  

### Student

- **StudentProfile**: `degree_type_id`, `program_id`, `intake_id` (required after email verify / onboarding); `max_weekly_hours` unsigned smallint default **20**  
- **AvailabilityWindow** (slice 4+): student-confirmed windows suggested from free gaps in the official routine; matching requires full cover of the job shift  
- **ScheduleException**: request → CO approve/reject; only approved affect effective class slots; on routine re-upload, approved exceptions that no longer match are **flagged** for review  

### Resolve semester for a job

`resolve_semester(intake, job_starts_on)`:

1. If `job_starts_on` is after the intake’s last semester `ends_on` → **studies finished**  
2. If it falls inside an IntakeSemester range → that semester  
3. If it falls in a **gap** between semesters → synthetic **break** (free for class purposes)  
4. If before first semester → out of plan / not started (block with plain message)

For a job whose date range spans into another semester: resolve primary from **start date**; if a later portion hits a teaching semester with no published routine, show a **plain note** (do not silently treat as free).

### Fail closed / free rules

| Situation | Apply / match |
|---|---|
| `break` or `no_classes` (no slots needed) | Free for class clash |
| `teaching` + published routine (slots or empty) | Use slots; empty published = no classes |
| `teaching` + **no** SemesterRoutine yet | **Block** apply: “Your routine has not been published yet” |
| Studies finished | Plain message; no student-job class match as active student |

### Effective class slots (for schedule display / later clash)

1. Resolve semester from **job start date** (or “today” only for student dashboard current view)  
2. If break / gap / no_classes → no class slots  
3. If teaching without published routine → unpublished (fail closed)  
4. Else official RoutineSlots ± approved (non-flagged) exceptions  

Matching for work times (slice 4+): use **confirmed availability windows**, which must fully cover the shift — not “absence of class” alone.

## CSV / Excel template

| column | example | required |
|---|---|---|
| `day` | `Mon` | yes |
| `start_time` | `10:00` | yes |
| `end_time` | `12:00` | yes |
| `course_code` | `ISDI501` | no |
| `course_title` | `Research Methods` | no (recommended) |
| `location` | `Room B12` | no (CO/student only) |

Upload safety:

- Max file size and max data rows (config; e.g. 1 MB / 500 rows — exact numbers in plan/config)  
- Reject any field value that, after trim, starts with `=`, `+`, `-`, or `@`  
- All-or-nothing validation  
- Re-upload replaces slots; then: flag mismatched approved exceptions; notify affected students + Career Office staff about open applications / accepted jobs that now clash with the new official slots  

## Student onboarding (slice 2)

After email verification, require:

1. Degree type  
2. Program (filtered)  
3. Intake (open intakes only)  

Consistent with institution. `max_weekly_hours` defaults to 20 (editable later if product allows).

## Employer visibility (slice 6; rules locked now)

Show: semester label, course **title**, day, times, free windows.  
Never: location, course room maps.  
At apply: disclose that schedule will be shared with that employer.

## Build slices

1. **Catalog + intake plan CRUD** — models, overlap validation, Courses UI  
2. **Student academic onboarding** — degree/program/intake (+ `max_weekly_hours` default 20)  
3. **CSV routine upload** — template, limits, formula rejection, replace, exception flagging hooks, clash notifications  
4. Effective schedule + availability confirmation + compliance (retire self-drawn as source of truth after tests pass)  
5. Exception request + CO approval UI  
6. Employer schedule + free-time view + apply disclosure  

**Now building: 1–3.** Self-drawn timetable remains fallback until slice 4 passes.

## Success criteria (slices 1–3)

- CO can CRUD degree types, programs, intakes, non-overlapping semesters  
- Overlapping semester dates rejected  
- Student onboarding requires degree → program → intake  
- CSV upload publishes routine with safety checks; re-upload replaces slots  
- Teaching semester without routine is distinguishable from published-empty  
- Related feature tests pass with raw output  

## Self-review

- Supervisor rulings reflected: profile hour cap, availability cover, no derived first-semester, fail closed, job-start semester resolution, overlap/gap/finished rules, employer fields, apply disclosure, re-upload side effects, upload safety  
- Slices 1–3 scoped for immediate build; 4–6 specified but not implemented yet  
- Self-drawn fallback explicit until slice 4  

## Supersedes / updates

- Updates privacy and hour-cap stance vs `2026-12-09-student-schedule-compliance-design.md`  
- Fills Institute Courses shell in `CURSOR_CONTEXT.md`  
