# Employer Self-Registration + Institute Collaboration — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Enable polished employer self-registration (required phone, multi preferred institutes), auto-approve posting after email verify, and institute Accept/Reject collaboration that gates institute job visibility only.

**Architecture:** Extend Fortify `createEmployer()` to require phone + `institution_ids[]`, set `approval_status = approved` at create, and insert pending `employer_institution` pivots. On Laravel `Verified`, notify institute users for those pivots. Institute Employers UI Accept/Reject pivots; Institute Jobs query filters to employers with `accepted` collaboration for the officer’s institution.

**Tech Stack:** Laravel 13, Fortify, Livewire, Blade, Alpine, Select2, PHPUnit, Pint, Spatie activitylog

## Global Constraints

- Do **not** commit unless the user explicitly asks (omit git commit steps in practice; plan still lists them for SDD hygiene)
- Spec: `docs/superpowers/specs/2026-12-11-employer-self-registration-collaboration-design.md`
- Posting gate = email verified + `employer.approved` middleware; self-reg employers start **approved**
- Collaboration Accept ≠ posting gate; Reject does not block posting
- Preferred institutes = active institutions (`is_active = true`); ≥1 required
- Pending pivots created at register; collaboration emails sent only on `Verified`
- Student/institute register paths must keep passing
- Run employer + auth tests and `vendor/bin/pint --dirty` before claiming done

## File map

| File | Responsibility |
|---|---|
| `database/migrations/xxxx_create_employer_institution_table.php` | Pivot table |
| `app/Enums/EmployerInstitutionStatus.php` | pending\|accepted\|rejected |
| `app/Models/EmployerInstitution.php` | Pivot model |
| `app/Models/Employer.php` | `institutions()` / `collaborations()` |
| `app/Models/Institution.php` | `employers()` / `employerCollaborations()` + optional `scopeActive` |
| `app/Actions/Fortify/CreateNewUser.php` | Employer path updates |
| `app/Providers/FortifyServiceProvider.php` | Pass active institutions for employer multi-select |
| `resources/views/livewire/auth/register.blade.php` | Employer grid + Select2 multi + enable submit |
| `app/Listeners/SendEmployerCollaborationRequests.php` | On Verified |
| `app/Notifications/EmployerCollaborationRequested.php` | Mail to institute users |
| `app/Providers/AppServiceProvider.php` | Register Verified → listener |
| `app/Actions/Employer/AcceptEmployerCollaboration.php` | Accept pivot |
| `app/Actions/Employer/RejectEmployerCollaboration.php` | Reject pivot |
| `app/Livewire/Institute/Employers.php` + blade | Collaboration queue UI |
| `app/Livewire/Institute/Jobs.php` | Scope listings to accepted collaborations |
| `app/Livewire/Employer/Overview.php` + blade | Optional pending-collab note |
| `tests/Feature/Employer/*` | Registration, verify notify, collaboration, jobs visibility |
| `docs/CURSOR_CONTEXT.md` | Mark Real behaviour |

---

### Task 1: Pivot migration, enum, model, relationships

**Files:**
- Create: `database/migrations/2026_12_11_120000_create_employer_institution_table.php`
- Create: `app/Enums/EmployerInstitutionStatus.php`
- Create: `app/Models/EmployerInstitution.php`
- Create: `database/factories/EmployerInstitutionFactory.php`
- Modify: `app/Models/Employer.php`
- Modify: `app/Models/Institution.php`

**Interfaces:**
- Produces: `EmployerInstitutionStatus` enum; `EmployerInstitution` model; `Employer::collaborations(): HasMany`; `Employer::institutions(): BelongsToMany`; `Institution::employerCollaborations(): HasMany`; table `employer_institution` with unique `(employer_id, institution_id)`

- [ ] **Step 1: Create enum**

```php
<?php

namespace App\Enums;

enum EmployerInstitutionStatus: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
}
```

- [ ] **Step 2: Create migration**

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employer_institution', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employer_id')->constrained('employers')->cascadeOnDelete();
            $table->foreignId('institution_id')->constrained('institutions')->cascadeOnDelete();
            $table->string('status', 20)->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->foreignId('responded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['employer_id', 'institution_id']);
            $table->index(['institution_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employer_institution');
    }
};
```

- [ ] **Step 3: Create model + factory**

```php
<?php

