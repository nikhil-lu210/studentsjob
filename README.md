# StudentsJob

StudentsJob is the software artefact for an MSc dissertation on institutionally verified student employment matching, using Neapolis University Pafos and the Paphos labour market as the case. It is a multi-campus web application: a Career Office verifies students and employers, campuses and companies form explicit partnerships, and work-hour and timetable rules are applied in software before a student can apply.

The data in a seeded database is synthetic. Do not load real student, passport, or employment records into this prototype.

## 1. Research role of the artefact

The dissertation uses Design Science Research: build an artefact, exercise it, and derive design principles. The problem the software addresses is information asymmetry in student hiring. Public job boards do not prove that an applicant is an enrolled student, do not know the student's timetable, and do not enforce weekly work limits. Employers cannot cheaply check legitimacy. Students cannot cheaply check that an employer is known to the university.

Institutional verification in this prototype is simulated. Document approval and campus review are not real university identity checks or work-permit checks. Portal pages say this wherever a verification status is shown.

The design claim is that the institution can be the trust intermediary:

1. A student account is tied to an institutional email domain, then to identity documents that the Career Office approves.
2. An employer account cannot publish to a campus until that campus accepts a collaboration.
3. Hour caps, employment type, class overlap, availability, and required skills are evaluated from dated rule sets, the student's timetable, and a shared skills list, not left as text on the vacancy.
4. Each campus only sees its own students. An employer only sees a student who has applied to one of that employer's jobs.

| Research idea | What this build does |
|---|---|
| Institutional verification as a trust signal | Domain-bound registration, document approval, employer approval, and campus–employer collaboration with an explicit status |
| Compliance inside the architecture | Versioned compliance rule sets, checks at apply time, and a stored compliance decision |
| Schedule-aware matching | Class routines, a student timetable, and a class-overlap check against the vacancy's days and hours |
| Closed campus network | Five seeded Cyprus institutions, each with its own domain, Career Office, students, and partners |
| Auditability for a thesis defence | Activity log on approvals, bans, collaborations, and listing changes. In-app notices record what each party was told |

The following were discussed in early design notes and are **not** part of this build. Do not cite them as implemented features: a TAM survey module, a researcher role, anonymised CSV export of survey responses, in-application messaging, interview scheduling, an hours ledger of worked time, star ratings, or a separate placement record beyond an accepted application.

## 2. Stack

| Layer | Choice |
|---|---|
| Application | Laravel 13, PHP 8.3+ |
| Interface | Livewire 4, Blade, Tailwind CSS 4, Alpine.js |
| Auth | Laravel Fortify (email verification, password reset, optional passkeys and two-factor) |
| Roles | `spatie/laravel-permission` |
| Audit | `spatie/laravel-activitylog` |
| Files | `spatie/laravel-medialibrary` for student documents |
| Spreadsheets | `maatwebsite/excel` for Career Office exports |
| Job URLs | Hashids (`vinkla/hashids`), so listing ids are not sequential in the address bar |
| Identity numbers | HMAC with `IDENTIFIER_HASH_KEY`, separate from `APP_KEY` |
| Tests | PHPUnit, SQLite in memory |
| Local mail | Mailpit (SMTP `127.0.0.1:1025`, inbox `http://127.0.0.1:8025`) |

Filament is installed. The four portals used in the study (student, employer, Career Office, Super Admin) are Livewire pages under `routes/web.php`, not Filament resources.

Time is stored in UTC. Dates that mean "a day in Cyprus" use `APP_BUSINESS_TIMEZONE` (`Asia/Nicosia`).

## 3. Local setup

This copy is developed under Laragon at `https://studentsjob.test`, with MySQL database `studentsjob`.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Set at least:

- `APP_URL` to the local site URL
- `DB_*` for MySQL (the example file ships with SQLite for a zero-config boot)
- `IDENTIFIER_HASH_KEY` to 64 hex characters (`php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"`)
- `MAIL_MAILER=smtp`, `MAIL_HOST=127.0.0.1`, `MAIL_PORT=1025` when Mailpit is running

Then:

```bash
php artisan migrate
php artisan db:seed
npm install
npm run build
```

`php artisan db:seed` loads institutions, demo accounts, sectors, skills, the academic calendar, the prototype compliance pack, the NUP programme catalogue, employers, students, vacancies, class routines, timetables, applications, and the synthetic RQ3 edge-case set. It refuses to invent employers or institutions when `APP_ENV=production`.

