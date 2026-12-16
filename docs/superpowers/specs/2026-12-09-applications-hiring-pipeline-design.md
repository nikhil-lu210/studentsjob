# Real applications and hiring pipeline — design

**Status:** Built — pause for product-owner review (do not commit until asked)  

**Date:** 2026-12-09

## Goal

Replace the “applications not live” / “cannot be saved” messages and the live switch with a real apply → review → offer → accept loop. Completes the path the thesis evaluates, with fail-closed compliance and a cross-employer weekly hours total.

## Decisions locked in discussion

- Withdraw only while **Submitted / Viewed / Shortlisted** (not after an offer).
- Internship: student accepts first → **awaiting Career Office** → then active.
- **Viewed** is set automatically the first time the employer opens that applicant’s summary.
- One application record per student×listing with a short status list (not a separate Offer entity, not a full ATS).

## Status list (keep short)

Submitted → Viewed → Shortlisted → Offered → Accepted / Declined / Rejected / Withdrawn.

Internship after student accept stays **Accepted** with an “awaiting Career Office” marker until confirmed; it is not active for hours until then.

## Student

- Apply from job detail with a short note; **once per listing**; duplicate apply blocked safely (including same-moment double submit). Test required.
- Server compliance check on apply; compliance decision stored.
- Withdraw only in Submitted / Viewed / Shortlisted. After Offered, use Accept or Decline.
- **My Applications** is real: list plus a plain status timeline.
- One clear **Offers** screen to accept or decline open offers (shows offered hours and start date).
- Students never see other applicants.

## Employer

- Applicants only for their own listings; filter by status.
- Open a **summary profile**: name, student status group, application note, high-level compliance outcome — **never** passport/residence numbers or document files.
- First open of that summary sets **Viewed** (once).
- Actions: Shortlist; Reject with a short **template reason** (+ optional note); Offer with **weekly hours** and **start date**. Offer may skip shortlist.
- Offered weekly hours must be **≤ the listing’s scheduled weekly hours**, fit the listing’s work window, and fit the student’s remaining weekly capacity.
- Server compliance again when making an offer; decision stored.
- Two concurrent offers that would overfill the cap: both checked safely; at most one may succeed; the other fails with a plain reason. Test required.

## Listing schedule lock

Once a listing has **any** application, its **hours, days, and times** cannot be edited. The employer closes/pauses that listing and posts a new one if the schedule must change. Other copy fields (title, description, etc.) may still be edited.

## Compliance and hours

- Fail-closed behaviour unchanged in spirit.
- Server checks at **apply**, **make offer**, and **accept** only. **Never** save a compliance decision on page view.
- Weekly cap = self-declared **outside hours** + **active** platform hours from accepted placements + this listing/offer hours.
- **Active hours:**
  - Non-internship: Accept → Accepted; hours count immediately.
  - Internship: Accept → Accepted (awaiting Career Office); hours count only after Career Office confirms the match.
- Multiple active placements across employers are allowed if the combined weekly hours stay under the cap. Required test: two accepted jobs from different employers that together still pass.

## Career Office

Simple institute screens:

1. Confirm or clear each student’s **first-semester** flag (visible decision, already Career Office–owned).
2. Confirm pending **internship matches** (clear the awaiting marker; hours become active) or **reject** the match with a short reason (status → Rejected; hours never count).

## Audit and security

- Every status change is activity-logged with who made it.
- Employers scoped to their own listings’ applicants; no ID documents or identifier numbers.
- Students never see other applicants.
- Duplicate applications and same-moment over-cap offers handled safely — test for each.

## Removed

- `student_applications.live` switch.
- “Applications are not open yet” and “Applications cannot be saved yet” apply outcomes.
- Apply either creates a real application or fails with a real reason.

## Out of scope

Messaging/chat, interview scheduling, contracts/e-sign, payroll, alumni apply, multi-recruiter company accounts, custom ATS stages beyond the status list above.

## Success

A student applies once with a note; employer views, shortlists, and offers; student accepts or declines from Offers; internship waits for Career Office before hours count; a third over-cap offer is blocked even under race; listing schedule locks after the first application; compliance decisions exist only for apply, offer, and accept.