namespace App\Models;

use App\Enums\EmployerInstitutionStatus;
use Database\Factories\EmployerInstitutionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployerInstitution extends Model
{
    /** @use HasFactory<EmployerInstitutionFactory> */
    use HasFactory;

    protected $table = 'employer_institution';

    protected $fillable = [
        'employer_id',
        'institution_id',
        'status',
        'rejection_reason',
        'responded_at',
        'responded_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => EmployerInstitutionStatus::class,
            'responded_at' => 'datetime',
        ];
    }

    public function employer(): BelongsTo
    {
        return $this->belongsTo(Employer::class);
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function responder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responded_by');
    }
}
```

Factory: default `status = Pending`; states `accepted()` / `rejected()`.

- [ ] **Step 4: Wire relationships on Employer + Institution**

On `Employer`:

```php
public function collaborations(): HasMany
{
    return $this->hasMany(EmployerInstitution::class);
}

public function institutions(): BelongsToMany
{
    return $this->belongsToMany(Institution::class, 'employer_institution')
        ->withPivot(['status', 'rejection_reason', 'responded_at', 'responded_by'])
        ->withTimestamps();
}
```

On `Institution`:

```php
public function employerCollaborations(): HasMany
{
    return $this->hasMany(EmployerInstitution::class);
}

public function scopeActive(Builder $query): Builder
{
    return $query->where('is_active', true)->orderBy('name');
}
```

- [ ] **Step 5: Migrate**

Run: `php artisan migrate`

Expected: migration succeeds.

- [ ] **Step 6: Commit** (skip unless user asked)

```bash
git add database/migrations/2026_12_11_120000_create_employer_institution_table.php app/Enums/EmployerInstitutionStatus.php app/Models/EmployerInstitution.php database/factories/EmployerInstitutionFactory.php app/Models/Employer.php app/Models/Institution.php
git commit -m "feat: add employer_institution collaboration pivot"
```

---

### Task 2: CreateNewUser employer path + registration tests

**Files:**
- Modify: `app/Actions/Fortify/CreateNewUser.php` (`createEmployer`)
- Modify: `tests/Feature/Employer/EmployerRegistrationTest.php`

**Interfaces:**
- Consumes: `EmployerInstitution`, active institution IDs
- Produces: employer with `approval_status = Approved`, phone required, ≥1 valid `institution_ids`, pending collaboration rows

- [ ] **Step 1: Update failing/rewritten tests** in `EmployerRegistrationTest.php`

Replace `test_employer_can_register_and_starts_pending` with approved + pivots; add phone required + institution_ids tests:

```php
public function test_employer_can_register_approved_with_preferred_institutes(): void
{
    $institution = Institution::factory()->create(['is_active' => true]);

    $response = $this->post(route('register.store'), [
        'role' => Role::Employer->value,
        'company_name' => 'Harbour Cafe Ltd',
        'registration_id' => 'CY-123456',
        'phone' => '+35799111222',
        'name' => 'Harbour Cafe Ltd',
        'email' => 'hiring@harbour-cafe.test',
        'password' => 'password',
        'password_confirmation' => 'password',
        'institution_ids' => [$institution->id],
    ]);

    $response->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $employer = Employer::query()->where('company_name', 'Harbour Cafe Ltd')->first();
    $this->assertNotNull($employer);
    $this->assertSame(EmployerApprovalStatus::Approved, $employer->approval_status);
    $this->assertSame('+35799111222', $employer->phone);

    $this->assertDatabaseHas('employer_institution', [
        'employer_id' => $employer->id,
        'institution_id' => $institution->id,
        'status' => EmployerInstitutionStatus::Pending->value,
    ]);
}

public function test_employer_registration_requires_phone_and_at_least_one_institution(): void
{
    $this->from(route('register'))->post(route('register.store'), [
        'role' => Role::Employer->value,
        'company_name' => 'No Phone Co',
        'registration_id' => 'CY-1',
        'phone' => '',
        'email' => 'nophone@co.test',
        'password' => 'password',
        'password_confirmation' => 'password',
        'institution_ids' => [],
    ])->assertSessionHasErrors(['phone', 'institution_ids']);
}