The RQ3 set can also be loaded on its own with `php artisan db:seed --class=Rq3EvaluationSeeder`: 20 students, 10 employers, and 30 jobs on `rq3.studentsjob.test`. The expected eligibility and ranking for each scenario are written in `tests/Feature/Evaluation/Rq3ScenarioTest.php` before the suite runs. The report counts constraint violations and ranking errors separately. Overnight shifts cannot be posted. Touching availability periods count as continuous. Overlapping periods are rejected.

Matching is a documented rule-based procedure. It is not an AI or machine-learning model. Hard constraints run first: the student must be available for the whole shift on every work day, the job plus accepted hours and declared outside work must stay within the student's own weekly hour limit, and every required job skill must be listed. Eligible jobs are then scored from 0 to 100 for skills and for preferences. The overall score is 60% skills and 40% preferences, from `config/recommendations.php`. Ties use skills score, then preferences score, then newer publish time, then lower listing id. The same checks and score rank employer applicants. Documents approval is a label only.

`php artisan db:seed --class=LoadEvaluationSeeder` loads a separate synthetic performance set on `load.studentsjob.test`: 200 students, 20 employers, and 100 jobs, with applications on every vacancy. It also writes `evaluation/jmeter/data/accounts.csv`, so each virtual user can sign in with a different account. The ordinary `db:seed` command does not load this set. Seed it only on the evaluation database.

Performance efficiency is measured with Apache JMeter in non-GUI mode. Set `JMETER_HOME` to the JMeter folder. `LOAD_BASE_URL` defaults to `http://studentsjob.test`. Then:

```powershell
powershell -File evaluation/scripts/record-environment.ps1
powershell -File evaluation/scripts/run-phpunit.ps1
powershell -File evaluation/scripts/prepare-load-data.ps1
powershell -File evaluation/scripts/run-jmeter.ps1
```

The JMeter plan signs in, then requests the student job list, the student recommendations view, and the employer ranked-applicants view. Each thread reads one account from the CSV and keeps that account for the whole run. A successful login is recognised by the signed-in portal label. Load levels are 10, 25, 50 and 100 users, with a 30 second ramp-up, about 3 minutes per run, and 3 runs per level. Each run keeps the JTL file, the JMeter log, the HTML report, and CPU and memory samples for the application and database processes. `evaluation/scripts/summarize-jmeter.ps1` writes the per-request mean response time, 95th percentile, throughput and error rate, averages CPU and memory for each run, excludes runs whose JMeter exit code is not zero or whose log records an uncaught thread error, and averages the remaining runs at each level. Raw outputs stay under `evaluation/output/`. Git tracks the curated audit pack only: PHPUnit JUnit XML and logs, environment records, JMeter summary and per-run metric CSVs, CPU/memory CSVs, `html/statistics.json`, `MANIFEST.md`, and `SHA256SUMS`. Raw `.jtl` files, JMeter HTML dashboards, JMeter logs, and `evaluation/jmeter/data/accounts.csv` stay untracked. Record the environment on the frozen commit before the runs. Do not treat a development working tree as the evaluation baseline. The RQ3 scenario test writes the constraint-violation and ranking-error counts to `storage/app/rq3-evaluation-report.txt` even when the test passes.

`migrate:fresh` destroys the database. Use it only when a clean synthetic dataset is intended.

Run the test suite with `php artisan test`. Tests use SQLite in memory and do not touch the MySQL database.

### Demo accounts

Seeded walkthrough accounts use synthetic emails only. Passwords are local seeder defaults and are not published in this repository.

| Email | Role |
|---|---|
| `admin@studentsjob.work` | Super Admin |
| `institute@studentsjob.work` | Career Office (first seeded campus) |
| `employer@studentsjob.work` | Employer, Northwind Analytics Ltd, partnered with NUP |
| `student@studentsjob.work` | Student |
| `alumni@studentsjob.work` | Alumni |
| `career@nup.ac.cy` | NUP Career Office |
| `career@{campus-domain}` | Career Office of each other seeded campus |
| `student001@nup.ac.cy` | Synthetic NUP student used in walkthroughs |
| `rq3.student01@rq3.studentsjob.test` | RQ3 scenario student |
| `{company-slug}@employers.test` | Seeded companies (Blue Jetty Cafe, Coral Bay Inn, and the others in `EmployerSeeder`) |

A freshly created student, employer, or Career Office user receives the temporary password by email. The password is not stored in the in-app notification body.

## 4. Actors

