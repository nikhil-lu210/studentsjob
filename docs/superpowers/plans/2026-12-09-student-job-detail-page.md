# Student Job Detail Page Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Replace student job drawers with a full detail page at `/student/jobs/{hash}` using Hashids-opaque URLs.

**Architecture:** `JobIdEncoder` wraps Hashids to encode/decode demo job numeric keys; `JobShow` Livewire loads the catalog job by decoded id; Jobs/Overview link with `wire:navigate`.

**Tech Stack:** Laravel 13, Livewire 4, vinkla/hashids, DemoCatalog, portal layout.

## Global Constraints

- Opaque Hashids in URL — never raw `JOB-1001` or sequential 1/2/3
- Same detail page from Jobs list and Overview
- Apply uses existing `ApplyToJob` / `StudentCanApply`
- Invalid hash → 404
- Portal design tokens (ink/paper/hairline)

---

### Task 1: Encoder + richer demo jobs + JobShow page + navigation

**Files:**
- Create: `config/hashids.php` (publish if missing)
- Create: `app/Support/Jobs/JobIdEncoder.php`
- Create: `app/Livewire/Student/JobShow.php`
- Create: `resources/views/livewire/student/job-show.blade.php`
- Create: `tests/Feature/Student/JobShowTest.php`
- Modify: `app/Support/Demo/DemoCatalog.php` — add `description`, `responsibilities`
- Modify: `routes/web.php` — `student.jobs.show`
- Modify: `resources/views/livewire/student/jobs.blade.php` — links, remove drawer
- Modify: `resources/views/livewire/student/overview.blade.php` — links, remove drawer
- Modify: `app/Livewire/Student/Jobs.php`, `Overview.php` — drop drawer state if unused

- [x] Implement encoder, page, routes, navigation, tests, commit: `feat(student): open jobs on Hashids detail page instead of drawer`