public function test_employer_registration_rejects_inactive_institution_ids(): void
{
    $inactive = Institution::factory()->create(['is_active' => false]);

    $this->from(route('register'))->post(route('register.store'), [
        'role' => Role::Employer->value,
        'company_name' => 'Bad Inst Co',
        'registration_id' => 'CY-2',
        'phone' => '+35799000000',
        'email' => 'badinst@co.test',
        'password' => 'password',
        'password_confirmation' => 'password',
        'institution_ids' => [$inactive->id],
    ])->assertSessionHasErrors(['institution_ids']);
}
```

Update sanitise / rate-limit / duplicate-email tests to include valid phone + `institution_ids`.

- [ ] **Step 2: Run tests — expect FAIL**

Run: `php artisan test --filter=EmployerRegistrationTest`

Expected: FAIL (pending still / missing institution_ids validation).

- [ ] **Step 3: Implement `createEmployer` changes**

Key validation/create differences:

```php
'phone' => ['required', 'string', 'min:5', 'max:40'],
'institution_ids' => ['required', 'array', 'min:1'],
'institution_ids.*' => ['integer', 'distinct', Rule::exists('institutions', 'id')->where(fn ($q) => $q->where('is_active', true))],
```

Inside transaction after `Employer::create` with `approval_status => EmployerApprovalStatus::Approved`:

```php
$ids = array_values(array_unique(array_map('intval', $input['institution_ids'] ?? [])));
foreach ($ids as $institutionId) {
    EmployerInstitution::query()->create([
        'employer_id' => $employer->id,
        'institution_id' => $institutionId,
        'status' => EmployerInstitutionStatus::Pending,
    ]);
}
```

Keep rate-limit + email uniqueness behaviour.

- [ ] **Step 4: Run tests — expect PASS**

Run: `php artisan test --filter=EmployerRegistrationTest`

Expected: PASS.

- [ ] **Step 5: Commit** (skip unless user asked)

```bash
git commit -m "feat: employer register auto-approves and stores preferred institutes"
```

---

### Task 3: Register Blade employer UI + enable submit

**Files:**
- Modify: `app/Providers/FortifyServiceProvider.php`
- Modify: `resources/views/livewire/auth/register.blade.php`

**Interfaces:**
- Consumes: active institutions list (id + name) for employer multi-select
- Produces: enabled employer submit; 8-4 / 6-6 grid; Select2 multi `institution_ids[]`; updated copy (post after email verify; institutes notified)

- [ ] **Step 1: Pass `activeInstitutions` from Fortify register view**

In `FortifyServiceProvider` register view composer / closure, alongside registrable institutions:

```php
'activeInstitutions' => Institution::query()
    ->active()
    ->get(['id', 'name'])
    ->map(fn (Institution $i) => ['id' => $i->id, 'name' => $i->name])
    ->values()
    ->all(),
```

- [ ] **Step 2: Alpine state** — add `preferredInstitutionIds: []` under `employer`; fillSample sets first active id; submitLabel for employer stays company-oriented CTA e.g. `Create employer account`.

- [ ] **Step 3: Hidden inputs inside `x-if="role === 'employer'"`** (avoid name collisions):

```html
<template x-if="role === 'employer'">
  <div>
    <input type="hidden" name="company_name" :value="employer.company">
    <input type="hidden" name="registration_id" :value="employer.regId">
    <input type="hidden" name="email" :value="employer.email">
    <input type="hidden" name="phone" :value="employer.phone">
    <template x-for="id in employer.preferredInstitutionIds" :key="id">
      <input type="hidden" name="institution_ids[]" :value="id">
    </template>
  </div>
