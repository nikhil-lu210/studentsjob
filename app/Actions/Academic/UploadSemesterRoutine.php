<?php

namespace App\Actions\Academic;

use App\Enums\ApplicationStatus;
use App\Enums\IntakeSemesterKind;
use App\Enums\Role;
use App\Models\IntakeSemester;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\RoutineSlot;
use App\Models\ScheduleException;
use App\Models\SemesterRoutine;
use App\Models\StudentProfile;
use App\Models\User;
use App\Notifications\Academic\RoutineReuploadClashNotification;
use App\Notifications\Academic\ScheduleExceptionNeedsReviewNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class UploadSemesterRoutine
{
    public const DAYS = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

    /**
     * @return array{routine: SemesterRoutine, slots: int, exceptions_flagged: int, clash_notifications: int}
     */
    public function __invoke(IntakeSemester $semester, UploadedFile $file, User $uploader): array
    {
        if ($semester->kind === IntakeSemesterKind::Break) {
            throw ValidationException::withMessages([
                'routineFile' => [__('Break semesters do not use a class routine upload.')],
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

        return DB::transaction(function () use ($semester, $file, $uploader, $slots): array {
            $routine = SemesterRoutine::query()->updateOrCreate(
                ['intake_semester_id' => $semester->id],
                [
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

            $flagged = $this->flagMismatchedExceptions($semester, $routine);
            $notified = $this->notifyClashingApplications($semester, $routine);

            return [
                'routine' => $routine->fresh('slots'),
                'slots' => count($slots),
                'exceptions_flagged' => $flagged,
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
            $required = ['day', 'start_time', 'end_time'];
            foreach ($required as $column) {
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

    protected function flagMismatchedExceptions(IntakeSemester $semester, SemesterRoutine $routine): int
    {
        $slots = $routine->slots()->get();
        $approved = ScheduleException::query()
            ->where('intake_semester_id', $semester->id)
            ->where('status', ScheduleException::STATUS_APPROVED)
            ->where('needs_review', false)
            ->get();

        $flagged = 0;

        foreach ($approved as $exception) {
            if ($exception->action === 'remove') {
                $stillPresent = $slots->contains(function (RoutineSlot $slot) use ($exception): bool {
                    return $slot->day === $exception->day
                        && substr((string) $slot->start_time, 0, 5) === substr((string) $exception->start_time, 0, 5)
                        && substr((string) $slot->end_time, 0, 5) === substr((string) $exception->end_time, 0, 5);
                });

                if (! $stillPresent) {
                    $exception->forceFill(['needs_review' => true])->save();
                    $flagged++;
                    $this->notifyExceptionReview($exception);
                }

                continue;
            }

            if (in_array($exception->action, ['add', 'change'], true)) {
                $matches = $slots->contains(function (RoutineSlot $slot) use ($exception): bool {
                    return $slot->day === $exception->day
                        && substr((string) $slot->start_time, 0, 5) === substr((string) $exception->start_time, 0, 5)
                        && substr((string) $slot->end_time, 0, 5) === substr((string) $exception->end_time, 0, 5);
                });

                if (! $matches && $exception->action === 'change') {
                    $exception->forceFill(['needs_review' => true])->save();
                    $flagged++;
                    $this->notifyExceptionReview($exception);
                }
            }
        }

        return $flagged;
    }

    protected function notifyExceptionReview(ScheduleException $exception): void
    {
        $profile = $exception->studentProfile;
        $user = $profile?->user;
        if ($user) {
            $user->notify(new ScheduleExceptionNeedsReviewNotification($exception));
        }
    }

    protected function notifyClashingApplications(IntakeSemester $semester, SemesterRoutine $routine): int
    {
        $intakeId = $semester->intake_id;
        $profiles = StudentProfile::query()
            ->where('intake_id', $intakeId)
            ->with('user')
            ->get();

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

        $semester->loadMissing('intake.program');
        $institutionId = $semester->intake?->program?->institution_id;

        $staff = $institutionId
            ? User::query()
                ->where('institution_id', $institutionId)
                ->role(Role::Institute->value)
                ->get()
            : collect();

        foreach ($applications as $application) {
            $listing = $application->jobListing;
            if ($listing === null) {
                continue;
            }

            if (! $this->listingClashesWithSlots($listing, $slots)) {
                continue;
            }

            $studentUser = $application->studentProfile?->user;
            if ($studentUser) {
                $studentUser->notify(new RoutineReuploadClashNotification($application, $semester));
            }

            if ($staff->isNotEmpty()) {
                Notification::send($staff, new RoutineReuploadClashNotification($application, $semester));
            }

            $count++;
        }

        return $count;
    }

    /**
     * @param  Collection<int, RoutineSlot>|iterable<RoutineSlot>  $slots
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
