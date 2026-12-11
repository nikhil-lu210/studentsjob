<?php

namespace App\Livewire\Institute\Academic;

use App\Actions\Academic\UploadInstitutionClassRoutine;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\AcademicSession;
use App\Models\InstitutionClassRoutine;
use App\Support\Academic\InstitutionSessionCalendar;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ClassRoutine extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;
    use WithFileUploads;

    public string $sessionYear = '';

    public string $academicSessionId = '';

    public ?TemporaryUploadedFile $routineFile = null;

    public ?string $uploadMessage = null;

    public function mount(): void
    {
        $this->sessionYear = (string) now()->year;
    }

    public function downloadTemplate(): StreamedResponse
    {
        $headers = ['day', 'start_time', 'end_time', 'course_code', 'course_title', 'location'];

        return response()->streamDownload(function () use ($headers): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);
            fputcsv($out, ['Mon', '10:00', '12:00', 'ISDI501', 'Research Methods', 'Room B12']);
            fclose($out);
        }, 'class-routine-template.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function uploadRoutine(UploadInstitutionClassRoutine $uploader, InstitutionSessionCalendar $calendar): void
    {
        $this->validate([
            'sessionYear' => ['required', 'integer', 'min:2000', 'max:2100'],
            'academicSessionId' => [
                'required',
                'integer',
                'exists:academic_sessions,id',
            ],
            'routineFile' => ['required', 'file', 'mimes:csv,txt', 'max:'.(int) config('academic_routines.upload_max_kilobytes', 1024)],
        ]);

        $session = AcademicSession::query()
            ->where('institution_id', $this->institutionId())
            ->whereKey((int) $this->academicSessionId)
            ->firstOrFail();

        try {
            $result = $uploader($session, (int) $this->sessionYear, $this->routineFile, Auth::user());
        } catch (ValidationException $exception) {
            throw $exception;
        }

        $window = $calendar->windowFor($session, (int) $this->sessionYear);

        $this->uploadMessage = __('Published :count class slots for :session :year (:start – :end). Clash notices: :notices.', [
            'count' => $result['slots'],
            'session' => $session->name,
            'year' => $this->sessionYear,
            'start' => $window['starts_on'],
            'end' => $window['ends_on'],
            'notices' => $result['clash_notifications'],
        ]);
        $this->routineFile = null;
    }

    public function render(InstitutionSessionCalendar $calendar)
    {
        $institutionId = $this->institutionId();

        $sessions = AcademicSession::query()
            ->where('institution_id', $institutionId)
            ->where('is_teaching', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $yearOptions = [];
        foreach (range((int) now()->year + 1, (int) now()->year - 3) as $year) {
            $yearOptions[] = ['value' => (string) $year, 'label' => (string) $year];
        }

        $sessionOptions = $sessions->map(fn (AcademicSession $s) => [
            'value' => (string) $s->id,
            'label' => $s->name.' ('.$s->rangeLabel().')',
        ])->all();

        $existing = null;
        $previewWindow = null;
        if ($this->academicSessionId !== '' && $this->sessionYear !== '') {
            $session = $sessions->firstWhere('id', (int) $this->academicSessionId);
            if ($session) {
                $previewWindow = $calendar->windowFor($session, (int) $this->sessionYear);
                $existing = InstitutionClassRoutine::query()
                    ->where('institution_id', $institutionId)
                    ->where('academic_session_id', $session->id)
                    ->where('session_year', (int) $this->sessionYear)
                    ->with('slots')
                    ->first();
            }
        }

        $recent = InstitutionClassRoutine::query()
            ->where('institution_id', $institutionId)
            ->with('academicSession')
            ->withCount('slots')
            ->orderByDesc('session_year')
            ->orderByDesc('uploaded_at')
            ->limit(12)
            ->get();

        return $this->portalView(
            'livewire.institute.academic.class-routine',
            'academic-class-routine',
            'Academic setup',
            'Class Routine',
            [
                'yearOptions' => $yearOptions,
                'sessionOptions' => $sessionOptions,
                'sessions' => $sessions,
                'previewWindow' => $previewWindow,
                'existing' => $existing,
                'recent' => $recent,
            ],
            'Career Office',
        );
    }
}
