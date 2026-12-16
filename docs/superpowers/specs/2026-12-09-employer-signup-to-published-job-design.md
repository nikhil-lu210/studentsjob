# Employer sign-up to published job — design

**Status:** Building (product owner asked for short spec then build; pause for review at end)  
**Date:** 2026-12-09

## Goal

An employer can register, wait for Career Office approval, then create and publish their own job listings. Students see real employer listings in the existing open catalogue. Instant publish is accepted for the prototype; mitigation is student report plus Career Office unpublish.

## Flow

1. **Register** — Employer account with company details (name, registration/tax id, work email, optional phone). Email verification required. Role is `employer` only. Rate-limited like student sign-up.
2. **Pending** — After verify, employer portal shows a clear “waiting for Career Office approval” state. No posting until approved. Rejected employers see the reason and cannot post.
3. **Approve / reject** — Institute (Career Office) and Super Admin can approve or reject with a required reason on reject. Logged with who did it. Employers cannot change their own approval status.
4. **Post a job** — Approved employers create drafts, preview, then publish. Publish goes live immediately for students (existing open-to-students rules). They can edit, pause, and close their own listings only.
5. **Listing fields** — Title; sector from the statutory sector list; employment type; paid or unpaid (existing pay rules); weekly hours; work days and times; location; application deadline; description (sanitised). Company name comes from the employer profile.
6. **Oversight** — Career Office / Super Admin can unpublish any listing (logged). Students can report a listing with a short reason (logged; does not auto-hide).
7. **Dashboard** — Employer overview with plain empty states and one obvious “Post a job” action when approved.

## Security

- Listings scoped to the owning employer; no cross-employer read/edit.
- No self-approval; approval only via institute/superadmin actions.
- Description and free-form company text sanitised; never surface student data on employer forms.
- Sign-up rate limited; approvals, rejections, unpublish, and reports activity-logged with actor.

## Demo visibility defaults

- Any institute user or Super Admin may approve or reject any employer.
- Once published, listings are visible to all students (existing open-to-students catalogue). Later: each Career Office sees only applications from its own students.

## Out of scope

- Candidate pipeline, applications persistence, clash scoring UI, employer SSO, multi-user company accounts.

## Success

Testers can register as employer → get approved → publish a listing → student sees it. Bad listings can be reported and unpublished without wiping the employer account.
