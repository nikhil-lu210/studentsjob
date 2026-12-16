# Shared Form Controls Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Ship a reusable `x-form.*` kit (required red `*`, Select2, creatable Select2 tags, nice-select) and wire Institute + Employer job create/edit to it.

**Architecture:** Blade components under `resources/views/components/form/` with shared Select2/nice-select CSS/JS partial. Livewire job forms bind via `wire:ignore` + jQuery change → `$wire.set`. Sector tags resolve through a small `ResolveSectorSelection` helper before `SaveJobListing` validation.

**Tech Stack:** Laravel/Livewire, Blade, jQuery, Select2 4.1, jquery-nice-select, existing design tokens (`border-hairline`, `rounded-lg`, etc.)

## Global Constraints

- Do not commit unless the user explicitly asks
- Required labels use red `*` only when `required` is true
- Employer = Select2 searchable; Sector = Select2 tags (create allowed); Type + pay period = nice-select
- This pass: shared kit + Institute/Employer job forms only
- No public sector-create endpoint; only via job save path
- Keep existing institute job ownership/visibility tests green

## File map

| File | Responsibility |
|---|---|
| `resources/views/components/form/*.blade.php` | Shared field kit |
| `resources/views/partials/form-enhanced-controls.blade.php` | CDN + shared Select2/nice-select skin CSS |
| `resources/css/app.css` (optional small utilities) | Only if needed for nice-select skin |
| `resources/views/layouts/portal.blade.php` | Include enhanced-controls partial once |
| `app/Support/Jobs/ResolveSectorSelection.php` | id or new name → Sector |
| `app/Actions/Employer/SaveJobListing.php` | Accept resolved sector_id (caller resolves first) |
| `app/Livewire/Institute/JobForm.php` + blade | Use kit; resolve sector before save |
| `app/Livewire/Employer/JobForm.php` + blade | Same without employer select |
| `tests/Feature/...` | Sector create + form render assertions |

---

### Task 1: Shared `x-form.*` kit + assets

**Files:**
- Create: `resources/views/components/form/label.blade.php`
- Create: `resources/views/components/form/error.blade.php`
- Create: `resources/views/components/form/field.blade.php`
- Create: `resources/views/components/form/input.blade.php`
- Create: `resources/views/components/form/textarea.blade.php`
- Create: `resources/views/components/form/checkbox.blade.php`
- Create: `resources/views/components/form/select2.blade.php`
- Create: `resources/views/components/form/select2-tags.blade.php`
- Create: `resources/views/components/form/nice-select.blade.php`
- Create: `resources/views/partials/form-enhanced-controls.blade.php`
- Modify: `resources/views/layouts/portal.blade.php` (include partial before `</body>`)

- [ ] **Step 1:** Add `x-form.label` with `required` → red `*` (`text-red-600`)
- [ ] **Step 2:** Add `x-form.input` / `textarea` / `checkbox` / `error` / `field` matching job form tokens (`w-full px-3.5 py-2.5 text-sm border border-hairline rounded-lg focus:border-ink focus:outline-none`)
- [ ] **Step 3:** Add Select2 + select2-tags + nice-select Blade wrappers (`wire:ignore` on widget root; hidden/native select synced to Livewire property via `wire:model` name prop + jQuery `change`)
- [ ] **Step 4:** Add `form-enhanced-controls` partial (jquery, select2, nice-select CSS/JS + app-token skins); include from portal layout
- [ ] **Step 5:** Sanity: `php artisan view:cache` (or clear) succeeds

### Task 2: Sector resolve helper + job form Livewire properties

**Files:**
- Create: `app/Support/Jobs/ResolveSectorSelection.php`
- Modify: `app/Livewire/Institute/JobForm.php`
- Modify: `app/Livewire/Employer/JobForm.php`
- Test: `tests/Feature/Jobs/ResolveSectorSelectionTest.php` (or under Institute/Employer)

- [ ] **Step 1:** Write failing test: new sector name creates active sector with slug; existing id reuses row (no duplicate)
- [ ] **Step 2:** Implement `ResolveSectorSelection::handle(int|string $selection): Sector` — numeric id → find active; string name → case-insensitive firstOrCreate (`slug` via `Str::slug`, `is_active=true`)
- [ ] **Step 3:** On both JobForms, before save/publish/preview validation path, resolve selection into `sector_id` (allow Livewire `sector_id` to temporarily hold string from Select2 tags — type as `int|string|null` or dedicated `sector_selection`)
- [ ] **Step 4:** Run the new tests — pass

### Task 3: Wire Institute + Employer job-form blades to `x-form.*`

**Files:**
- Modify: `resources/views/livewire/institute/job-form.blade.php`
- Modify: `resources/views/livewire/employer/job-form.blade.php`

- [ ] **Step 1:** Replace native fields with `x-form.*`; required stars on required labels per spec
- [ ] **Step 2:** Employer (institute only) → `x-form.select2`; Sector → `x-form.select2-tags`; Type + pay period → `x-form.nice-select`
- [ ] **Step 3:** Manual/browser or Livewire test: page contains select2/nice-select hooks and red `*` on Title/Employer/Sector etc.
- [ ] **Step 4:** Run `php artisan test --filter=Institute` and employer job-related tests — green

### Task 4: Feature coverage for form + sector-on-create

**Files:**
- Create/modify feature tests under `tests/Feature/Institute/` and/or `tests/Feature/Employer/`

- [ ] **Step 1:** Test institute (or employer) can publish/save with a brand-new sector name; sector exists afterward
- [ ] **Step 2:** Test existing sector id does not create a second row
- [ ] **Step 3:** Assert job form HTML includes required star markup and enhanced control markers
- [ ] **Step 4:** Full related suite green; do **not** commit

## Done when

- Portal job create/edit uses shared form kit
- Searchable employer, creatable sector, nice-select type work with Livewire
- Required red `*` visible on required labels
- Tests cover sector create + no-duplicate; institute suite still passes
