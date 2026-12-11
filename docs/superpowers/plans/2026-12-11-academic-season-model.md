# Academic Season Model Implementation Plan

> **For agentic workers:** Implement task-by-task. Do not commit unless asked.

**Goal:** Replace year-labelled intakes with Winter/Spring + start year, program teaching length, auto semester resolution, and per-window routine uploads that expire.

**Architecture:** `AcademicSeasonCalendar` builds teaching windows; `ResolveStudentSemester` maps a date to status; `program_semester_routines` store CSV slots per program + semester_number + window dates; CO UI lists windows for a program; onboarding uses season + year.

**Tech Stack:** Laravel, Livewire, PHPUnit

## Global Constraints

- Do not commit  
- Fresh routine each teaching window; no cross-year reuse  
- Last semester of N = no-classes  
- Keep self-drawn timetable fallback until slice 4 clash work  
- Supervisor rules from prior academic specs still apply where unchanged  

### Task 1: Schema
- Add `programs.teaching_semester_count` (default 3)
- Add `student_profiles.intake_season`, `start_year`; nullable `intake_id` keep for now then stop using
- Create `program_semester_routines` + reuse/adapt `routine_slots` FK
- Migrate old semester_routines if needed or new table clean

### Task 2: Domain services
- `App\Support\Academic\AcademicSeasonCalendar`
- `App\Support\Academic\ResolveStudentSemester`
- Enum `IntakeSeason` winter|spring
- Upload action targets program + semester_number + window

### Task 3: CO UI + setup guide + onboarding
- Rewrite Courses + SetupGuide
- Onboarding: season + start year; program length read-only

### Task 4: Tests
- Resolver example Winter 2025 length 3
- Routine expiry across years
- Onboarding + CO upload smoke
