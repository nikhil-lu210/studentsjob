# Academic season model — design

**Date:** 2026-12-11  
**Status:** Approved  
**Supersedes:** Year-labelled cohort intakes with hand-dated `IntakeSemester` rows in `2026-12-11-academic-cohort-routines-design.md` (season model replaces that admin flow)

## Goal

Simplify Career Office setup: fixed season months, only **Winter** (Oct start) and **Spring** (Feb start) intakes, program-defined teaching length, automatic current-semester resolution from the student’s start. Class routines must be **uploaded at the beginning of each teaching semester** and **expire when that semester ends** — never silently reused across years.

## Decisions locked

| Topic | Choice |
|---|---|
| Architecture | Fixed seasons + Winter/Spring + start year + program length |
| Season months | Oct–Jan teaching; Feb–May teaching; Jun–Sep break |
| Intake choices | **Winter** (starts October) or **Spring** (starts February) + **start year** |
| Semester counting | **Teaching only** (Oct–Jan and Feb–May); Jun–Sep never advances the counter |
| Program length | `programs.teaching_semester_count` (e.g. 3, 8, 10); **program only** — student does not override |
| Last semester | Teaching semester **N** is always **no-classes** (thesis/project) |
| Routine upload | **One combined CSV per program per teaching session** (Winter Oct–Jan or Spring Feb–May); when that session ends, the routine is **expired** |
| Routine reuse | **Not allowed** across sessions/years — CO must upload a new file for the next Winter/Spring session |
| Fail closed | Active **teaching** semester (not last/no-classes) with no **valid (non-expired) published routine** for that occurrence → block apply: “Your routine has not been published yet” |
| No-classes / break | No routine required for class-clash; free for class purposes |
| Semester resolution for jobs | From the **job’s start date** (business timezone) |
| Weekly hours | Still `student_profiles.max_weekly_hours` (default 20) |
| Employer visibility | Semester label, course title, day, times, free windows — never location |
| Commit | Do not commit unless explicitly asked |

## Example

Program: MSc Information Systems & Digital Innovation, `teaching_semester_count = 3`  
Student: Winter, start year **2025**

| Window | Role | Routine |
|---|---|---|
| Oct 2025–Jan 2026 | Sem 1 teaching | CO uploads Sem 1 routine for this window at start |
| Feb 2026–May 2026 | Sem 2 teaching | New upload for Sem 2 (Sem 1 file is expired) |
| Jun 2026–Sep 2026 | Break | No routine; does not count |
| Oct 2026–Jan 2027 | Sem 3 **no-classes** | No class routine required |
| After Jan 2027 | Finished | — |

A Winter **2026** starter’s Sem 1 (Oct 2026–Jan 2027) needs its **own** upload — not the 2025 Sem 1 file.

## Data model (target)

### Institute season config

- Fixed or configurable month ranges (defaults above) for Winter teaching, Spring teaching, Summer break  
- Same for all programs at that institute unless later product says otherwise  

### Catalog

- **DegreeType** — unchanged idea  
- **Program** — add `teaching_semester_count` (unsigned smallint, min 1)  
- Drop year-specific **Intake** / **IntakeSemester** date rows as the primary admin path  

### Student profile

- `degree_type_id`, `program_id`  
- `intake_season` — `winter` \| `spring`  
- `start_year` — e.g. 2025  
- Remove dependency on selecting a year-labelled intake row  
- `max_weekly_hours` remains  

### Routines

- **Program session routine**: scoped to  
  - `program_id`  
  - `window_starts_on` / `window_ends_on` (one Winter or Spring teaching session)  
  - slots + upload metadata (all courses for that program in one file)  
- A routine is **valid** only while `today` (or job date) is within `[window_starts_on, window_ends_on]`  
- After `window_ends_on` → expired; cannot satisfy fail-closed for a later session  
- Students still resolve a personal semester index for labels; clash checks use the **session** routine for their program  
- **No-classes** final semester / summer break: no routine required  

### Resolution algorithm (sketch)

1. From `intake_season` + `start_year`, get ordered list of teaching windows (skip summers) of length `teaching_semester_count`  
2. Mark last window as `no_classes`; earlier as `teaching`  
3. For a date D: if in a summer gap → break; if in window k → semester k; if after last end → finished; if before first start → not started  
4. For teaching k &lt; N: require a routine occurrence whose window matches that teaching window (or equals that range)  

## Career Office UX

1. **Setup guide** — rewrite steps for season model  
2. **Programs & routines** — degrees/programs (with length); then for a program, list upcoming/current teaching windows and upload routine for that window  
3. **Academic calendar** — optional institution reference; not the source of student semester index  

Clear copy: “Upload a new routine when each teaching semester begins. Last semester’s file does not carry forward.”

## Student onboarding

Degree → Program → Winter/Spring → Start year  
Show inherited length read-only (“This program has 3 teaching semesters; the last is thesis / no classes.”)

## Migration note

Existing `intakes` / `intake_semesters` / profile `intake_id` from slices 1–3 must be migrated or replaced carefully when implementing (data migration plan in implementation plan). Do not leave two conflicting sources of truth.

## Out of scope (this spec)

- Student override of program length  
- Counting summer as a semester  
- Silent reuse of last year’s CSV  
- SIS sync  

## Success criteria

- CO does not create Oct 2025 / Oct 2026 intake rows for the happy path  
- Winter 2025 + length 3 resolves Sem 1/2/break/Sem 3 (no-classes) as in the example  
- Sem 1 routine from 2025–26 does not satisfy Sem 1 for Winter 2026  
- Apply blocked on teaching semester without a valid in-window routine  
- Setup guide matches this model  

## Self-review

- Matches Approach A + program-only length + fresh routine each semester  
- Explicit expiry / no cross-year reuse  
- Supersession of dated-intake admin model called out  
