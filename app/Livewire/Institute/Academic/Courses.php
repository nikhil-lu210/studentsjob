<?php

namespace App\Livewire\Institute\Academic;

use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\AcademicSession;
use App\Models\DegreeType;
use App\Models\Program;
use Livewire\Component;

class Courses extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;

    public string $panel = 'sessions';

    public ?int $selectedDegreeTypeId = null;

    public ?int $selectedProgramId = null;

    public string $degreeName = '';

    public string $programName = '';

    public string $programDepartment = '';

    public int $programTeachingSemesterCount = 3;

    public ?int $editingSessionId = null;

    public string $sessionName = '';

    public string $sessionStartMonth = '10';

    public string $sessionEndMonth = '1';

    public string $sessionBreakStartMonth = '6';

    public string $sessionBreakEndMonth = '9';

    public bool $sessionIsTeaching = true;

    public function showSessions(): void
    {
        $this->panel = 'sessions';
        $this->selectedDegreeTypeId = null;
        $this->selectedProgramId = null;
    }

    public function showPrograms(): void
    {
        $this->panel = 'programs';
        $this->editingSessionId = null;
        $this->resetSessionForm();
    }

    public function selectDegreeType(int $id): void
    {
        $this->panel = 'programs';
        $this->selectedDegreeTypeId = $this->scopedDegreeType($id)->id;
        $this->selectedProgramId = null;
    }

    public function selectProgram(int $id): void
    {
        $program = $this->scopedProgram($id);
        $this->panel = 'programs';
        $this->selectedProgramId = $program->id;
        $this->selectedDegreeTypeId = $program->degree_type_id;
    }

    public function clearFromDegree(): void
    {
        $this->selectedDegreeTypeId = null;
        $this->selectedProgramId = null;
    }

    public function clearFromProgram(): void
    {
        $this->selectedProgramId = null;
    }

    public function saveDegreeType(): void
    {
        $data = $this->validate([
            'degreeName' => ['required', 'string', 'max:100'],
        ]);

        DegreeType::query()->create([
            'institution_id' => $this->institutionId(),
            'name' => $data['degreeName'],
            'sort_order' => DegreeType::query()->where('institution_id', $this->institutionId())->count(),
        ]);

        $this->degreeName = '';
        $this->panel = 'programs';
    }

    public function saveProgram(): void
    {
        $degree = $this->scopedDegreeType((int) $this->selectedDegreeTypeId);

        $data = $this->validate([
            'programName' => ['required', 'string', 'max:255'],
            'programDepartment' => ['nullable', 'string', 'max:255'],
            'programTeachingSemesterCount' => ['required', 'integer', 'min:2', 'max:20'],
            'selectedDegreeTypeId' => ['required', 'integer'],
        ]);

        Program::query()->create([
            'institution_id' => $this->institutionId(),
            'degree_type_id' => $degree->id,
            'name' => $data['programName'],
            'department_label' => $data['programDepartment'] ?: null,
            'teaching_semester_count' => $data['programTeachingSemesterCount'],
            'is_active' => true,
        ]);

        $this->programName = '';
        $this->programDepartment = '';
        $this->programTeachingSemesterCount = 3;
    }

    public function editSession(int $id): void
    {
        $session = $this->scopedSession($id);
        $this->editingSessionId = $session->id;
        $this->sessionName = $session->name;
        $this->sessionStartMonth = (string) $session->start_month;
        $this->sessionEndMonth = (string) $session->end_month;
        $this->sessionBreakStartMonth = $session->break_start_month ? (string) $session->break_start_month : '';
        $this->sessionBreakEndMonth = $session->break_end_month ? (string) $session->break_end_month : '';
        $this->sessionIsTeaching = $session->is_teaching;
        $this->panel = 'sessions';
    }

    public function cancelEditSession(): void
    {
        $this->editingSessionId = null;
        $this->resetSessionForm();
    }

    public function saveSession(): void
    {
        $data = $this->validate([
            'sessionName' => ['required', 'string', 'max:100'],
            'sessionStartMonth' => ['required', 'integer', 'min:1', 'max:12'],
            'sessionEndMonth' => ['required', 'integer', 'min:1', 'max:12'],
            'sessionBreakStartMonth' => ['nullable', 'integer', 'min:1', 'max:12'],
            'sessionBreakEndMonth' => ['nullable', 'integer', 'min:1', 'max:12', 'required_with:sessionBreakStartMonth'],
            'sessionIsTeaching' => ['boolean'],
        ]);

        if (($data['sessionBreakStartMonth'] ?? null) && ! ($data['sessionBreakEndMonth'] ?? null)) {
            $this->addError('sessionBreakEndMonth', __('Choose both break start and end months, or leave both empty.'));

            return;
        }

        $payload = [
            'name' => $data['sessionName'],
            'start_month' => (int) $data['sessionStartMonth'],
            'end_month' => (int) $data['sessionEndMonth'],
            'break_start_month' => $data['sessionBreakStartMonth'] !== null && $data['sessionBreakStartMonth'] !== ''
                ? (int) $data['sessionBreakStartMonth']
                : null,
            'break_end_month' => $data['sessionBreakEndMonth'] !== null && $data['sessionBreakEndMonth'] !== ''
                ? (int) $data['sessionBreakEndMonth']
                : null,
            'is_teaching' => $data['sessionIsTeaching'],
        ];

        if ($this->editingSessionId) {
            $this->scopedSession($this->editingSessionId)->update($payload);
        } else {
            $payload['institution_id'] = $this->institutionId();
            $payload['sort_order'] = AcademicSession::query()
                ->where('institution_id', $this->institutionId())
                ->count();
            AcademicSession::query()->create($payload);
        }

        $this->editingSessionId = null;
        $this->resetSessionForm();
    }

    public function deleteSession(int $id): void
    {
        $this->scopedSession($id)->delete();
        if ($this->editingSessionId === $id) {
            $this->cancelEditSession();
        }
    }

    public function render()
    {
        $institutionId = $this->institutionId();

        $sessions = AcademicSession::query()
            ->where('institution_id', $institutionId)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $degreeTypes = DegreeType::query()
            ->where('institution_id', $institutionId)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $programs = $this->selectedDegreeTypeId
            ? Program::query()
                ->where('institution_id', $institutionId)
                ->where('degree_type_id', $this->selectedDegreeTypeId)
                ->orderBy('name')
                ->get()
            : collect();

        $selectedDegree = $this->selectedDegreeTypeId
            ? $degreeTypes->firstWhere('id', $this->selectedDegreeTypeId)
            : null;
        $selectedProgram = $this->selectedProgramId
            ? $programs->firstWhere('id', $this->selectedProgramId)
            : null;

        $programStep = match (true) {
            $this->selectedProgramId !== null => 3,
            $this->selectedDegreeTypeId !== null => 2,
            default => 1,
        };

        return $this->portalView(
            'livewire.institute.academic.courses',
            'academic-courses',
            'Academic setup',
            'Sessions & Programs',
            [
                'sessions' => $sessions,
                'degreeTypes' => $degreeTypes,
                'programs' => $programs,
                'selectedDegree' => $selectedDegree,
                'selectedProgram' => $selectedProgram,
                'programStep' => $programStep,
                'monthOptions' => AcademicSession::monthSelectOptions(),
            ],
            'Career Office',
        );
    }

    protected function resetSessionForm(): void
    {
        $this->sessionName = '';
        $this->sessionStartMonth = '10';
        $this->sessionEndMonth = '1';
        $this->sessionBreakStartMonth = '6';
        $this->sessionBreakEndMonth = '9';
        $this->sessionIsTeaching = true;
    }

    protected function scopedDegreeType(int $id): DegreeType
    {
        return DegreeType::query()
            ->where('institution_id', $this->institutionId())
            ->whereKey($id)
            ->firstOrFail();
    }

    protected function scopedProgram(int $id): Program
    {
        return Program::query()
            ->where('institution_id', $this->institutionId())
            ->whereKey($id)
            ->firstOrFail();
    }

    protected function scopedSession(int $id): AcademicSession
    {
        return AcademicSession::query()
            ->where('institution_id', $this->institutionId())
            ->whereKey($id)
            ->firstOrFail();
    }
}
