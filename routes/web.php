<?php

use App\Http\Controllers\Admin\ImpersonateController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\Student\DocumentController;
use App\Livewire\Admin\EmailSettings as AdminEmailSettings;
use App\Livewire\Admin\EmployerCreate as AdminEmployerCreate;
use App\Livewire\Admin\Employers as AdminEmployers;
use App\Livewire\Admin\EmployerShow as AdminEmployerShow;
use App\Livewire\Admin\InstituteCreate as AdminInstituteCreate;
use App\Livewire\Admin\Institutes as AdminInstitutes;
use App\Livewire\Admin\InstituteShow as AdminInstituteShow;
use App\Livewire\Admin\JobCreate as AdminJobCreate;
use App\Livewire\Admin\Jobs as AdminJobs;
use App\Livewire\Admin\JobShow as AdminJobShow;
use App\Livewire\Admin\Overview as AdminOverview;
use App\Livewire\Admin\StudentCreate as AdminStudentCreate;
use App\Livewire\Admin\Students as AdminStudents;
use App\Livewire\Admin\StudentShow as AdminStudentShow;
use App\Livewire\Employer\Applicants as EmployerApplicants;
use App\Livewire\Employer\Applications as EmployerApplications;
use App\Livewire\Employer\Candidates as EmployerCandidates;
use App\Livewire\Employer\CandidateShow as EmployerCandidateShow;
use App\Livewire\Employer\CollaborateInstitute as EmployerCollaborateInstitute;
use App\Livewire\Employer\Institutes as EmployerInstitutes;
use App\Livewire\Employer\InstituteShow as EmployerInstituteShow;
use App\Livewire\Employer\JobForm as EmployerJobForm;
use App\Livewire\Employer\Jobs as EmployerJobs;
use App\Livewire\Employer\Overview as EmployerOverview;
use App\Livewire\Home\Index as HomeIndex;
use App\Livewire\Institute\Academic\Calendar as InstituteAcademicCalendar;
use App\Livewire\Institute\Academic\ClassRoutine as InstituteAcademicClassRoutine;
use App\Livewire\Institute\Academic\ClassRoutineShow as InstituteAcademicClassRoutineShow;
use App\Livewire\Institute\Academic\Courses as InstituteAcademicCourses;
use App\Livewire\Institute\Academic\SetupGuide as InstituteAcademicSetupGuide;
use App\Livewire\Institute\Applications as InstituteApplications;
use App\Livewire\Institute\Approvals\Employers as InstituteApprovalsEmployers;
use App\Livewire\Institute\Approvals\Internships as InstituteApprovalsInternships;
use App\Livewire\Institute\Approvals\ReportedListings as InstituteApprovalsReported;
use App\Livewire\Institute\Approvals\Students as InstituteApprovalsStudents;
use App\Livewire\Institute\AssignStudent as InstituteAssignStudent;
use App\Livewire\Institute\CollaborateEmployer as InstituteCollaborateEmployer;
use App\Livewire\Institute\Compliance as InstituteCompliance;
use App\Livewire\Institute\Employers as InstituteEmployers;
use App\Livewire\Institute\EmployerShow as InstituteEmployerShow;
use App\Livewire\Institute\JobForm as InstituteJobForm;
use App\Livewire\Institute\Overview as InstituteOverview;
use App\Livewire\Institute\Reports as InstituteReports;
use App\Livewire\Institute\Settings\Profile as InstituteSettingsProfile;
use App\Livewire\Institute\Settings\Staff as InstituteSettingsStaff;
use App\Livewire\Institute\Students as InstituteStudents;
use App\Livewire\Institute\StudentShow as InstituteStudentShow;
use App\Livewire\Institute\Vacancies as InstituteVacancies;
use App\Livewire\Institute\VacancyShow as InstituteVacancyShow;
use App\Livewire\Portal\Notifications as PortalNotifications;
use App\Livewire\Student\Applications as StudentApplications;
use App\Livewire\Student\Availability as StudentAvailability;
use App\Livewire\Student\Credentials as StudentCredentials;
use App\Livewire\Student\Jobs as StudentJobs;
use App\Livewire\Student\JobShow as StudentJobShow;
use App\Livewire\Student\Offers as StudentOffers;
use App\Livewire\Student\Office as StudentOffice;
use App\Livewire\Student\Onboarding as StudentOnboarding;
use App\Livewire\Student\Overview as StudentOverview;
use App\Livewire\Student\Recommendations as StudentRecommendations;
use App\Livewire\Student\Schedule as StudentSchedule;
use Illuminate\Support\Facades\Route;

