<?php

namespace App\Support\Navigation;

use App\Enums\DocumentsStatus;
use App\Enums\Role;
use App\Models\User;
use App\Support\Institute\InstituteActionCounts;

class PortalNav
{
    /**
     * @return array{portalLabel: string, breadcrumbPrefix: string, contextTitle: string, contextMeta: string, contextVariant: string, pill: string, items: list<array<string, mixed>>}
     */
    public static function for(User $user): array
    {
        return match (true) {
            $user->hasRole(Role::Superadmin->value) => self::superadmin(),
            $user->hasRole(Role::Institute->value) => self::institute($user),
            $user->hasRole(Role::Employer->value) => self::employer($user),
            $user->hasRole([Role::Student->value, Role::Alumni->value]) => self::student($user),
            default => self::student($user),
        };
    }

    /**
     * @return array{portalLabel: string, breadcrumbPrefix: string, contextTitle: string, contextMeta: string, contextVariant: string, pill: string, items: list<array<string, mixed>>}
     */
    public static function student(User $user): array
    {
        $user->loadMissing(['studentProfile.institution', 'studentProfile.program', 'institution']);
        $profile = $user->studentProfile;
        $institutionName = $profile?->institution?->name ?? $user->institution?->name ?? __('Student');
        $meta = collect([
            $profile?->student_id ? __('ID: :id', ['id' => $profile->student_id]) : null,
            $profile?->program?->name,
        ])->filter()->implode(' · ');

        $pill = match ($profile?->documents_status) {
            DocumentsStatus::Approved => __('Documents approved'),
            DocumentsStatus::Pending => __('Documents in review'),
            DocumentsStatus::Rejected => __('Documents rejected'),
            default => __('Student'),
        };

        return [
            'portalLabel' => 'Student Portal',
            'breadcrumbPrefix' => 'PORTAL',
            'contextTitle' => $institutionName,
            'contextMeta' => $meta !== '' ? $meta : __('Complete your profile'),
            'contextVariant' => 'default',
            'pill' => $pill,
            'items' => [
                ['key' => 'overview', 'label' => 'Dashboard', 'route' => 'student.overview'],
                ['key' => 'student-profile', 'label' => 'My profile', 'route' => 'settings.student-profile'],
                [
                    'key' => 'jobs',
                    'label' => 'Verified Jobs',
                    'route' => 'student.jobs',
                    'children' => [
                        ['key' => 'jobs', 'label' => 'All Verified Roles', 'route' => 'student.jobs'],
                        ['key' => 'jobs-full', 'label' => 'Full-Time', 'route' => 'student.jobs', 'query' => ['filter' => 'full-time']],
                        ['key' => 'jobs-part', 'label' => 'Part-Time (≤20h Safe)', 'route' => 'student.jobs', 'query' => ['filter' => 'part-time']],
                        ['key' => 'jobs-visa', 'label' => 'Visa Sponsorship', 'route' => 'student.jobs', 'query' => ['filter' => 'visa']],
                        ['key' => 'jobs-saved', 'label' => 'Saved Opportunities', 'route' => 'student.jobs', 'query' => ['filter' => 'saved'], 'badge' => '02'],
                    ],
                ],
                [
                    'key' => 'applications',
                    'label' => 'Applications',
                    'route' => 'student.applications',
                    'children' => [
                        ['key' => 'applications', 'label' => 'My applications', 'route' => 'student.applications'],
                        ['key' => 'offers', 'label' => 'Open offers', 'route' => 'student.offers'],
                    ],
                ],
                [
                    'key' => 'credentials',
                    'label' => 'Legal & CV Passport',
                    'route' => 'student.credentials',
                    'children' => [
                        ['key' => 'credentials', 'label' => 'Work-Right Certificate', 'route' => 'student.credentials'],
                        ['key' => 'credentials-cv', 'label' => 'Verified CV & Docs', 'route' => 'student.credentials', 'query' => ['section' => 'cv']],
                        ['key' => 'credentials-hours', 'label' => 'Term-Time Hour Cap', 'route' => 'student.credentials', 'query' => ['section' => 'hours']],
                    ],
                ],
                ['key' => 'recommendations', 'label' => 'Recommendations', 'route' => 'student.recommendations'],
                ['key' => 'schedule', 'label' => 'Class timetable', 'route' => 'student.schedule'],
                ['key' => 'availability', 'label' => 'Work availability', 'route' => 'student.availability'],
                ['key' => 'office', 'label' => 'Career Office', 'route' => 'student.office'],
            ],
        ];
    }

