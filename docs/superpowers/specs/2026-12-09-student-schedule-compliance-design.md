# Student weekly schedule and compliance check — design

**Status:** Building (product owner asked for short spec then build; pause for review at end)  
**Date:** 2026-12-09

## Goal

Students declare a weekly class timetable and any hours worked elsewhere. The platform checks each listing against editable compliance rules and shows a plain-language result. This is the thesis core: exclude clashing or over-cap jobs without hard-coding the law.

## Disclaimer (product copy)

Screens that show compliance results state clearly that rules are the prototype’s reading of the rules for research, not legal advice. Timetables are self-declared and may be wrong.

## Student timetable

- One simple weekly grid per term: class blocks by day and start/end time.
- Separate field for hours worked elsewhere (outside the platform), counted toward the weekly cap.
- Private to the student. Staff never see the raw grid; only clash outcomes appear in compliance messages.
- Job work times remain a list of days plus one start and one end. Clash compares each listed job day to the student’s class slots that day. If a listing has no work times: do not block; say “work times not stated.”

## Terms and periods

- Career Office and Super Admin manage term dates and teaching / non-teaching periods per institution.
- The active period for “today” (business calendar) selects which weekly hour cap applies.

## Compliance rules (data, not code)

Super Admin edits rules with effective dates. Every change is activity-logged. Each rule row can be marked **unverified** and must show as such on the admin screen.

Checks (all driven by rule data + student/listing facts):

1. **Student group** — immigration/status group already on the profile (`cypriot` / `eu` / `third_country`); whether that group may take this kind of work under current rules.
2. **First-semester condition** — extra limit or block when the student is in the first-semester condition.
3. **Weekly hour cap by period** — teaching vs non-teaching; platform listing hours plus declared outside hours.
4. **Sector permission** — listing sector must be allowed for the student’s group under current rules.
5. **Class overlap** — job work window overlaps a class slot on the same weekday.

## When it runs

- On **job detail view** (advisory result with reason).
- Again on **apply** (server enforce; tampered client must fail).
- Again at **offer acceptance** when that flow exists (same server gate; stub hook if apply is still soft).

Results are plain language with a reason (e.g. “This job overlaps your Tuesday class 10:00 to 12:00.”). Never a bare lock. Each stored decision records which rule version produced it.

## Security

- Server-side enforce on apply (and later offer acceptance).
- Timetable privacy as above.
- Only Super Admin edits rule definitions; institute manages term/period calendars for their institution (Super Admin can do all).

## Out of scope

- Legal certification, automatic import from university timetable systems, multi-term history UI polish, clash scoring for employers.

## Success

A student with a Tuesday 10–12 class sees a clear clash reason for a Tuesday 09–13 job; a within-cap evening role can pass. Super Admin can change a cap without a deploy. Unverified rules are visible in admin.
