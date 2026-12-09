# Student job detail page (Hashids URL) — Design

**Date:** 2026-12-09  
**Status:** Approved for planning  
**Approach:** Dedicated Livewire show page; opaque Hashids in the URL (not sequential or raw `JOB-1001`)

## Goal

When a student opens a job from the Jobs list or Overview, navigate to a full detail page instead of a drawer/modal. The URL must use an encrypted/opaque id (Hashids), not `1`/`2`/`3` or plain demo ids.

## Scope

**In**
- Route `GET /student/jobs/{hash}` → `App\Livewire\Student\JobShow`
- Replace drawer opens on Jobs + Overview with links to the detail page
- Expand demo job payload with fuller description content for a readable detail page
- Apply action on the detail page (existing `ApplyToJob` / `StudentCanApply` gate)
- 404 for invalid or unknown hashes

**Out**
- Real `jobs` DB table / employer posting
- Changing employer/institute/admin job UIs

## URL encoding

- Use `vinkla/hashids` (already installed)
- Map each demo job to a stable integer key for encoding (e.g. index or numeric suffix of `JOB-1001` → `1001`)
- Helper `App\Support\Jobs\JobIdEncoder` (or similar): `encode(int|string $internal): string`, `decode(string $hash): ?string` returning catalog id / null
- Public URLs look like `/student/jobs/k9xQm2` (example only)
- Never put raw `JOB-1001` or sequential list positions in the path

## Page content

Portal layout; breadcrumb Jobs → role title.

Show at minimum:
- Title, company, institute, type badge, location, hours, salary
- Eligibility / visa / sponsorship status
- Full description (richer than list `summary`; add `description` + optional bullet responsibilities to `DemoCatalog`)
- Apply CTA when eligible + `StudentCanApply`; otherwise clear blocked/ineligible messaging
- Back link to Jobs list

## Navigation changes

- Jobs list card → `route('student.jobs.show', ['hash' => ...])` with `wire:navigate`
- Overview recommended roles → same
- Remove job detail drawers from Jobs and Overview

## Middleware

Same student portal group: `auth`, `verified`, `role:student|alumni`, plus existing profile-complete gate.

## Testing

- Eligible job link resolves to show page with title/description
- Invalid hash → 404
- Apply on show page respects `StudentCanApply` (403 when pending docs)

## Success criteria

- No drawer/modal for student job viewing
- URLs are opaque Hashids
- Full details readable on a dedicated page from both Jobs and Overview