    /**
     * @return array{portalLabel: string, breadcrumbPrefix: string, contextTitle: string, contextMeta: string, contextVariant: string, pill: string, items: list<array<string, mixed>>}
     */
    public static function employer(?User $user = null): array
    {
        $employer = $user?->employer;
        $status = $employer?->approval_status?->label();

        return [
            'portalLabel' => 'Employer Portal',
            'breadcrumbPrefix' => 'EMPLOYER',
            'contextTitle' => $employer?->company_name ?? __('Your company'),
            'contextMeta' => $employer?->registration_id
                ? __('Registration :id', ['id' => $employer->registration_id])
                : __('Company profile missing'),
            'contextVariant' => 'employer',
            'pill' => $status ?? __('Employer'),
            'items' => [
                ['key' => 'overview', 'label' => 'Dashboard', 'route' => 'employer.overview'],
                [
                    'key' => 'candidates',
                    'label' => 'Verified CVs',
                    'route' => 'employer.candidates',
                    'children' => [
                        ['key' => 'candidates', 'label' => 'All Eligible CVs', 'route' => 'employer.candidates'],
                        ['key' => 'candidates-new', 'label' => 'New Submissions', 'route' => 'employer.candidates', 'query' => ['filter' => 'new']],
                        ['key' => 'candidates-shortlist', 'label' => 'Shortlisted', 'route' => 'employer.candidates', 'query' => ['filter' => 'shortlisted']],
                        ['key' => 'candidates-interview', 'label' => 'Interview Stage', 'route' => 'employer.candidates', 'query' => ['filter' => 'interview']],
                    ],
                ],
                [
                    'key' => 'jobs',
                    'label' => 'Vacancies',
                    'route' => 'employer.jobs',
                    'children' => [
                        ['key' => 'jobs', 'label' => 'All Openings', 'route' => 'employer.jobs'],
                        ['key' => 'jobs-create', 'label' => 'New Job', 'route' => 'employer.jobs.create'],
                    ],
                ],
                [
                    'key' => 'applications',
                    'label' => 'Applications',
                    'route' => 'employer.applications',
                    'children' => [
                        ['key' => 'applications', 'label' => 'All Applications', 'route' => 'employer.applications'],
                        ['key' => 'applications-pending', 'label' => 'Pending', 'route' => 'employer.applications', 'query' => ['filter' => 'pending']],
                        ['key' => 'applications-offers', 'label' => 'Offers', 'route' => 'employer.applications', 'query' => ['filter' => 'offered']],
                        ['key' => 'applications-placements', 'label' => 'Placements', 'route' => 'employer.applications', 'query' => ['filter' => 'accepted']],
                    ],
                ],
                [
                    'key' => 'institutes',
                    'label' => 'Institutes',
                    'route' => 'employer.institutes',
                    'children' => [
                        ['key' => 'institutes', 'label' => 'All Institutes', 'route' => 'employer.institutes'],
                        ['key' => 'institutes-collaborate', 'label' => 'Collaborate New', 'route' => 'employer.institutes.collaborate'],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array{portalLabel: string, breadcrumbPrefix: string, contextTitle: string, contextMeta: string, contextVariant: string, pill: string, items: list<array<string, mixed>>}
     */
    public static function institute(?User $user = null): array
    {
        $institution = $user?->institution;
        $counts = InstituteActionCounts::for($user?->institution_id);

        $badge = static fn (int $count): ?string => $count > 0 ? (string) $count : null;

        return [
            'portalLabel' => 'Career Office',
            'breadcrumbPrefix' => 'CAREER OFFICE',
            'contextTitle' => $institution?->name ?? __('Your institution'),
            'contextMeta' => $institution ? __('Career Services') : __('Link your account to an institution'),
            'contextVariant' => 'default',
            'pill' => 'Governance',
            'items' => [
                ['key' => 'overview', 'label' => 'Dashboard', 'route' => 'institute.overview'],
                [
                    'key' => 'students',
                    'label' => 'Students',
                    'route' => 'institute.students',
                    'badge' => $badge($counts['students']),
                    'children' => [
                        ['key' => 'students', 'label' => 'All Students', 'route' => 'institute.students'],
                        ['key' => 'approvals-students', 'label' => 'Approval Request', 'route' => 'institute.approvals.students', 'badge' => $badge($counts['students'])],
                        ['key' => 'students-assign', 'label' => 'Assign New', 'route' => 'institute.students.create'],
                    ],
                ],
                [
                    'key' => 'employers',
                    'label' => 'Employers',
                    'route' => 'institute.employers',
                    'badge' => $badge($counts['employers']),
                    'children' => [
                        ['key' => 'employers', 'label' => 'All partners', 'route' => 'institute.employers'],
                        ['key' => 'approvals-employers', 'label' => 'Requests', 'route' => 'institute.approvals.employers', 'badge' => $badge($counts['employers'])],
                        ['key' => 'employers-collaborate', 'label' => 'Collaborate New', 'route' => 'institute.employers.collaborate'],
                    ],
                ],
                [
                    'key' => 'vacancies',
                    'label' => 'Vacancies',
                    'route' => 'institute.vacancies',
                    'badge' => $badge($counts['reported']),
                    'children' => [
                        ['key' => 'vacancies', 'label' => 'All Openings', 'route' => 'institute.vacancies'],
                        ['key' => 'vacancies-create', 'label' => 'New Job', 'route' => 'institute.vacancies.create'],
                        ['key' => 'approvals-reported', 'label' => 'Reported', 'route' => 'institute.approvals.reported', 'badge' => $badge($counts['reported'])],
                    ],
                ],
                [
                    'key' => 'applications',
                    'label' => 'Applications',
                    'route' => 'institute.applications',
                    'badge' => $badge($counts['applications'] + $counts['internships']),
                    'children' => [
                        ['key' => 'applications', 'label' => 'All Applications', 'route' => 'institute.applications'],
                        ['key' => 'applications-pending', 'label' => 'Pending', 'route' => 'institute.applications', 'query' => ['filter' => 'pending'], 'badge' => $badge($counts['applications'])],
                        ['key' => 'applications-offers', 'label' => 'Offers', 'route' => 'institute.applications', 'query' => ['filter' => 'offered']],
                        ['key' => 'applications-placements', 'label' => 'Placements', 'route' => 'institute.applications', 'query' => ['filter' => 'accepted']],
                        ['key' => 'approvals-internships', 'label' => 'Internship confirmations', 'route' => 'institute.approvals.internships', 'badge' => $badge($counts['internships'])],
                    ],
                ],
                ['key' => 'reports', 'label' => 'Reports & export', 'route' => 'institute.reports'],
                [
                    'key' => 'academic',
                    'label' => 'Academic setup',
                    'route' => 'institute.academic.setup-guide',
                    'children' => [
                        ['key' => 'academic-setup-guide', 'label' => 'Setup guide', 'route' => 'institute.academic.setup-guide'],
                        ['key' => 'academic-calendar', 'label' => 'Academic calendar', 'route' => 'institute.academic.calendar'],
                        ['key' => 'academic-courses', 'label' => 'Sessions & Programs', 'route' => 'institute.academic.courses'],
                        ['key' => 'academic-class-routine', 'label' => 'Class Routine', 'route' => 'institute.academic.class-routine'],
                    ],
                ],
                [
                    'key' => 'settings',
                    'label' => 'Settings',
                    'route' => 'institute.settings.profile',
                    'children' => [
                        ['key' => 'settings-profile', 'label' => 'Institution profile', 'route' => 'institute.settings.profile'],
                        ['key' => 'settings-staff', 'label' => 'Staff users', 'route' => 'institute.settings.staff'],
                        ['key' => 'account-settings', 'label' => 'Account settings', 'route' => 'profile.edit'],
                    ],
                ],
                ['key' => 'compliance', 'label' => 'Compliance rules', 'route' => 'institute.compliance'],
            ],
        ];
    }

    /**
     * @return array{portalLabel: string, breadcrumbPrefix: string, contextTitle: string, contextMeta: string, contextVariant: string, pill: string, items: list<array<string, mixed>>}
     */
    public static function superadmin(): array
    {
        return [
            'portalLabel' => 'Super Admin',
            'breadcrumbPrefix' => 'ADMIN',
            'contextTitle' => 'StudentsJob',
            'contextMeta' => 'Platform administration',
            'contextVariant' => 'root',
            'pill' => 'Super Admin',
            'items' => [
                ['key' => 'overview', 'label' => 'Dashboard', 'route' => 'admin.overview'],
                [
                    'key' => 'institutes',
                    'label' => 'Institutes',
                    'route' => 'admin.institutes',
                    'children' => [
                        ['key' => 'institutes', 'label' => 'All Institutes', 'route' => 'admin.institutes'],
                        ['key' => 'institutes-active', 'label' => 'Active', 'route' => 'admin.institutes', 'query' => ['filter' => 'active']],
                        ['key' => 'institutes-inactive', 'label' => 'Inactive', 'route' => 'admin.institutes', 'query' => ['filter' => 'inactive']],
                        ['key' => 'institutes-create', 'label' => 'Create Institute', 'route' => 'admin.institutes.create'],
                    ],
                ],
                [
                    'key' => 'employers',
                    'label' => 'Employers',
                    'route' => 'admin.employers',
                    'children' => [
                        ['key' => 'employers', 'label' => 'All Employers', 'route' => 'admin.employers', 'query' => ['filter' => 'all']],
                        ['key' => 'employers-pending', 'label' => 'Pending', 'route' => 'admin.employers', 'query' => ['filter' => 'pending']],
                        ['key' => 'employers-approved', 'label' => 'Approved', 'route' => 'admin.employers', 'query' => ['filter' => 'approved']],
                        ['key' => 'employers-suspended', 'label' => 'Suspended', 'route' => 'admin.employers', 'query' => ['filter' => 'suspended']],
                        ['key' => 'employers-create', 'label' => 'Create Employer', 'route' => 'admin.employers.create'],
                    ],
                ],
                [
                    'key' => 'students',
                    'label' => 'Students',
                    'route' => 'admin.students',
                    'children' => [
                        ['key' => 'students', 'label' => 'All Students', 'route' => 'admin.students'],
                        ['key' => 'students-pending', 'label' => 'Pending documents', 'route' => 'admin.students', 'query' => ['filter' => 'pending']],
                        ['key' => 'students-alumni', 'label' => 'Alumni', 'route' => 'admin.students', 'query' => ['filter' => 'alumni']],
                        ['key' => 'students-create', 'label' => 'Create Student', 'route' => 'admin.students.create'],
                    ],
                ],
                [
                    'key' => 'jobs',
                    'label' => 'Vacancies',
                    'route' => 'admin.jobs',
                    'children' => [
                        ['key' => 'jobs', 'label' => 'All Vacancies', 'route' => 'admin.jobs', 'query' => ['filter' => 'all']],
                        ['key' => 'jobs-published', 'label' => 'Active', 'route' => 'admin.jobs', 'query' => ['filter' => 'published']],
                        ['key' => 'jobs-paused', 'label' => 'Paused', 'route' => 'admin.jobs', 'query' => ['filter' => 'paused']],
                        ['key' => 'jobs-closed', 'label' => 'Closed', 'route' => 'admin.jobs', 'query' => ['filter' => 'closed']],
                        ['key' => 'jobs-draft', 'label' => 'Draft', 'route' => 'admin.jobs', 'query' => ['filter' => 'draft']],
                        ['key' => 'jobs-reported', 'label' => 'Reported', 'route' => 'admin.jobs', 'query' => ['filter' => 'reported']],
                        ['key' => 'jobs-create', 'label' => 'Create Vacancy', 'route' => 'admin.jobs.create'],
                    ],
                ],
                [
                    'key' => 'settings',
                    'label' => 'Settings',
                    'route' => 'admin.settings.email',
                    'children' => [
                        ['key' => 'settings-email', 'label' => 'Email', 'route' => 'admin.settings.email'],
                    ],
                ],
            ],
        ];
    }
}
