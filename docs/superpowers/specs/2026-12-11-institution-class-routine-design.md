# Institution Class Routine & configurable sessions

**Date:** 2026-12-11  
**Status:** Approved  
**Updates:** Academic season model — routines are institute-wide; sessions are configurable

## Decisions

| Topic | Choice |
|---|---|
| Routine scope | Institution-wide — **not** under degree/program |
| Class Routine UI | Sub-menu: select **Year** + **Session** → upload one CSV |
| Programs menu | Renamed **Sessions & Programs** |
| Sessions | CO names each (Winter / Spring / Summer…), sets **start–end months** (Select2), and optional **break months** range |
| Program length | Unchanged on program (`teaching_semester_count`) |
| Student start | Teaching session + start year |
| Fail closed | Teaching date with no published institute routine for that session/year → block apply |

## Data

- `academic_sessions`: institution_id, name, start_month, end_month, break_start_month, break_end_month, sort_order, is_teaching
- `institution_class_routines`: institution_id, academic_session_id, session_year, window_starts_on, window_ends_on, upload meta + slots