</template>
```

Remove duplicate hidden fields from older employer block if present outside `x-if`.

- [ ] **Step 4: Employer visible fields layout**

```
sm:grid-cols-12
company: sm:col-span-8
reg id: sm:col-span-4
email: sm:col-span-6
phone: sm:col-span-6 (label Phone — required; @error('phone'))
preferred institutes: sm:col-span-12 — <select id="employer-institutions" multiple> + Select2 multiple + "Select all" button
passwords: existing shared 6-6 row (unchanged)
```

Copy: replace Career Office KYB approval sentence with: after email verify you can post jobs; preferred institutes are notified to Accept collaboration for campus visibility.

Select2 multi init (mirror student single-select pattern): `multiple: true`, width 100%; on change sync `employer.preferredInstitutionIds` from `$el.val() || []`. Add CSS for `.select2-selection--multiple` matching paper/hairline. Select-all button:

```js
employer.preferredInstitutionIds = this.activeInstitutions.map(i => String(i.id));
$el.val(employer.preferredInstitutionIds).trigger('change');
```

Pass `activeInstitutions: @js($activeInstitutions ?? [])` in Alpine root.

- [ ] **Step 5: Enable submit for employer**

```html
x-bind:disabled="!['student', 'institute', 'employer'].includes(role)"
```

Button label uses `submitLabel()` for all three; remove “Student registration only” / “accounts are set up by staff” employer footers.

- [ ] **Step 6: Manual smoke** — open `/register`, Employer tab, select institutes, submit (or Feature test already covers POST).

- [ ] **Step 7: Commit** (skip unless user asked)

```bash
git commit -m "feat: enable employer register UI with preferred institutes"
```

---

### Task 4: Verified listener + collaboration notification

**Files:**
- Create: `app/Notifications/EmployerCollaborationRequested.php`
- Create: `app/Listeners/SendEmployerCollaborationRequests.php`
- Modify: `app/Providers/AppServiceProvider.php`
- Create: `tests/Feature/Employer/EmployerCollaborationNotifyTest.php`

**Interfaces:**
- Consumes: `Illuminate\Auth\Events\Verified`, employer collaborations pending
- Produces: mail notification to each institute user (`role: institute`, matching `institution_id`) once per verify

- [ ] **Step 1: Write failing test**

```php
public function test_verified_employer_notifies_preferred_institute_users(): void
{
    Notification::fake();

    $institution = Institution::factory()->create(['is_active' => true]);
    RoleModel::findOrCreate(Role::Institute->value);
    $officer = User::factory()->create(['institution_id' => $institution->id]);
    $officer->assignRole(Role::Institute->value);

    $this->post(route('register.store'), [/* valid employer + institution_ids */]);
    $user = User::query()->where('email', 'hiring@harbour-cafe.test')->first();
    event(new Verified($user));

    Notification::assertSentTo($officer, EmployerCollaborationRequested::class);
}
```

Also assert: unverified register does **not** send; inactive/other institute users not notified.

- [ ] **Step 2: Run — expect FAIL**

- [ ] **Step 3: Notification class** — `MailMessage` with company name, registration id, contact email/phone, link `route('institute.employers')` (or absolute URL). Queueable optional (match project: `VerifyEmail` pattern — sync is fine unless VerifyEmail implements ShouldQueue).

- [ ] **Step 4: Listener**

```php
public function handle(Verified $event): void
{
    $user = $event->user;
    if (! $user instanceof User || ! $user->hasRole(Role::Employer->value)) {
        return;
    }

    $employer = $user->employer;
    if ($employer === null) {
        return;
    }

    $pending = $employer->collaborations()
        ->where('status', EmployerInstitutionStatus::Pending)
        ->get();

    foreach ($pending as $pivot) {
        $officers = User::role(Role::Institute->value)
            ->where('institution_id', $pivot->institution_id)
            ->get();

        Notification::send($officers, new EmployerCollaborationRequested($employer, $pivot));
    }
}
```

- [ ] **Step 5: Register in `AppServiceProvider::boot`**

```php
Event::listen(Verified::class, SendEmployerCollaborationRequests::class);
```

- [ ] **Step 6: Run tests — PASS**

Run: `php artisan test --filter=EmployerCollaborationNotifyTest`

- [ ] **Step 7: Commit** (skip unless user asked)

```bash
git commit -m "feat: notify institutes of employer collaboration on email verify"
```

---

### Task 5: Accept/Reject collaboration + institute visibility

**Files:**
- Create: `app/Actions/Employer/AcceptEmployerCollaboration.php`
- Create: `app/Actions/Employer/RejectEmployerCollaboration.php`
- Modify: `app/Livewire/Institute/Employers.php`
- Modify: `resources/views/livewire/institute/employers.blade.php`
- Modify: `app/Livewire/Institute/Jobs.php`
- Modify: `tests/Feature/Employer/EmployerApprovalTest.php` → prefer new `EmployerCollaborationTest.php` (update or replace institute Livewire expectations)
- Create: `tests/Feature/Employer/EmployerCollaborationTest.php`
- Create: `tests/Feature/Institute/InstituteJobsCollaborationVisibilityTest.php`

**Interfaces:**
- Consumes: pivot id; actor must be institute with matching `institution_id` (or superadmin)
- Produces: pivot status accepted/rejected + activity log; institute jobs only for accepted employer_ids

- [ ] **Step 1: Failing tests**

```php
// Collaboration accept/reject
public function test_institute_can_accept_and_reject_own_collaboration_only(): void
{
    $home = Institution::factory()->create(['is_active' => true]);
    $other = Institution::factory()->create(['is_active' => true]);
    $officer = User::factory()->create(['institution_id' => $home->id]);
    $officer->assignRole(Role::Institute->value);

    $employer = Employer::factory()->approved()->create();
    $mine = EmployerInstitution::factory()->create([
        'employer_id' => $employer->id,
        'institution_id' => $home->id,
        'status' => EmployerInstitutionStatus::Pending,
    ]);
    $theirs = EmployerInstitution::factory()->create([
        'employer_id' => $employer->id,
        'institution_id' => $other->id,
        'status' => EmployerInstitutionStatus::Pending,
    ]);

    Livewire::actingAs($officer)
        ->test(Employers::class)
        ->call('accept', $mine->id)
        ->assertHasNoErrors();

    $this->assertSame(EmployerInstitutionStatus::Accepted, $mine->refresh()->status);

    Livewire::actingAs($officer)
        ->test(Employers::class)
        ->set('rejectionReason', 'Not a fit for our campus.')
        ->call('reject', $theirs->id)
        ->assertForbidden(); // or assert exception / no change
}

