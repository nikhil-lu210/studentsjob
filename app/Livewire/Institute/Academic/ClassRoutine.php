<?php

namespace App\Livewire\Institute\Academic;

use App\Actions\Academic\UploadInstitutionClassRoutine;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\WithSearchableTable;
use App\Models\AcademicSession;
use App\Models\Institution;
use App\Models\InstitutionClassRoutine;
use App\Support\Academic\InstitutionSessionCalendar;
use App\Support\Academic\ResolveCurrentInstitutionSession;
use Carbon\Carbon;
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
    use WithSearchableTable;

    public string $sessionYear = '';

    public string $academicSessionId = '';

    public ?TemporaryUploadedFile $routineFile = null;

    public ?string $uploadMessage = null;

    public bool $uploadSucceeded = false;

    public function mount(ResolveCurrentInstitutionSession $currentSession): void
    {
        $this->sessionYear = (string) now()->year;

        $institution = Institution::query()->find($this->institutionId());
        if (! $institution) {
            return;
        }

        $current = $currentSession->forInstitution($institution);
        if ($current['status'] === 'teaching' && $current['session'] && $current['session_year']) {
            $this->academicSessionId = (string) $current['session']->id;
            $this->sessionYear = (string) $current['session_year'];
        } else {
            $first = AcademicSession::query()
                ->where('institution_id', $institution->id)
                ->where('is_teaching', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->first();
            if ($first) {
                $this->academicSessionId = (string) $first->id;
            }
        }
    }

    public function updatedRoutineFile(): void
    {
        $this->uploadMessage = null;
        $this->uploadSucceeded = false;
        $this->resetErrorBag('routineFile');
    }

    public function clearFile(): void
    {
        $this->routineFile = null;
        $this->resetErrorBag('routineFile');
    }

    public function downloadFormatGuide(): StreamedResponse
    {
        $path = resource_path('academic/class-routine-format.txt');

        return response()->streamDownload(function () use ($path): void {
            echo file_get_contents($path);
        }, 'class-routine-format.txt', [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    public function downloadTemplate(): StreamedResponse
    {
        $path = resource_path('academic/class-routine-template.csv');

        return response()->streamDownload(function () use ($path): void {
            echo file_get_contents($path);
        }, 'class-routine-template.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function downloadDemo(): StreamedResponse
    {
        $path = resource_path('academic/class-routine-demo.v2.csv');
        if (! is_file($path)) {
            $path = resource_path('academic/class-routine-demo.csv');
        }

        return response()->streamDownload(function () use ($path): void {
            echo file_get_contents($path);
        }, 'class-routine-demo.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function uploadRoutine(UploadInstitutionClassRoutine $uploader, InstitutionSessionCalendar $calendar): void
    {
        $this->uploadSucceeded = false;
        $this->uploadMessage = null;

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

        $this->uploadMessage = __('Published :count class slots for :session :year.', [
            'count' => $result['slots'],
            'session' => $session->name,
            'year' => $this->sessionYear,
        ]);
        if ($result['clash_notifications'] > 0) {
            $this->uploadMessage .= ' '.__(':n clash notices sent.', ['n' => $result['clash_notifications']]);
        }
        $this->uploadMessage .= ' '.__('Window: :start – :end.', [
            'start' => Carbon::parse($window['starts_on'])->format('M j, Y'),
            'end' => Carbon::parse($window['ends_on'])->format('M j, Y'),
        ]);

        $this->uploadSucceeded = true;
        $this->routineFile = null;
        $this->resetPage();
    }

    public function deleteRoutine(int $id): void
    {
        InstitutionClassRoutine::query()
            ->where('institution_id', $this->institutionId())
            ->whereKey($id)
            ->firstOrFail()
            ->delete();

        $this->toast(__('Class routine deleted.'));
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
            'label' => $s->name.' · '.$s->rangeLabel(),
        ])->all();

        $existing = null;
        $previewWindow = null;
        $previewLabel = null;
        if ($this->academicSessionId !== '' && $this->sessionYear !== '') {
            $session = $sessions->firstWhere('id', (int) $this->academicSessionId);
            if ($session) {
                $previewWindow = $calendar->windowFor($session, (int) $this->sessionYear);
                $previewLabel = Carbon::parse($previewWindow['starts_on'])->format('M j, Y')
                    .' – '
                    .Carbon::parse($previewWindow['ends_on'])->format('M j, Y');
                $existing = InstitutionClassRoutine::query()
                    ->where('institution_id', $institutionId)
                    ->where('academic_session_id', $session->id)
                    ->where('session_year', (int) $this->sessionYear)
                    ->withCount('slots')
                    ->first();
            }
        }

        $term = trim($this->search);

        $routines = InstitutionClassRoutine::query()
            ->where('institution_id', $institutionId)
            ->with('academicSession')
            ->withCount('slots')
            ->when($term !== '', function ($q) use ($term): void {
                $q->where(function ($inner) use ($term): void {
                    $inner->where('session_year', 'like', '%'.$term.'%')
                        ->orWhere('original_filename', 'like', '%'.$term.'%')
                        ->orWhereHas('academicSession', fn ($s) => $s->where('name', 'like', '%'.$term.'%'));
                });
            })
            ->orderByDesc('session_year')
            ->orderByDesc('uploaded_at')
            ->paginate($this->perPage);

        $step = match (true) {
            $this->uploadSucceeded => 3,
            $this->routineFile !== null => 2,
            default => 1,
        };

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
                'previewLabel' => $previewLabel,
                'existing' => $existing,
                'routines' => $routines,
                'step' => $step,
            ],
            'Career Office',
        );
    }
}
