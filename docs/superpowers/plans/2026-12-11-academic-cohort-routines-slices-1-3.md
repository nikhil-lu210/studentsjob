# Academic Cohort Routines — Slices 1–3 Implementation Plan

> **For agentic workers:** Implement slices 1–3 only. Do not commit unless asked.

**Goal:** Catalog + intake plan, student academic onboarding, CSV routine upload with safety and re-upload hooks.

**Architecture:** New per-institution DegreeType → Program → Intake → IntakeSemester; SemesterRoutine + RoutineSlot; profile FKs + max_weekly_hours; UploadSemesterRoutine action.

**Tech Stack:** Laravel, Livewire, PHPUnit

## Global Constraints

- Do not commit  
- Keep self-drawn timetable as fallback  
- Fail-closed and supervisor rulings as in updated spec  
- Raw test output when verifying  

### Task 1: Schema + models
### Task 2: Institute Courses CRUD + semester overlap validation  
### Task 3: Student onboarding academic fields  
### Task 4: CSV upload action + UI + re-upload hooks  
### Task 5: Feature tests + run with raw output  
