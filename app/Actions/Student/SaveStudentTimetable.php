<?php

namespace App\Actions\Student;

use App\Models\AcademicTerm;
use App\Models\StudentClassSlot;
use App\Models\StudentProfile;
use App\Models\StudentTimetable;
use App\Support\Compliance\ComplianceChecker;
use App\Support\Text\PlainTextSanitizer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SaveStudentTimetable
{
    public const MAX_SLOTS = 40;

    public function __construct(
        protected PlainTextSanitizer $sanitizer,
        protected ComplianceChecker $checker,
    ) {}

    /**
     * @param  array<string, mixed>  $input
     * @param  list<array{day: string, starts_at: string, ends_at: string, label?: string|null}>  $slots
     */
    public function handle(StudentProfile $profile, array $input, array $slots): StudentTimetable
    {
        if ($profile->institution_id === null) {
            throw ValidationException::withMessages([
                'academic_term_id' => __('Your account is not linked to an institution. Contact the Career Office.'),
            ]);
        }

        $validated = Validator::make($input, [
            'academic_term_id' => [
                'required',
                'integer',
                Rule::exists(AcademicTerm::class, 'id')->where(
                    fn ($q) => $q->where('is_active', true)->where('institution_id', $profile->institution_id)
                ),
            ],
            'outside_hours_per_week' => ['required', 'integer', 'min:0', 'max:48'],
        ])->validate();

        $cleanSlots = $this->validateSlots($slots);

        return DB::transaction(function () use ($profile, $validated, $cleanSlots): StudentTimetable {
            $timetable = StudentTimetable::query()->updateOrCreate(
                [
                    'student_profile_id' => $profile->id,
                    'academic_term_id' => (int) $validated['academic_term_id'],
                ],
                [
                    'outside_hours_per_week' => (int) $validated['outside_hours_per_week'],
                ],
            );

            $timetable->classSlots()->delete();

            foreach ($cleanSlots as $slot) {
                StudentClassSlot::query()->create([
                    'student_timetable_id' => $timetable->id,
                    ...$slot,
                ]);
            }

            return $timetable->fresh(['classSlots', 'academicTerm']);
        });
    }

    /**
     * @param  list<array{day: string, starts_at: string, ends_at: string, label?: string|null}>  $slots
     * @return list<array{day: string, starts_at: string, ends_at: string, label: string|null}>
     */
    protected function validateSlots(array $slots): array
    {
        $validator = Validator::make(
            ['slots' => $slots],
            [
                'slots' => ['array', 'max:'.self::MAX_SLOTS],
                'slots.*.day' => ['required', 'string', Rule::in(ComplianceChecker::WEEKDAYS)],
                'slots.*.starts_at' => ['required', 'date_format:H:i'],
                'slots.*.ends_at' => ['required', 'date_format:H:i', 'after:slots.*.starts_at'],
                'slots.*.label' => ['nullable', 'string', 'max:80'],
            ],
            [
                'slots.max' => __('You can save at most :max class blocks.', ['max' => self::MAX_SLOTS]),
                'slots.*.ends_at.after' => __('Each class must end after it starts.'),
            ]
        );

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $clean = [];
        foreach ($slots as $slot) {
            $label = $this->sanitizer->clean((string) ($slot['label'] ?? ''));
            $clean[] = [
                'day' => $slot['day'],
                'starts_at' => $this->checker->normalizeTime((string) $slot['starts_at']),
                'ends_at' => $this->checker->normalizeTime((string) $slot['ends_at']),
                'label' => $label === '' ? null : $label,
            ];
        }

        return $clean;
    }
}