// Jobs visibility
public function test_institute_jobs_only_show_accepted_collaborations(): void
{
    $institution = Institution::factory()->create(['is_active' => true]);
    $officer = User::factory()->create(['institution_id' => $institution->id]);
    $officer->assignRole(Role::Institute->value);

    $visibleEmployer = Employer::factory()->approved()->create();
    $hiddenEmployer = Employer::factory()->approved()->create();

    EmployerInstitution::factory()->create([
        'employer_id' => $visibleEmployer->id,
        'institution_id' => $institution->id,
        'status' => EmployerInstitutionStatus::Accepted,
    ]);
    EmployerInstitution::factory()->create([
        'employer_id' => $hiddenEmployer->id,
        'institution_id' => $institution->id,
        'status' => EmployerInstitutionStatus::Pending,
    ]);

    $visible = JobListing::factory()->create(['employer_id' => $visibleEmployer->id]);
    $hidden = JobListing::factory()->create(['employer_id' => $hiddenEmployer->id]);

    Livewire::actingAs($officer)
        ->test(\App\Livewire\Institute\Jobs::class)
        ->assertSee($visible->title)
        ->assertDontSee($hidden->title);
}
```

Update `EmployerApprovalTest` institute Livewire approve/reject cases: either remove institute KYB path from Livewire and keep action-level SA tests, or mark institute UI tests as collaboration-focused. **Super Admin** `/admin/employers` may keep `ApproveEmployer` / `RejectEmployer` / `SuspendEmployer` for account-level status.

- [ ] **Step 2: Implement Accept / Reject actions**

```php
// AcceptEmployerCollaboration::handle(EmployerInstitution $pivot, User $actor): EmployerInstitution
// assert actor institute.institution_id === pivot.institution_id OR superadmin
// set status Accepted, clear rejection_reason, responded_at/by, activity log 'employer.collaboration.accepted'
```

```php
// RejectEmployerCollaboration — require non-empty reason (min 5), status Rejected, log 'employer.collaboration.rejected'
```

- [ ] **Step 3: Rewrite Institute `Employers` Livewire**

- Filter: `pending` (default) | `accepted` | `rejected` | `all` on **collaborations** for `Auth::user()->institution_id`
- Methods: `accept(int $id)`, `reject(int $id)` calling new actions
- Drawer shows employer company, reg id, phone, user email, rejection reason field
- Remove calls to `ApproveEmployer` / account-level `RejectEmployer` / `SuspendEmployer` from institute UI (leave those for admin portal)

Update blade copy: “Collaboration requests” not “KYB approval”.

- [ ] **Step 4: Scope `Institute\Jobs`**

```php
$institutionId = Auth::user()?->institution_id;
$query = JobListing::query()
    ->with(['employer', 'sector', 'reports'])
    ->whereHas('employer.collaborations', function ($q) use ($institutionId) {
        $q->where('institution_id', $institutionId)
            ->where('status', EmployerInstitutionStatus::Accepted);
    })
    ->latest();
