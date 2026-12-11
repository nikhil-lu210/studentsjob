# Shared form controls — design

**Date:** 2026-12-11  
**Status:** Approved for planning (Approach 1)  
**Approach:** Shared Blade `x-form.*` kit + Select2 / creatable Select2 / nice-select; job forms first; kit is the standard for all future inputs

## Goal

One consistent form UI across the app: matching input styles, required labels with a red `*`, searchable Select2 where needed, creatable sector tags, and nice-select for fixed enums. Build reusable components once; apply fully to Institute + Employer job create/edit now; every future field uses the same kit.

## Decisions locked

| Topic | Choice |
|---|---|
| Scope this pass | Shared components + Institute/Employer job create/edit |
| Future forms | Must use `x-form.*` (no one-off input styling) |
| Required marker | Red `*` after label text when `required` |
| Employer | Select2 searchable single-select |
| Sector | Select2 tags: pick existing or type a new name → create/find sector |
| Type (`employment_type`) | jquery nice-select (not native select) |
| Other fixed enums on job form (e.g. pay period) | nice-select for consistency |
| Libraries | jQuery + Select2 (already on register) + jquery-nice-select; shared CSS matching app tokens |
| Commit | Do not commit unless explicitly asked |

## Out of scope (this pass)

- Rewriting every existing portal/auth/admin form page (components are ready; migrate as those pages are touched)
- Changing job validation rules beyond sector create-or-select support
- Multi-select employer

## Shared components

| Component | Role |
|---|---|
| `x-form.field` | Vertical stack: label + control + error |
| `x-form.label` | Mono uppercase label; optional red `*` via `required` |
| `x-form.input` | text / email / number / date / time / password |
| `x-form.textarea` | Shared textarea look |
| `x-form.checkbox` | Shared checkbox + inline label |
| `x-form.select2` | Searchable Select2; Livewire-friendly (`wire:ignore` + sync) |
| `x-form.select2-tags` | Select2 with `tags: true` (single); new text becomes a sector |
| `x-form.nice-select` | jquery-nice-select wrapper for fixed option lists |
| `x-form.date` | Flatpickr date picker (stores `Y-m-d`, displays `d M Y`) |
| `x-form.time` | Flatpickr time picker (24h `H:i`, 5-minute steps) |
| `x-form.error` | Validation message line |

**Visual baseline:** existing job/register tokens — `border-hairline`, `rounded-lg`, `px-3.5 py-2.5`, `text-sm`, focus `border-ink`. Select2/nice-select skins match that look (same approach as register Select2 overrides).

**Required star:** `<span class="text-red-600">*</span>` only when `required` is true. Optional fields have no star.

## Job create/edit wiring

### Institute + Employer `job-form`

- Employer (institute only): `x-form.select2` bound to `employer_id`
- Sector: `x-form.select2-tags` — options from active sectors; if user types a new name, submit resolves via find-or-create (slug from name, `is_active=true`)
- Type: `x-form.nice-select` on `employment_type`
- Pay period: `x-form.nice-select` when paid
- All other fields: `x-form.input` / `textarea` / `checkbox` with correct `required` flags
- Required on create (aligned with existing save rules): employer (institute), title, sector, type, weekly hours, deadline, location, description; pay min when paid

### Sector create behaviour

1. Prefer existing `sector_id` when an option is chosen.  
2. If the control submits a new tag string (no id), server `Sector::firstOrCreate` by normalized name (case-insensitive match on `name`), set `slug`, `is_active=true`.  
3. Persist listing with the resolved `sector_id`.  
4. Only authenticated roles that can create/edit jobs may create sectors this way (no public endpoint).

## Livewire integration notes

- Select2 / nice-select sit in `wire:ignore` wrappers; Alpine/jQuery syncs value into Livewire (`$wire.set` / `change` handlers).
- Re-init on Livewire morph (destroy + init) when options or disabled state change (e.g. employer locked on edit).
- Assets: prefer one shared partial/layout include for Select2 + nice-select CSS/JS so register and portal forms do not duplicate ad-hoc CDN blocks forever (register can keep working; job forms use the shared include).

## Testing

- Institute job form renders Select2/nice-select hooks and required stars on required labels.
- Creating a listing with a brand-new sector name creates the sector and attaches it.
- Choosing an existing sector does not duplicate rows.
- Employer job form uses the same field components (minus employer select).
- Existing institute job visibility / ownership tests remain green.

## Non-goals / follow-ups

- Gradual migration of Students, Employers, Approvals, Settings, auth register to `x-form.*` when those pages are next edited.
- Filament admin forms stay on Filament controls unless explicitly unified later.