| Role | Home | Responsibility |
|---|---|---|
| Guest | `/` | Read the public explanation and register as a student or an employer |
| Student | `/student` | Complete onboarding, maintain a timetable, browse eligible vacancies, apply, accept or decline offers |
| Alumni | `/student` | Same portal. Weekly hour caps no longer apply |
| Employer | `/employer` | Wait for approval, request campus partnerships, post vacancies, hire |
| Career Office | `/institute` | One campus only. Approve documents, partnerships, and internship matches. Maintain the academic setup |
| Super Admin | `/admin` | All campuses. Create institutes, employers, students, and vacancies. Ban accounts. Impersonate a user. Configure mail |

A Super Admin can open **Login as** on a student, employer contact, or Career Office staff row. Sign out then reads **Logout & Go back to Superadmin** and restores the admin session. A Super Admin cannot impersonate another Super Admin or a banned account.

## 5. Data flow

```mermaid
flowchart LR
  subgraph trust [Trust boundary]
    Campus[Institution and domain]
    Office[Career Office]
    Docs[Identity documents]
    Partner[Campus-employer collaboration]
  end
  subgraph work [Work boundary]
    Vacancy[Vacancy]
    Rules[Compliance rule set]
    Timetable[Class timetable]
    Application[Application]
  end
  Student[Student] --> Campus
  Student --> Docs
  Office --> Docs
  Employer[Employer] --> Office
  Office --> Partner
  Employer --> Vacancy
  Partner --> Vacancy
  Vacancy --> Rules
  Student --> Timetable
  Rules --> Application
  Timetable --> Application
  Student --> Application
  Application --> Employer
  Application --> Office
```

1. An institution has one email domain. A student address must be `local-part@that-domain`. Career Office addresses for that campus use the same domain.
2. The student completes onboarding. Documents move to `pending`. The student can browse. Apply stays locked until documents are `approved`.
3. The employer registers and stays `pending` until a Career Office or Super Admin approves the company. A rejected or suspended company cannot publish.
4. Publishing to a campus requires an `accepted` collaboration between that company and that campus. A Career Office post (no employer) is visible only to that campus's students.
5. On apply, the compliance checker reads the active rule set, the student's status, the current academic period, the student's own weekly hour limit, the timetable, availability, and required job skills. The verdict is stored. A blocking verdict stops the application.
6. The employer moves the application through the pipeline. Accepting an offer counts toward `positions_to_fill`. When accepted hires reach that number, the vacancy leaves the open catalogue.
7. Notices are written to `notifications` for the bell menu and `/notifications`. Email is sent only when the mail rules allow that actor to send and that recipient to receive. Password reset and email verification are exempt from those rules.

## 6. Features by role

Every signed-in role also has the notification bell, the full notifications page, account settings, and sign-out. A Super Admin who is impersonating someone sees **Logout & Go back to Superadmin** instead of a normal sign-out.

### 6.1 Guest

- Read the public home page.
- Register as a student with an institutional email address.
- Register as an employer with company details.
- Sign in, verify email, and reset a password.

### 6.2 Student and alumni

The sidebar shows the campus, student id, programme, and whether documents are approved, in review, or rejected. Alumni use the same portal. Their weekly hour cap is lifted.

**Dashboard.** Open roles that fit the campus and the hour cap, applications still in progress, offers waiting for an answer, and the current weekly work cap. Outcome boxes and a monthly or yearly chart of the student's own applications. The top eligible recommendations, using the same score as the recommendations page. The latest applications, with job, company, status, and date. A warning when documents are rejected or still blocking new applications.

**My profile.** Personal and academic details after onboarding. Students pick skills here with a searchable Select2 multi-select from the shared list. Other experience can still be free text. Preferred job categories and preferred job types are optional and can be changed here later.

**Recommendations.** Stable URL `/student/recommendations`. Only jobs that pass the hard eligibility checks are ranked. Each ranked job shows a skills score and a preferences score from 0 to 100, and an overall score that starts at 60% skills and 40% preferences. Those weights live in `config/recommendations.php`. A short reason such as schedule compatibility, skills matched, and preferred category or job type is shown with the job. Jobs that fail a hard constraint are listed separately with that reason and are not ranked. Opening this page does not create an application or a compliance decision.