```

If `$institutionId` null, return empty collection (or abort 403).

- [ ] **Step 5: Run tests**

Run:

```
php artisan test --filter=EmployerCollaboration
php artisan test --filter=InstituteJobsCollaborationVisibilityTest
php artisan test --filter=EmployerApprovalTest
php artisan test --filter=EmployerJobListingTest
```

Expected: PASS. Pending employer still blocked from job form; newly registered approved+verified employer can open create.

Add one test: register employer (approved) + mark email verified → `get(route('employer.jobs.create'))` assertOk **without** collaboration Accept.

- [ ] **Step 6: Commit** (skip unless user asked)

```bash
git commit -m "feat: institute accept/reject collaboration gates job visibility"
```

---

### Task 6: Employer overview note + CURSOR_CONTEXT

**Files:**
- Modify: `app/Livewire/Employer/Overview.php`
- Modify: `resources/views/livewire/employer/overview.blade.php`
- Modify: `docs/CURSOR_CONTEXT.md`

**Interfaces:**
- Consumes: `employer.collaborations` counts
- Produces: non-blocking banner “N institute collaboration(s) pending”; docs reflect Real employer self-reg + collaboration

- [ ] **Step 1: Overview** — if approved and pending collab count > 0, show muted banner; Post a job still available when approved (existing).

- [ ] **Step 2: Update CURSOR_CONTEXT** Register / Employer / Institute Employers / Jobs rows:

- Employer register: Real — phone required, preferred institutes, `approval_status=approved` at create, post after email verify
- Collaboration pivot + notify on Verified
- Institute employers: collaboration Accept/Reject (not KYB gate for posting)
- Institute jobs: only accepted collaborations
- Spec link to `2026-12-11-employer-self-registration-collaboration-design.md`

- [ ] **Step 3: Pint + full related suite**

```
vendor/bin/pint --dirty
php artisan test --filter=Employer
php artisan test --filter=InstituteRegistrationTest
php artisan test --filter=StudentRegister
```

- [ ] **Step 4: Commit** (skip unless user asked)

```bash
git commit -m "docs: record employer self-reg and collaboration behaviour"
```

---

## Self-review (spec coverage)

| Spec requirement | Task |
|---|---|
| 8-4 / 6-6 / multi preferred institutes UI | 3 |
| Phone required | 2, 3 |
| ≥1 institute; Select2 + select-all | 3 |
| Pending pivots at register | 1, 2 |
| `approval_status=approved` at create | 2 |
| Notify on Verified only | 4 |
| Accept/Reject per institute | 5 |
| Jobs visible to institute only after Accept | 5 |
| Posting without SA / without Accept | 2, 5 tests |
| Activity log Accept/Reject | 5 |
| Student/institute paths unchanged | 6 regression |
| CURSOR_CONTEXT | 6 |

No TBD placeholders; names consistent (`employer_institution`, `EmployerInstitutionStatus`, `AcceptEmployerCollaboration`).
