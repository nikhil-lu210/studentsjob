# Institution Class Routine & configurable sessions

**Date:** 2026-12-11  
**Status:** Approved  
**Updates:** Academic season model — routines are institute-wide; sessions are configurable

## Decisions

| Topic | Choice |
|---|---|
| Routine scope | One CSV per institution **Year + Session**; each **row** scoped by degree + program + semester_number |
| Class Routine UI | Sub-menu: select **Year** + **Session** → upload one CSV (session/year not repeated in CSV) |
| Programs menu | Renamed **Sessions & Programs** |
| Sessions | CO names each (Winter / Spring / Summer…), sets **start–end months** (Select2), and optional **break months** range |
| Program length | Unchanged on program (`teaching_semester_count`) |
| Student start | Teaching session + start year → platform computes current semester_number |
| Fail closed | Teaching date with no published slots for that student’s program + semester → block apply |

## CSV columns

`day,start_time,end_time,degree,program,semester_number,subject_code,subject,location`

## Data

- `academic_sessions`: institution_id, name, start_month, end_month, break_start_month, break_end_month, sort_order, is_teaching
- `institution_class_routines`: institution_id, academic_session_id, session_year, window_starts_on, window_ends_on, upload meta + slots
- `institution_routine_slots`: degree_type_id, program_id, semester_number, day, times, subject_code, subject, location