**Verified Jobs.** Vacancies the student is allowed to see. Each card says **Already applied** with the application status, or **Not applied**. Filters for full-time, part-time, internship, visa sponsorship, sector, weekly hours, and text search. The jobs list itself is still ordered by how many preferred skills match the student's skills, then by whether the job matches a preferred category or job type, then by publish date. Preferences never hide a job. A student with no preferences keeps the skill-then-date order. A job that fails a hard constraint stays on the list with that reason. The recommendations page uses the weighted score instead. A locked role explains why it cannot be applied to. The job page shows the same **Already applied** or **Not applied** badge, the schedule, pay, description, and the job's required and preferred skills. A missing required skill blocks apply, with the skill named. A missing preferred skill does not. Apply sends a note. From that page the student can withdraw, accept or decline an offer, or leave an accepted job. Report sends the vacancy to the Career Office.

**Applications.** Every application, filterable by status. Withdraw while the status is submitted, viewed, or shortlisted. Accept or decline an offer. After accepting, **Leave this job** ends the placement and frees those weekly hours. **Open offers** is the same pipeline limited to offers that still need an answer.

**Legal & CV Passport.** A work-eligibility summary for this student: name, email, student id, campus, programme, and weekly cap. Upload a CV, certificate, and transcript (PDF, JPG, or PNG, up to 5 MB).

**Class timetable.** The student's own classes for the current term. Apply checks these slots against the vacancy's days and times.

**Weekly hour limit.** Each student sets a maximum number of weekly working hours on **My profile**, from 1 to 40, default 20. A job is excluded when accepted jobs, declared outside work, and this job would go over that limit. The Career Office and Super Admin can edit the same value in the same range.

**Career Office.** A page for the campus careers contact. The sample advisor conversation on that screen is placeholder text, not a live message thread.

### 6.3 Employer

Until the company is approved, the only working screen is the dashboard explanation (pending, rejected, or suspended). After approval the sidebar shows the company name, registration id, and approval status.

**Dashboard.** Vacancy, application, hire, and campus counts. Outcome boxes and a monthly or yearly chart. Bars for draft, active, paused, and closed vacancies, and for collaboration statuses. Recent applications and the latest listings. **Post a job** starts a new vacancy.

**Verified CVs.** Students who have applied to this company. This is not a campus-wide student directory. Filters cover new submissions, shortlisted applicants, and offers. Each row can open that student's application counts. The profile a recruiter opens is the applicant view: study summary and the jobs they applied to here. Passport number, residence number, and classroom location are not shown. CV, certificate, and transcript can be downloaded for an applicant. Passport and residence files cannot.

**Vacancies.** All openings, with application count, hired places, status, and deadline. Create and edit a listing: title, sector, employment type, weekly hours, days, start and end times, pay, dates, location, how many people to hire, and up to eight skills from the shared list, each marked required or preferred. Save as draft or publish. On the vacancy page, review applicants, publish, pause, or close. Pause and Close are not on the list. Closing or pausing tells students who already applied. After a listing has applications, its skills cannot change. Stable URLs `/employer/jobs/{hash}` and `/employer/jobs/{hash}/applicants` show that vacancy's applicants only. Applicants who currently pass every hard constraint are ranked with the same eligibility checks and the same weighted score as the student recommendations page. Each ranked applicant shows the overall score and a short reason. Applicants who no longer pass are listed separately with the hard-constraint reason and are never ranked above eligible applicants. Documents approval appears as a label. It does not change the rank and it never overrides a hard constraint. Opening the page does not create a compliance decision. An applicant who has already accepted this same job is rechecked without counting that job's hours twice.

**Applications.** Every application to this company. Pending means submitted, viewed, and shortlisted. Offers and placements are separate filters. From a row the recruiter can mark the application viewed, shortlist, send an offer (hours and start date), or reject. Rejecting someone who was already hired frees a place only while the listing is still published.

**Institutes.** Campuses and the collaboration status with each. Request a new collaboration. Accepted campuses are where this company's jobs are shown. Each campus row can open how many of that campus's students applied, and to which jobs.

### 6.4 Career Office

The office sees one campus. Badges on the menu count documents waiting, partnership requests, reported vacancies, open applications, and internships that need confirmation.

**Dashboard.** The four queues above, then campus totals for students, accepted partners, visible vacancies, and applications. Outcome boxes open the matching application filter. A monthly or yearly chart. Student bars for running, final semester, alumni, and semester not set. Vacancy bars for draft, active, paused, and closed. Partner bars for accepted, pending, rejected, and ended.

**Students.** Everyone enrolled at this campus. **Approval Request** is the document queue. **Assign New** creates a student on this campus's email domain and emails the sign-in details. The student page has four tabs:

- Personal information, with edit and delete.
- Academic information: programme, session, semester, and class rooms.
- Applications, with the same outcome counts as the rest of the portal.
- Documents: CV, passport, residence, certificate, and transcript. Approve, reject, or revoke. The office can upload on the student's behalf.

The office cannot ban a student. That action belongs to Super Admin.

**Employers.** Accepted partners, with active vacancies and applications from this campus against the company's total. **Requests** is the pending collaboration queue: accept or reject with a reason. **Collaborate New** adds a company that is not yet a partner. Ending a collaboration is done from the employer page, with a reason, and emails the company. The office cannot suspend the company on the platform. That is a Super Admin action.

**Vacancies.** Openings posted by this office and openings from accepted partners. Create a job for an employer or for the office itself, including required and preferred skills from the shared list. The vacancy page shows listing facts, skills, and applications. Unpublish is on that page, not on the list. **Reported** lists student reports. The office can unpublish a listing it created.

**Applications.** All applications from this campus. Pending, offers, and placements are filters. For a job the office posted, the office can shortlist, offer, or reject. Internship confirmations are the accepted internship offers still waiting for the office to confirm or refuse the match.

**Reports & export.** Campus counts and a student export (name, email, student id, document status, student status). The export is written to the activity log.

**Academic setup.** A setup guide, the academic calendar, sessions and programmes, and class routines. A routine is tied to a session and programme. Replacing a routine that overlaps an accepted job notifies the student and the office.

**Settings.** Campus profile (name, domain, support contact), Career Office staff, and the signed-in user's account settings. Adding a colleague emails that person their password.

**Compliance rules.** Read the active rule set: who may work, blocked employment types, first-semester cap, teaching and non-teaching weekly caps, and sector rules. The office does not publish a new rule set.

### 6.5 Super Admin

The sidebar is the platform, not one campus. Danger actions (ban, deactivate, unpublish, delete) sit on the detail page, not on the list.

**Dashboard.** Institutes, students, employers, and vacancies, each opening its list. Application outcomes across every campus, with a monthly or yearly chart. Vacancy and employer breakdowns. Employers still waiting for approval.

**Institutes.** All, active, and inactive. Create a campus and the first Career Office login on that domain. The institute page has the campus record, staff, students, partners, and openings. Activate or deactivate the campus. Add or end an employer collaboration. Each Career Office staff row has **Login as**. Deactivate is on this page, not on the institute list.

**Employers.** All, pending, approved, and suspended. Create a company that is approved immediately, with no campus yet. The employer page has the company, campuses, vacancies, and applications. Approve, reject, or suspend. Suspend unpublishes live listings. Ban or restore the contact login. **Login as** the contact. Review a pending company from the list. Reject and suspend stay on the detail page.

**Students.** All, pending documents, and alumni. Create a student by picking the campus. The email is the local part plus that campus's domain, and the password is emailed. The student page matches the Career Office student page and adds passport number, residence number, ban, and unban. **Login as** the student.

**Vacancies.** All, active, paused, closed, draft, and reported. Create a vacancy as an approved employer, as a draft or published, including skills from the shared list. The vacancy page has the listing, its skills, and its applications. Unpublish is on that page only.

**Settings → Email.** Three separate forms. **Save mail server** stores the mailer, host, port, encryption, username, password, and from address. A blank password keeps the current one. **Save email rules** sets Receive and Send for Super Admin, Career Office, Employer, Student, and Alumni. In-app notices still appear when mail is off. Password resets and email verification still send. **Save demo warning** adds a highlighted note to every outgoing email, including resets and verification. The note names the thesis author, Neapolis University Paphos, the MSc in Information System & Digital Innovation, supervisor Dr. Salomi Evripidou, and the thesis title, and asks unexpected recipients to ignore the message. It stays off until that switch is saved.

## 7. Workflows

### 7.1 Student

1. Register with an institutional email. Verify the inbox.
2. Finish onboarding: personal data, student status (`cypriot`, `eu`, or `third_country`), programme, intake, passport and, when required, a residence document. Skills come from the shared list. Preferred job categories and job types are optional. Requirements live in `config/student_documents.php`.
3. Wait for document approval. Rejection shows the reason on the dashboard. Updating the documents returns them to `pending`.
4. Open **Class timetable** and record classes for the current term. Apply is blocked with an explanation if the timetable required by the rules is missing.
5. Browse **Verified Jobs**. The list is already limited to published, unfilled, in-date vacancies that the campus may see and that fit the weekly allowance.
6. Apply with a short note. Status becomes `submitted`.
7. Track **Applications** and **Open offers**. Withdraw while the application is still `submitted`, `viewed`, or `shortlisted`. Accept or decline an offer.
8. After the teaching semesters end, or in the thesis semester with no classes, the profile is treated as alumni for the hour cap. The role can be synced to `alumni`.

