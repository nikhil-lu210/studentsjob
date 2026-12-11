<?php

namespace App\Actions\Academic;

use App\Enums\ApplicationStatus;
use App\Enums\Role;
use App\Models\AcademicSession;
use App\Models\DegreeType;
use App\Models\InstitutionClassRoutine;
use App\Models\InstitutionRoutineSlot;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\Program;
use App\Models\StudentProfile;
use App\Models\User;
use App\Notifications\Academic\RoutineReuploadClashNotification;
use App\Support\Academic\InstitutionSessionCalendar;
use App\Support\Academic\ResolveStudentSemester;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class UploadInstitutionClassRoutine
{
    public const DAYS = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

    public const REQUIRED_COLUMNS = [
        'day',
        'start_time',
        'end_time',
        'degree',
        'program',
        'semester_number',
    ];

    public function __construct(
        protected InstitutionSessionCalendar $calendar = new InstitutionSessionCalendar,
        protected ResolveStudentSemester $resolver = new ResolveStudentSemester,
    ) {}

    /**
     * @return array{routine: InstitutionClassRoutine, slots: int, clash_notifications: int}
     */
    public function __invoke(
        AcademicSession $session,
        int $sessionYear,
        UploadedFile $file,
        User $uploader,
    ): array {
        if (! $session->is_teaching) {
            throw ValidationException::withMessages([
                'routineFile' => [__('Break / non-teaching sessions do not use a class routine upload.')],
            ]);
        }

        $window = $this->calendar->windowFor($session, $sessionYear);

        $maxKb = (int) config('academic_routines.upload_max_kilobytes', 1024);
        if ($file->getSize() > $maxKb * 1024) {
            throw ValidationException::withMessages([
                'routineFile' => [__('The routine file is too large. Maximum size is :kb KB.', ['kb' => $maxKb])],
            ]);
        }

        $rows = $this->parseCsv($file);

        return DB::transaction(function () use ($session, $sessionYear, $window, $file, $uploader, $rows): array {
            $catalog = $this->catalogForInstitution((int) $session->institution_id);
            $slots = $this->validateRows($rows, $catalog, (int) $session->institution_id);

            $routine = InstitutionClassRoutine::query()->updateOrCreate(
                [
                    'institution_id' => $session->institution_id,
                    'academic_session_id' => $session->id,
                    'session_year' => $sessionYear,
                ],
                [
                    'window_starts_on' => $window['starts_on'],
                    'window_ends_on' => $window['ends_on'],
                    'uploaded_by' => $uploader->id,
                    'original_filename' => $file->getClientOriginalName(),
                    'checksum' => hash_file('sha256', $file->getRealPath() ?: $file->getPathname()),
                    'uploaded_at' => now(),
                ],
            );

            $routine->slots()->delete();
            foreach ($slots as $slot) {
                $routine->slots()->create($slot);
            }

            $routine = $routine->fresh(['slots', 'academicSession']);
            $notified = $this->notifyClashingApplications($routine);

            return [
                'routine' => $routine,
                'slots' => count($slots),
                'clash_notifications' => $notified,
            ];
        });
    }

    /**
     * @return list<array<string, string|null>>
     */
    protected function parseCsv(UploadedFile $file): array
    {
        $path = $file->getRealPath() ?: $file->getPathname();
        $handle = fopen($path, 'rb');

        if ($handle === false) {
            throw ValidationException::withMessages([
                'routineFile' => [__('Could not read the uploaded file.')],
            ]);
        }

        try {
            $header = fgetcsv($handle);
            if ($header === false) {
                throw ValidationException::withMessages([
                    'routineFile' => [__('The file needs a header row.')],
                ]);
            }

            $header = array_map(fn ($h) => Str::of((string) $h)->trim()->lower()->toString(), $header);
            foreach (self::REQUIRED_COLUMNS as $column) {
                if (! in_array($column, $header, true)) {
                    throw ValidationException::withMessages([
                        'routineFile' => [__('Missing required column: :column', ['column' => $column])],
                    ]);
                }
            }

            $maxRows = (int) config('academic_routines.upload_max_rows', 500);
            $rows = [];
            $line = 1;

            while (($data = fgetcsv($handle)) !== false) {
                $line++;
                if ($this->rowIsEmpty($data)) {
                    continue;
                }
                if (count($rows) >= $maxRows) {
                    throw ValidationException::withMessages([
                        'routineFile' => [__('Too many rows. Maximum is :max data rows.', ['max' => $maxRows])],
                    ]);
                }

                $assoc = [];
                foreach ($header as $i => $key) {
                    $assoc[$key] = isset($data[$i]) ? trim((string) $data[$i]) : '';
                }
                $assoc['_line'] = (string) $line;
                $rows[] = $assoc;
            }

            return $rows;
        } finally {
            fclose($handle);
        }
    }

    /**
     * @return array{
     *   degrees: Collection<string, DegreeType>,
     *   programs: Collection<string, Program>
     * }
     */
    protected function catalogForInstitution(int $institutionId): array
    {
        $degrees = DegreeType::query()
            ->where('institution_id', $institutionId)
            ->get()
            ->keyBy(fn (DegreeType $degree) => Str::lower(trim($degree->name)));

        $programs = Program::query()
            ->where('institution_id', $institutionId)
            ->with('degreeType')
            ->get()
            ->keyBy(fn (Program $program) => $this->programKey(
                $program->degreeType?->name ?? '',
                $program->name,
            ));

        return [
            'degrees' => $degrees,
            'programs' => $programs,
        ];
    }

    protected function programKey(string $degreeName, string $programName): string
    {
        return Str::lower(trim($degreeName)).'|'.Str::lower(trim($programName));
    }

    /**
     * @param  list<array<string, string>>  $rows
     * @param  array{degrees: Collection<string, DegreeType>, programs: Collection<string, Program>}  $catalog
     * @return list<array<string, mixed>>
     */
    protected function validateRows(array $rows, array &$catalog, int $institutionId): array
    {
        $slots = [];
        $safeFields = [
            'day', 'start_time', 'end_time', 'degree', 'program', 'semester_number',
            'subject_code', 'subject', 'location',
        ];

        foreach ($rows as $row) {
            $line = $row['_line'] ?? '?';
            foreach ($safeFields as $field) {
                if (! array_key_exists($field, $row)) {
                    continue;
                }
                $this->assertSafeCell($row[$field], $line, $field);
            }

            $day = Str::title(Str::lower($row['day']));
            if (strlen($day) > 3) {
                $day = Str::substr($day, 0, 3);
            }
            $dayMap = [
                'Mon' => 'Mon', 'Tue' => 'Tue', 'Wed' => 'Wed', 'Thu' => 'Thu',
                'Fri' => 'Fri', 'Sat' => 'Sat', 'Sun' => 'Sun',
                'Monday' => 'Mon', 'Tuesday' => 'Tue', 'Wednesday' => 'Wed',
                'Thursday' => 'Thu', 'Friday' => 'Fri', 'Saturday' => 'Sat', 'Sunday' => 'Sun',
            ];
            $normalizedDay = $dayMap[$row['day']] ?? $dayMap[$day] ?? null;
            if ($normalizedDay === null || ! in_array($normalizedDay, self::DAYS, true)) {
                throw ValidationException::withMessages([
                    'routineFile' => [__('Row :line: day must be Mon–Sun.', ['line' => $line])],
                ]);
            }

            if (! preg_match('/^\d{1,2}:\d{2}$/', $row['start_time']) || ! preg_match('/^\d{1,2}:\d{2}$/', $row['end_time'])) {
                throw ValidationException::withMessages([
                    'routineFile' => [__('Row :line: use 24-hour times like 10:00.', ['line' => $line])],
                ]);
            }

            $start = $this->normalizeTime($row['start_time']);
            $end = $this->normalizeTime($row['end_time']);

            if ($end <= $start) {
                throw ValidationException::withMessages([
                    'routineFile' => [__('Row :line: end time must be after start time.', ['line' => $line])],
                ]);
            }

            $degreeName = trim((string) ($row['degree'] ?? ''));
            $programName = trim((string) ($row['program'] ?? ''));
            if ($degreeName === '' || $programName === '') {
                throw ValidationException::withMessages([
                    'routineFile' => [__('Row :line: degree and program are required.', ['line' => $line])],
                ]);
            }

            $semesterRaw = trim((string) ($row['semester_number'] ?? ''));
            if ($semesterRaw === '' || ! ctype_digit($semesterRaw)) {
                throw ValidationException::withMessages([
                    'routineFile' => [__('Row :line: semester_number must be a positive whole number (1, 2, 3…).', [
                        'line' => $line,
                    ])],
                ]);
            }
            $semesterNumber = (int) $semesterRaw;
            if ($semesterNumber < 1) {
                throw ValidationException::withMessages([
                    'routineFile' => [__('Row :line: semester_number must be at least 1.', ['line' => $line])],
                ]);
            }

            [$degree, $program] = $this->resolveOrCreateDegreeAndProgram(
                $catalog,
                $institutionId,
                $degreeName,
                $programName,
                $semesterNumber,
            );

            $slots[] = [
                'degree_type_id' => $degree->id,
                'program_id' => $program->id,
                'semester_number' => $semesterNumber,
                'day' => $normalizedDay,
                'start_time' => $start,
                'end_time' => $end,
                'subject_code' => ($row['subject_code'] ?? '') !== '' ? $row['subject_code'] : null,
                'subject' => ($row['subject'] ?? '') !== '' ? $row['subject'] : null,
                'location' => ($row['location'] ?? '') !== '' ? $row['location'] : null,
            ];
        }

        return $slots;
    }

    /**
     * @param  array{degrees: Collection<string, DegreeType>, programs: Collection<string, Program>}  $catalog
     * @return array{0: DegreeType, 1: Program}
     */
    protected function resolveOrCreateDegreeAndProgram(
        array &$catalog,
        int $institutionId,
        string $degreeName,
        string $programName,
        int $semesterNumber,
    ): array {
        $degreeKey = Str::lower($degreeName);
        $degree = $catalog['degrees']->get($degreeKey);

        if ($degree === null) {
            $maxSort = (int) DegreeType::query()
                ->where('institution_id', $institutionId)
                ->max('sort_order');

            $degree = DegreeType::query()->create([
                'institution_id' => $institutionId,
                'name' => $degreeName,
                'sort_order' => $maxSort + 1,
            ]);
            $catalog['degrees']->put($degreeKey, $degree);
        }

        $programKey = $this->programKey($degreeName, $programName);
        $program = $catalog['programs']->get($programKey);

        if ($program === null) {
            $program = $catalog['programs']->first(
                fn (Program $candidate) => Str::lower(trim($candidate->name)) === Str::lower($programName)
                    && (int) $candidate->degree_type_id === (int) $degree->id
            );
        }

        // Minimum length so this semester is still teaching (last semester = no classes).
        $requiredLength = max($semesterNumber + 1, 2);

        if ($program === null) {
            $program = Program::query()->create([
                'institution_id' => $institutionId,
                'degree_type_id' => $degree->id,
                'name' => $programName,
                'teaching_semester_count' => $requiredLength,
                'is_active' => true,
            ]);
            $program->setRelation('degreeType', $degree);
            $catalog['programs']->put($this->programKey($degree->name, $program->name), $program);
        } else {
            $updates = [];
            if (! $program->is_active) {
                $updates['is_active'] = true;
            }
            if ((int) $program->teaching_semester_count < $requiredLength) {
                $updates['teaching_semester_count'] = $requiredLength;
            }
            if ($updates !== []) {
                $program->forceFill($updates)->save();
            }
            $catalog['programs']->put($this->programKey($degree->name, $program->name), $program);
        }

        return [$degree, $program];
    }

    protected function assertSafeCell(string $value, string $line, string $field): void
    {
        if ($value === '') {
            return;
        }

        if (in_array($value[0], ['=', '+', '-', '@'], true)) {
            throw ValidationException::withMessages([
                'routineFile' => [__('Row :line: :field looks like a spreadsheet formula and is not allowed.', [
                    'line' => $line,
                    'field' => $field,
                ])],
            ]);
        }
    }

    protected function normalizeTime(string $time): string
    {
        [$h, $m] = array_map('intval', explode(':', $time));

        return sprintf('%02d:%02d:00', $h, $m);
    }

    /**
     * @param  array<int, mixed>  $data
     */
    protected function rowIsEmpty(array $data): bool
    {
        foreach ($data as $cell) {
            if (trim((string) $cell) !== '') {
                return false;
            }
        }

        return true;
    }

    protected function notifyClashingApplications(InstitutionClassRoutine $routine): int
    {
        $profiles = StudentProfile::query()
            ->where('institution_id', $routine->institution_id)
            ->with(['user', 'program', 'academicSession', 'institution'])
            ->get()
            ->filter(function (StudentProfile $profile) use ($routine): bool {
                $resolution = $this->resolver->forProfile($profile, $routine->window_starts_on);

                return $resolution['is_teaching']
                    && (int) ($resolution['academic_session_id'] ?? 0) === (int) $routine->academic_session_id
                    && (int) ($resolution['session_year'] ?? 0) === (int) $routine->session_year;
            });

        if ($profiles->isEmpty()) {
            return 0;
        }

        $slots = $routine->slots;
        $count = 0;

        $applications = JobApplication::query()
            ->whereIn('student_profile_id', $profiles->pluck('id'))
            ->whereIn('status', [
                ApplicationStatus::Submitted->value,
                ApplicationStatus::Viewed->value,
                ApplicationStatus::Shortlisted->value,
                ApplicationStatus::Offered->value,
                ApplicationStatus::Accepted->value,
            ])
            ->with(['jobListing', 'studentProfile.user', 'studentProfile.program', 'studentProfile.academicSession', 'studentProfile.institution'])
            ->get();

        $staff = User::query()
            ->where('institution_id', $routine->institution_id)
            ->role(Role::Institute->value)
            ->get();

        foreach ($applications as $application) {
            $listing = $application->jobListing;
            $profile = $application->studentProfile;
            if ($listing === null || $profile === null) {
                continue;
            }

            $resolution = $this->resolver->forProfile($profile, $routine->window_starts_on);
            $semesterNumber = $resolution['semester_number'] ?? null;
            if ($semesterNumber === null || $profile->program_id === null) {
                continue;
            }

            $studentSlots = $slots->filter(
                fn (InstitutionRoutineSlot $slot) => (int) $slot->program_id === (int) $profile->program_id
                    && (int) $slot->semester_number === (int) $semesterNumber
            );

            if ($studentSlots->isEmpty() || ! $this->listingClashesWithSlots($listing, $studentSlots)) {
                continue;
            }

            $label = $routine->label();
            $studentUser = $profile->user;
            if ($studentUser) {
                $studentUser->notify(new RoutineReuploadClashNotification($application, $label));
            }
            if ($staff->isNotEmpty()) {
                Notification::send($staff, new RoutineReuploadClashNotification($application, $label));
            }
            $count++;
        }

        return $count;
    }

    /**
     * @param  \Illuminate\Support\Collection<int, InstitutionRoutineSlot>|iterable<InstitutionRoutineSlot>  $slots
     */
    protected function listingClashesWithSlots(JobListing $listing, iterable $slots): bool
    {
        $days = $listing->work_days ?? [];
        $start = $listing->work_starts_at;
        $end = $listing->work_ends_at;

        if ($days === [] || $start === null || $end === null) {
            return false;
        }

        $jobStart = substr((string) $start, 0, 5);
        $jobEnd = substr((string) $end, 0, 5);

        foreach ($slots as $slot) {
            foreach ($days as $day) {
                $normalized = Str::title(Str::substr(Str::lower((string) $day), 0, 3));
                if ($normalized !== $slot->day) {
                    continue;
                }
                $slotStart = substr((string) $slot->start_time, 0, 5);
                $slotEnd = substr((string) $slot->end_time, 0, 5);
                if ($jobStart < $slotEnd && $jobEnd > $slotStart) {
                    return true;
                }
            }
        }

        return false;
    }
}
