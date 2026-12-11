# Employer self-registration + institute collaboration — design

**Date:** 2026-12-11  
**Status:** Approved for planning  
**Approach:** Fortify employer register UI + M2M collaboration pivot; posting unlocked after email verify; institute job visibility after Accept

## Goal

Polish employer self-registration (responsive grid, required phone, preferred institutes multi-select). After the employer verifies email they can post jobs without Super Admin or institute approval. Preferred institutes receive a collaboration request email; they Accept or Reject. An institute only sees that employer’s job posts after Accept.

## Decisions locked

| Topic | Choice |
|---|---|
| Posting gate | After email verification only — no Super Admin approval required |
| Collaboration Accept | Required for **institute visibility** of that employer’s jobs — not for posting |
| Reject | Per-institute; does not block employer posting |
| Preferred institutes | Multi-select (≥1); Select2 searchable + select-all |
| Notify | On email verified — email institute users of each preferred institution |
| Commit | Do not commit unless explicitly asked |

## Out of scope

- Requiring Super Admin (or institute Accept) before posting  
- Scoping the **student** job catalogue by campus  
- Multi-recruiter company accounts  
- Changing student/institute register paths except shared form layout/submit wiring  

## Register form (Employer tab)

Grid (Tailwind 12-col from `sm` up; stack on mobile):

1. Company name — **8** · Registration / tax ID — **4**  
2. Work email — **6** · Phone — **6** (both required)  
3. Preferred institutes — full width: Select2 multi-select (search; select all active institutes); ≥1 required  
4. Password — **6** · Confirm password — **6**  
5. Consent  

Enable employer submit (same card as student/institute).

## Data model

### Existing `employers`

- Unchanged columns; posting no longer waits on Career Office / Super Admin review for this flow.  
- On successful register: create employer row. Prefer **`approval_status = approved`** at create (or equivalent) so `employer.approved` middleware allows posting after verify — **or** set approved on `Verified` event. Spec choice for plan: **approved at create** so verify alone unlocks dashboard posting; keep status enum for reject/suspend tooling later.  
- Phone required at validation.

### New pivot `employer_institution` (name may be `employer_institutions`)

| Column | Notes |
|---|---|
| `id` | PK |
| `employer_id` | FK |
| `institution_id` | FK |
| `status` | `pending` \| `accepted` \| `rejected` |
| `rejection_reason` | Nullable text |
| `responded_at` | Nullable |
| `responded_by` | Nullable FK users |
| timestamps | |
| unique | `(employer_id, institution_id)` |

Register stores selected institutes as **pending** rows (or create rows on Verified — plan: **create pending rows at register** so preferences persist even before verify; **send mail only on Verified**).

## Flows

### Register → verify → post

1. Employer submits form → user `employer` role + employer profile + pending collaboration pivots.  
2. Email verification required.  
3. After verify: can post jobs (existing employer job UI).  
4. On Verified: notify users with `institute` role whose `institution_id` is in the preferred set (active institutions).  

### Institute Accept / Reject

1. Institute portal shows pending collaboration requests for their institution.  
2. **Accept** → pivot `accepted`; institute job lists / employer visibility include this employer’s published jobs.  
3. **Reject** → pivot `rejected` + short reason; that institute does **not** see the employer’s jobs; employer posting unaffected.  
4. Activity-log Accept/Reject with actor.

### Visibility rule

An institute “sees” an employer’s jobs iff there is an `accepted` pivot for that employer × institution. Pending/rejected → not shown in institute job/employer collaboration views.

## UI / notifications

- Select2 multi-select styled like register institute single-select; options = active institutions (same registrable / active list as product allows for collaboration — **active institutions**).  
- Mail: plain branded notification — company name, reg id, contact email/phone, Accept/Reject CTA link into institute portal.  
- Employer overview: optional short note that collaboration is pending with N institutes (does not block Post a job).  

## Security

- Pivot scoped: institute users only Accept/Reject for their own `institution_id`.  
- Super Admin may view all; no required Super Admin approve for posting.  
- Sanitize company name / registration id / rejection reason.  
- Rate limits unchanged.  

## Testing

- Register with phone required + ≥1 institution; pivot rows pending.  
- Unverified employer still blocked from posting (existing verified middleware).  
- Verified employer can open job create without institute Accept.  
- Verified event sends notification(s) (faked mail).  
- Institute Accept → visible; Reject → not visible; other institute unaffected.  
- Duplicate pivot prevented.  
- Student/institute register paths still pass.

## Success criteria

- Employer form matches 8-4 / 6-6 / multi-select preferred institutes.  
- Posting after email verify without Super Admin or collaboration Accept.  
- Institutes notified on verify; see jobs only after Accept.