### 7.2 Employer

1. Register the company. The dashboard stays on the pending, rejected, or suspended explanation until the company is `approved`.
2. Request a collaboration with a campus, or wait for a Career Office to add the company. Statuses are `pending`, `accepted`, `rejected`, and `ended`.
3. Post a vacancy as a draft or publish it. Fields include sector, employment type, hours, days, clock times, pay, dates, how many people to hire, and required or preferred skills from the shared list.
4. Review applications. **Pending** in the employer list means `submitted`, `viewed`, and `shortlisted`. The employer can view, shortlist, offer, or reject. Rejecting a hire reopens a place only while the listing stays published.
5. Pause or close a vacancy from the vacancy page. Students who have applied are notified. Those actions are not on the vacancy list.

### 7.3 Career Office

The office is scoped to `users.institution_id`. It cannot see another campus's students and cannot suspend the whole platform.

1. Dashboard: queues for pending documents, partnership requests, internship confirmations, and reported vacancies, plus campus charts.
2. Approve or reject identity documents. Approve, reject, or end employer collaborations.
3. Post a vacancy on behalf of the campus, including skills from the shared list, or review vacancies from accepted partners.
4. Confirm or refuse an internship after a student accepts an internship offer. Hours are not treated as confirmed until the office agrees.
5. Academic setup: calendar, sessions and programmes, and class routines. Uploading a routine that clashes with an accepted job notifies the student and the office.
6. Reports and export for the campus. Compliance rules are readable here. Super Admin owns rule changes.
7. Invite another Career Office user. The password typed in the form is the sign-in password, and it is emailed once.

### 7.4 Super Admin

1. Dashboard across every campus: institutes, students, employers, vacancies, and application outcomes.
2. Create an institute (campus plus a Career Office login on that domain), an employer (approved immediately; campuses are added later), a student (email local-part plus the selected campus domain), or a vacancy in the name of an approved employer.
3. Open any student, including passport number, residence number, and class rooms. Lists do not show those numbers. Employers never receive them.
4. Ban or restore a non-admin account. Ban clears database sessions and emails the user. Company suspension is separate: it sets the employer to `suspended` and unpublishes live listings.
5. Deactivate a campus. New collaboration requests to that campus stop, and the Career Office is notified.
6. **Settings → Email** stores SMTP in `mail_settings` and overrides the environment at send time. It does not rewrite `.env`. A second form sets, per role, whether that role may send mail and whether that role may receive mail. In-app notices are never switched off by those checkboxes.

## 8. Application pipeline

```mermaid
stateDiagram-v2
  [*] --> submitted
  submitted --> viewed
  viewed --> shortlisted
  submitted --> shortlisted
  shortlisted --> offered
  offered --> accepted
  offered --> declined
  submitted --> rejected
  viewed --> rejected
  shortlisted --> rejected
  offered --> rejected
  accepted --> rejected: hire ended
  accepted --> left: student leaves
  submitted --> withdrawn
  viewed --> withdrawn
  shortlisted --> withdrawn
```

`viewed` is recorded when the employer opens the application. It does not send a notice. Every other transition notifies the other party. An accepted internship also asks the student's Career Office to confirm the match.

A hired student leaves from **Applications → My applications → Leave this job**, with a short reason. The status becomes `left`, those hours stop counting toward the weekly cap, the employer and the Career Office are told, and the place opens again while the vacancy stays published. The student cannot apply again to that same vacancy. The employer still ends a hire with **Reject hire**.

The Career Office and Super Admin student profile shows **Currently working**: each accepted job and employer, linked to that role's job page and employer page.

A vacancy is open to students only when it is `published`, the business-day deadline has not passed, and accepted hires are fewer than `positions_to_fill`.

## 9. Who may see a vacancy

| Posted by | Visible to |
|---|---|
| A campus Career Office | Students of that campus |
| An approved employer, with an accepted collaboration | Students of each accepted campus |
| Neither an employer nor a campus | Not used by the seeded flows |

Students of campus A cannot apply to an employer who is only partnered with campus B. Ending a collaboration hides that employer's jobs from that campus.

## 10. Compliance and the academic year