Route::livewire('/', HomeIndex::class)->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardRedirectController::class)->name('dashboard');
    Route::livewire('/notifications', PortalNotifications::class)->name('notifications');

    Route::middleware(['role:student|alumni'])->prefix('student')->name('student.')->group(function () {
        Route::livewire('/onboarding', StudentOnboarding::class)->name('onboarding');
        Route::get('/documents/{studentProfile}/{kind}', [DocumentController::class, 'download'])
            ->name('documents.download');
    });

    Route::middleware(['role:student|alumni', 'student.profile.complete'])
        ->prefix('student')
        ->name('student.')
        ->group(function () {
            Route::livewire('/', StudentOverview::class)->name('overview');
            Route::livewire('/jobs', StudentJobs::class)->name('jobs');
            Route::livewire('/recommendations', StudentRecommendations::class)->name('recommendations');
            Route::livewire('/jobs/{hash}', StudentJobShow::class)->name('jobs.show');
            Route::livewire('/applications', StudentApplications::class)->name('applications');
            Route::livewire('/offers', StudentOffers::class)->name('offers');
            Route::livewire('/credentials', StudentCredentials::class)->name('credentials');
            Route::livewire('/schedule', StudentSchedule::class)->name('schedule');
            Route::livewire('/availability', StudentAvailability::class)->name('availability');
            Route::livewire('/office', StudentOffice::class)->name('office');
        });

    Route::middleware(['role:employer'])->prefix('employer')->name('employer.')->group(function () {
        Route::livewire('/', EmployerOverview::class)->name('overview');

        Route::middleware(['employer.approved'])->group(function () {
            Route::livewire('/candidates', EmployerCandidates::class)->name('candidates');
            Route::livewire('/candidates/{profile}', EmployerCandidateShow::class)->name('candidates.show');
            Route::livewire('/jobs', EmployerJobs::class)->name('jobs');
            Route::livewire('/jobs/create', EmployerJobForm::class)->name('jobs.create');
            Route::livewire('/jobs/{hash}/edit', EmployerJobForm::class)->name('jobs.edit');
            Route::livewire('/jobs/{hash}/applicants', EmployerApplicants::class)->name('jobs.applicants');
            Route::livewire('/jobs/{hash}', EmployerApplicants::class)->name('jobs.show');
            Route::livewire('/applications', EmployerApplications::class)->name('applications');
            Route::livewire('/institutes', EmployerInstitutes::class)->name('institutes');
            Route::livewire('/institutes/collaborate', EmployerCollaborateInstitute::class)->name('institutes.collaborate');
            Route::livewire('/institutes/{institution}', EmployerInstituteShow::class)->name('institutes.show');
        });
    });

    Route::middleware(['role:institute'])->prefix('institute')->name('institute.')->group(function () {
        Route::livewire('/', InstituteOverview::class)->name('overview');
        Route::livewire('/approvals/students', InstituteApprovalsStudents::class)->name('approvals.students');
        Route::livewire('/approvals/employers', InstituteApprovalsEmployers::class)->name('approvals.employers');
        Route::livewire('/approvals/internships', InstituteApprovalsInternships::class)->name('approvals.internships');
        Route::livewire('/approvals/reported', InstituteApprovalsReported::class)->name('approvals.reported');
        Route::livewire('/students', InstituteStudents::class)->name('students');
        Route::livewire('/students/create', InstituteAssignStudent::class)->name('students.create');
        Route::livewire('/students/{profile}', InstituteStudentShow::class)->name('students.show');
        Route::permanentRedirect('/approvals/students/{profile}', '/institute/students/{profile}')->name('approvals.students.show');
        Route::livewire('/employers', InstituteEmployers::class)->name('employers');
        Route::livewire('/employers/collaborate', InstituteCollaborateEmployer::class)->name('employers.collaborate');
        Route::livewire('/employers/{employer}', InstituteEmployerShow::class)->name('employers.show');
        Route::livewire('/vacancies', InstituteVacancies::class)->name('vacancies');
        Route::livewire('/vacancies/create', InstituteJobForm::class)->name('vacancies.create');
        Route::livewire('/vacancies/{hash}', InstituteVacancyShow::class)->name('vacancies.show');
        Route::livewire('/vacancies/{hash}/edit', InstituteJobForm::class)->name('vacancies.edit');
        Route::livewire('/applications', InstituteApplications::class)->name('applications');
        Route::livewire('/reports', InstituteReports::class)->name('reports');
        Route::livewire('/academic/setup-guide', InstituteAcademicSetupGuide::class)->name('academic.setup-guide');
        Route::livewire('/academic/calendar', InstituteAcademicCalendar::class)->name('academic.calendar');
        Route::livewire('/academic/courses', InstituteAcademicCourses::class)->name('academic.courses');
        Route::livewire('/academic/class-routine', InstituteAcademicClassRoutine::class)->name('academic.class-routine');
        Route::livewire('/academic/class-routine/{routine}', InstituteAcademicClassRoutineShow::class)->name('academic.class-routine.show');
        Route::livewire('/settings/profile', InstituteSettingsProfile::class)->name('settings.profile');
        Route::livewire('/settings/staff', InstituteSettingsStaff::class)->name('settings.staff');
        Route::livewire('/compliance', InstituteCompliance::class)->name('compliance');

        Route::permanentRedirect('/registry', '/institute/students')->name('registry');
        Route::permanentRedirect('/audit', '/institute/compliance')->name('audit');
        Route::permanentRedirect('/first-semester', '/institute/students')->name('first-semester');
        Route::permanentRedirect('/internships', '/institute/approvals/internships')->name('internships');
        Route::get('/jobs', function () {
            if (request()->query('filter') === 'reported') {
                return redirect()->route('institute.approvals.reported', [], 301);
            }

            return redirect()->route('institute.vacancies', [], 301);
        })->name('jobs');
    });

    Route::middleware(['role:institute|superadmin|employer'])
        ->get('/staff/student-documents/{studentProfile}/{kind}', [DocumentController::class, 'staffDownload'])
        ->name('staff.documents.download');

    Route::middleware(['role:superadmin'])->prefix('admin')->name('admin.')->group(function () {
        Route::livewire('/', AdminOverview::class)->name('overview');
        Route::post('/impersonate/{user}', ImpersonateController::class)->name('impersonate');
        Route::livewire('/institutes', AdminInstitutes::class)->name('institutes');
        Route::livewire('/institutes/create', AdminInstituteCreate::class)->name('institutes.create');
        Route::livewire('/institutes/{institution}', AdminInstituteShow::class)->name('institutes.show');
        Route::livewire('/employers', AdminEmployers::class)->name('employers');
        Route::livewire('/employers/create', AdminEmployerCreate::class)->name('employers.create');
        Route::livewire('/employers/{employer}', AdminEmployerShow::class)->name('employers.show');
        Route::livewire('/students', AdminStudents::class)->name('students');
        Route::livewire('/students/create', AdminStudentCreate::class)->name('students.create');
        Route::livewire('/students/{profile}', AdminStudentShow::class)->name('students.show');
        Route::livewire('/jobs', AdminJobs::class)->name('jobs');
        Route::livewire('/jobs/create', AdminJobCreate::class)->name('jobs.create');
        Route::livewire('/jobs/{hash}', AdminJobShow::class)->name('jobs.show');
        Route::livewire('/settings/email', AdminEmailSettings::class)->name('settings.email');
    });
});

require __DIR__.'/settings.php';
