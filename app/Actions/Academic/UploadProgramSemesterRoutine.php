<?php

namespace App\Actions\Academic;

use App\Enums\ApplicationStatus;
use App\Enums\Role;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\Program;
use App\Models\ProgramRoutineSlot;
use App\Models\ProgramSemesterRoutine;
use App\Models\StudentProfile;
use App\Models\User;
use App\Notifications\Academic\RoutineReuploadClashNotification;
use App\Support\Academic\ResolveStudentSemester;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class UploadProgramSemesterRoutine
{
    public const DAYS = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

    public function __construct(
        protected ResolveStudentSemester $resolver = new ResolveStudentSemester,
    ) {}

    /**
     * @return array{routine: ProgramSemesterRoutine, slots: int, clash_notifications: int}
     */
    public function __invoke(
        Program $program,
        string $windowStartsOn,
        string $windowEndsOn,
        UploadedFile $file,
        User $uploader,
    ): array {
        if ($windowEndsOn < $windowStartsOn) {
            throw ValidationException::withMessages([
                'routineFile' => [__('Invalid teaching window dates.')],
            ]);
        }

        $maxKb = (int) config('academic_routines.upload_max_kilobytes', 1024);
        if ($file->getSize() > $maxKb * 1024) {
            throw ValidationException::withMessages([
                'routineFile' => [__('The routine file is too large. Maximum size is :kb KB.', ['kb' => $maxKb])],
            ]);
        }

        $rows = $this->parseCsv($file);
        $slots = $this->validateRows($rows);

        return DB::transaction(function () use ($program, $windowStartsOn, $windowEndsOn, $file, $uploader, $slots): array {
            $routine = ProgramSemesterRoutine::query()->updateOrCreate(
                [
                    'program_id' => $program->id,
                    'window_starts_on' => $windowStartsOn,
                    'window_ends_on' => $windowEndsOn,
                ],
                [
                    'semester_number' => 0,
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

            $routine = $routine->fresh('slots');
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
            foreach (['day', 'start_time', 'end_time'] as $column) {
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
     * @param  list<array<string, string>>  $rows
     * @return list<array<string, mixed>>
     */
    protected function validateRows(array $rows): array
    {
        $slots = [];

        foreach ($rows as $row) {
            $line = $row['_line'] ?? '?';
            foreach (['day', 'start_time', 'end_time', 'course_code', 'course_title', 'location'] as $field) {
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

            $slots[] = [
                'day' => $normalizedDay,
                'start_time' => $start,
                'end_time' => $end,
                'course_code' => $row['course_code'] !== '' ? $row['course_code'] : null,
                'course_title' => ($row['course_title'] ?? '') !== '' ? $row['course_title'] : null,
                'location' => ($row['location'] ?? '') !== '' ? $row['location'] : null,
            ];
        }

        return $slots;
    }

    protected function assertSafeCell(string $value, string $line, string $field): void
    {
        if ($value === '') {
            return;
        }

        $first = $value[0];
        if (in_array($first, ['=', '+', '-', '@'], true)) {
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

    protected function notifyClashingApplications(ProgramSemesterRoutine $routine): int
    {
        $profiles = StudentProfile::query()
            ->where('program_id', $routine->program_id)
            ->with(['user', 'program'])
            ->get()
            ->filter(function (StudentProfile $profile) use ($routine): bool {
                $resolution = $this->resolver->forProfile($profile, $routine->window_starts_on);

                return $resolution['is_teaching']
                    && ($resolution['window']['starts_on'] ?? null) === $routine->window_starts_on->toDateString()
                    && ($resolution['window']['ends_on'] ?? null) === $routine->window_ends_on->toDateString();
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
            ->with(['jobListing', 'studentProfile.user'])
            ->get();

        $staff = User::query()
            ->where('institution_id', $routine->program->institution_id)
            ->role(Role::Institute->value)
            ->get();

        foreach ($applications as $application) {
            $listing = $application->jobListing;
            if ($listing === null || ! $this->listingClashesWithSlots($listing, $slots)) {
                continue;
            }

            $label = $routine->label();
            $studentUser = $application->studentProfile?->user;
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
     * @param  \Illuminate\Support\Collection<int, ProgramRoutineSlot>|iterable<ProgramRoutineSlot>  $slots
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