Rules live in `compliance_rule_sets` and `compliance_rules`, with `effective_from` / `effective_to`. The seeded pack is labelled `prototype-2026-12`. Its notes say the numbers are a research reading, not legal advice, and `is_verified` is false until a Super Admin confirms them.

Seeded checks include:

- Whether that student status may work, and which employment types are blocked. Third-country students are blocked from full-time in the seed.
- A first-semester cap (seeded at 20 hours).
- A weekly cap suggested by the rule set for teaching periods (20) and non-teaching periods (38). The student's own weekly limit decides eligibility. The rule-set number is shown as information when it differs.
- Sector permission.
- Overlap between the vacancy's working days and times and the student's class slots.
- Cover of the whole shift on every work day by the student's saved availability. Periods that touch end to end count as one continuous window. A student with no availability cannot apply.
- Required job skills. A student who does not have every required skill cannot apply. Preferred skills never exclude a job; they only change ranking.

The checker runs when a student applies. The result is stored in `compliance_decisions`.

Alumni are not hour-limited. A finished programme, and the last teaching semester when it is thesis with no classes, still respect the student's own weekly hour limit. Programme length is `teaching_semester_count` on the programme. The seeded BSc Accounting & Finance example uses 3, so the last of those three semesters is the thesis semester.

Class routines belong to the institution, session, and programme. A student timetable is the student's own copy of the classes they attend. A routine upload that collides with an existing hire notifies both the student and the Career Office.

Students record weekly work availability on **Work availability**. They can add, change, and remove periods. A period must end after it starts, and periods on the same day must not overlap. They may ask for suggested free periods from the published class routine, between 08:00 and 20:00, and those suggestions are saved only after the student confirms them. The student, that student's Career Office, and a Super Admin can see the periods. Employers cannot. A job is eligible only when that availability covers the whole shift on every work day. Shifts must start and end on the same day; overnight shifts cannot be posted.

Jobs and students use the same skills list, which has at least 50 skills. During onboarding a student picks skills from that list with a searchable Select2 multi-select, and later they can change those skills on **My profile**. Employers, the Career Office, and Super Admin pick required and preferred job skills the same way. Other experience can still be free text and is not used for matching. An older free-text skill still matches when its name is the same as a catalogue skill.

Students can also say what kind of work they prefer: preferred job categories (sectors) and preferred job types (part-time, full-time, internship). The category list is the shared sector catalogue, which has at least 15 active categories, including the original Hospitality, Retail, and Food service. These preferences are optional during onboarding and can be changed later on **My profile**. A preference never excludes a job and is not a compliance check. Matching jobs rank higher after preferred-skill overlap. A student with no preferences is ranked by preferred skills, then publish date, as before.

## 11. Notifications

The bell shows the latest notices. **New** marks anything with `read_at` still empty. **See all** opens `/notifications`. **Mark all as read** is on both the menu and that page.

| Event | Who is told |
|---|---|
| Application submitted | Student, employer, and the student's Career Office |
| Shortlisted, offered, rejected, or hire ended | Student |
| Offer accepted | Employer, and the Career Office if the offer is an internship awaiting confirmation |
| Offer declined or application withdrawn | Employer |
| Student leaves a job | Student, employer, and the student's Career Office |
| Internship confirmed or refused | Student and employer |
| Documents approved or rejected, including a status change on the student edit form | Student |
| Employer approved, rejected, or suspended | Employer |
| Collaboration requested | Career Office of that campus, and a confirmation to the employer |
| Collaboration accepted, declined, or ended | Employer. Accepted also tells that campus's students a partner joined |
| Vacancy published | Students of the campuses that can see it, when the role is open to students |
| Vacancy paused or closed | Students who have an application that is not withdrawn |
| Vacancy reported | Career Offices of the partner campuses, the posting campus, and the reporter's campus |
| Campus deactivated | That campus's Career Office |
| Account created by Super Admin or by assigning a student | The new user, with the temporary password in the email only |
| Class-routine clash | Student and Career Office staff |
| Ban or unban | That user |
| Password reset and email verification | The user, even when that role's send/receive switches are off |

Mail delivery uses the saved mail server when one exists, otherwise `.env`. A role with **Send** off does not email anyone about its own actions. A role with **Receive** off is skipped as a recipient. Failures to reach SMTP are reported and do not roll back the action. The in-app row is written first.

## 12. Main tables

