<?php

namespace App\Livewire\Institute;

use App\Enums\ApplicationStatus;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\JobApplication;
use App\Models\StudentProfile;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

class Reports extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;

    /**
     * @return list<string>
     */
    public static function studentExportHeaders(): array
    {
        return ['student_name', 'email', 'student_id', 'documents_status', 'student_status'];
    }

    public function exportStudents(): StreamedResponse
    {
        $institutionId = $this->institutionId();
        $actor = Auth::user();

        activity()
            ->causedBy($actor)
            ->withProperties(['export_type' => 'students', 'institution_id' => $institutionId])
            ->log('institute.export.students');

        $profiles = StudentProfile::query()
            ->with('user')
            ->where(function ($query) use ($institutionId): void {
                $query->where('institution_id', $institutionId)
                    ->orWhereHas('user', fn ($user) => $user->where('institution_id', $institutionId));
            })
            ->orderBy('id')
            ->get();

        return response()->streamDownload(function () use ($profiles): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, self::studentExportHeaders());

            foreach ($profiles as $profile) {
                fputcsv($out, [
                    $profile->user?->name,
                    $profile->user?->email,
                    $profile->student_id,
                    $profile->documents_status?->value,
                    $profile->student_status?->value,
                ]);
            }

            fclose($out);
        }, 'institute-students.csv', ['Content-Type' => 'text/csv']);
    }

    public function exportApplications(): StreamedResponse
    {
        $institutionId = $this->institutionId();
        $actor = Auth::user();

        activity()
            ->causedBy($actor)
            ->withProperties(['export_type' => 'applications', 'institution_id' => $institutionId])
            ->log('institute.export.applications');

        $applications = $this->institutionApplicationsQuery($institutionId)->get();

        return response()->streamDownload(function () use ($applications): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['student_name', 'email', 'job_title', 'company', 'application_status', 'applied_at']);

            foreach ($applications as $application) {
                fputcsv($out, [
                    $application->studentProfile?->user?->name,
                    $application->studentProfile?->user?->email,
                    $application->jobListing?->title,
                    $application->jobListing?->company_name,
                    $application->status->value,
                    optional($application->created_at)->toDateTimeString(),
                ]);
            }

            fclose($out);
        }, 'institute-applications.csv', ['Content-Type' => 'text/csv']);
    }

    public function exportPlacements(): StreamedResponse
    {
        $institutionId = $this->institutionId();
        $actor = Auth::user();

        activity()
            ->causedBy($actor)
            ->withProperties(['export_type' => 'placements', 'institution_id' => $institutionId])
            ->log('institute.export.placements');

        $applications = $this->institutionApplicationsQuery($institutionId)
            ->where('status', ApplicationStatus::Accepted)
            ->where('internship_awaiting_confirmation', false)
            ->get();

        return response()->streamDownload(function () use ($applications): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['student_name', 'email', 'job_title', 'company', 'hours_per_week', 'starts_on', 'accepted_at']);

            foreach ($applications as $application) {
                fputcsv($out, [
                    $application->studentProfile?->user?->name,
                    $application->studentProfile?->user?->email,
                    $application->jobListing?->title,
                    $application->jobListing?->company_name,
                    $application->offered_hours_per_week,
                    optional($application->offer_starts_on)->toDateString(),
                    optional($application->decided_at)->toDateTimeString(),
                ]);
            }

            fclose($out);
        }, 'institute-placements.csv', ['Content-Type' => 'text/csv']);
    }

    protected function institutionApplicationsQuery(int $institutionId)
    {
        return JobApplication::query()
            ->with(['studentProfile.user', 'jobListing'])
            ->whereHas('studentProfile', function ($profile) use ($institutionId): void {
                $profile->where('institution_id', $institutionId)
                    ->orWhereHas('user', fn ($user) => $user->where('institution_id', $institutionId));
            })
            ->orderBy('id');
    }

    public function render()
    {
        return $this->portalView(
            'livewire.institute.reports',
            'reports',
            'Reports',
            'Export',
            [],
            'Career Office',
        );
    }
}