| Table | Holds |
|---|---|
| `users` | Login, `institution_id` for staff and students, `banned_at` |
| `institutions` | Campus name, unique domain, active flag, support contact |
| `student_profiles` | Student id, status, programme, intake, document status, hour override |
| `student_educations`, `student_experiences`, `student_skills` | Profile history |
| `student_preferred_sectors`, `student_preferred_employment_types` | Optional work preferences used only for ranking |
| `employers` | Company, registration id, approval status |
| `employer_institution` | Collaboration status between one company and one campus |
| `sectors`, `skills` | Taxonomies |
| `academic_terms`, `academic_periods` | Calendar used by the hour-cap period |
| `academic_sessions`, programme and degree tables | Cohort catalogue |
| `institution_class_routines` and slots | Campus timetable templates |
| `student_timetables`, `student_class_slots` | The student's classes |
| `compliance_rule_sets`, `compliance_rules`, `compliance_decisions` | Rules and the verdict stored at apply time |
| `job_listings` | Vacancy, lifecycle, hours, days, times, `positions_to_fill` |
| `job_listing_skills` | Skills attached to a vacancy, marked required or preferred |
| `job_applications` | Pipeline status, offer terms, internship confirmation flag |
| `job_listing_reports` | Student reports |
| `notifications` | In-app notices |
| `mail_settings` | SMTP override and per-role send/receive flags |
| `activity_log` | Audit trail |
| `media` | CV, passport, transcript, and related uploads |

Passport and residence numbers are not stored as raw unique columns for lookup. Uniqueness uses an HMAC (`IDENTIFIER_HASH_KEY`). Rotating that key invalidates existing hashes.

## 13. Routes

| Prefix | Role |
|---|---|
| `/` | Public home |
| `/student` | Student and alumni. Onboarding is available before the profile is complete. The rest of the portal waits for a complete profile |
| `/employer` | Employer. Posting, applicants, and institutes wait until the company is approved |
| `/institute` | Career Office |
| `/admin` | Super Admin |
| `/notifications` | Any signed-in verified user |
| `/settings/profile`, `/settings/security` | Account settings |
| `/staff/student-documents/{profile}/{kind}` | Career Office, employer, or Super Admin download. Employers are refused passport and residence files unless the policy allows the document, and passport and residence are always refused for employers |

Create URLs (`/admin/students/create` and the same pattern for institutes, employers, and vacancies) are registered before the wildcard show URLs.

## 14. Privacy boundaries worth stating in the thesis

- An employer cannot browse the student directory. The candidate appears because that student applied to that employer's vacancy.
- Employers may download a CV, certificate, or transcript for an applicant. They cannot download passport or residence files, and they do not see those numbers or classroom locations.
- Career Office and Super Admin use the staff download route. The Super Admin student page shows the identity numbers. Student lists do not.
- One campus cannot open another campus's students or another campus's own vacancies.
- Guests must sign in. Students cannot open employer or staff areas. Employers cannot open student or staff areas, or another company's vacancy. Career Office staff cannot open student, employer, or Super Admin areas.
- Document files are limited to PDF, JPG, and PNG, at most 5 MB.
- Passwords are hashed by the framework. New accounts must be saved as plaintext into the `password` attribute. Hashing first and then saving double-hashes the secret, and the person cannot sign in.

## 15. Tests and a walkthrough for the defence

`php artisan test` covers registration, onboarding, job visibility, the hiring pipeline, collaboration, documents, impersonation, mail rules, and the dashboards.

A short supervised walkthrough:

1. Sign in as `career@nup.ac.cy` and show the campus dashboard, a student with approved documents, and an accepted employer.
2. Sign in as a partner employer and show that only applicants from collaborating campuses appear.
3. Sign in as `student001@nup.ac.cy` and show a vacancy that fits the hour cap, and the explanation when one does not.
4. Sign in as `admin@studentsjob.work` and show the platform dashboard, email rules, and **Login as**, then return with **Logout & Go back to Superadmin**.
5. Open Mailpit and show one notice that was allowed and, if a role's receive switch is off, that the matching email was not delivered while the in-app notice remains.

## 16. Repository map

```
app/Actions/        Domain operations: apply, offer, collaborate, publish, notify
app/Livewire/       Student, Employer, Institute, Admin, and shared notification UI
app/Support/        Compliance, academic semester, business clock, navigation, mail gate
routes/web.php      Portal routes
database/seeders/   Synthetic Cyprus dataset
evaluation/         JMeter plan, load scripts, and kept raw outputs
tests/Feature/      Behaviour the thesis claims depend on
```

If a sentence in an older design note disagrees with this file, trust the code and this README. Early notes under `docs/superpowers/` record design iterations. They are not a list of shipped features.
