<?php

namespace App\Actions\Employer;

use App\Enums\EmploymentType;
use App\Enums\JobListingLifecycleStatus;
use App\Enums\PayPeriod;
use App\Enums\Role;
use App\Models\Employer;
use App\Models\JobListing;
use App\Models\Sector;
use App\Models\User;
use App\Support\BusinessClock;
use App\Support\Jobs\JobSkills;
use App\Support\Text\PlainTextSanitizer;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SaveJobListing
{
    /** @var list<string> */
    public const WORK_DAYS = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];

    public function __construct(
        protected PlainTextSanitizer $sanitizer,
    ) {}

    /**
     * @param  array<string, mixed>  $input
     */
    public function handle(User $actor, array $input, ?JobListing $listing = null, ?Employer $onBehalf = null): JobListing
    {
        if ($onBehalf !== null && ! $actor->hasRole(Role::Superadmin->value)) {
            abort(403);
        }

        $employer = $onBehalf ?? $actor->employer;

        if ($employer === null || ! $employer->isApproved()) {
            throw ValidationException::withMessages([
                'employer_id' => __('Choose an approved employer before posting a job.'),
            ]);
        }

        if ($listing === null) {
            Gate::forUser($actor)->authorize('create', JobListing::class);
        } else {
            Gate::forUser($actor)->authorize('update', $listing);
        }

        $validated = $this->validate($input);
        $incomingSkills = JobSkills::fromInput($input);

        $payload = $this->toListingAttributes($validated, $employer);

        if ($listing === null) {
            $listing = new JobListing([
                'employer_id' => $employer->id,
                'created_by' => $actor->id,
                'posted_by_institution_id' => null,
                'lifecycle_status' => JobListingLifecycleStatus::Draft,
                'is_published' => false,
                'published_at' => null,
                'is_student_eligible' => true,
                'is_recommended' => false,
                'sponsorship_offered' => false,
            ]);
        } elseif ($listing->hasApplications()) {
            $scheduleKeys = ['scheduled_hours_per_week', 'work_days', 'work_starts_at', 'work_ends_at'];
            foreach ($scheduleKeys as $key) {
                $incoming = $payload[$key] ?? null;
                $current = $listing->{$key};
                if ($key === 'work_days') {
                    $incoming = array_values($incoming ?? []);
                    $current = array_values($current ?? []);
                }
                if ($incoming != $current) {
                    throw ValidationException::withMessages([
                        'scheduled_hours_per_week' => __('This listing already has applications. Hours, days and times cannot change — close it and post a new listing instead.'),
                    ]);
                }
            }
        }

        $this->assertPlacesCoverHires($listing, (int) $payload['positions_to_fill']);
        JobSkills::assertUnchangedIfApplied($listing->exists ? $listing : null, $incomingSkills);

        $listing->fill($payload);
        $listing->save();
        JobSkills::syncIfPresent($listing, $incomingSkills);

        return $listing->refresh()->load('skills');
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public function validate(array $input): array
    {
        $input['positions_to_fill'] = (int) ($input['positions_to_fill'] ?? 1);
        $input['title'] = $this->sanitizer->clean((string) ($input['title'] ?? ''));
        $input['location'] = $this->sanitizer->clean((string) ($input['location'] ?? ''));
        $input['description'] = $this->sanitizer->clean((string) ($input['description'] ?? ''));
        $normalizedSkills = JobSkills::fromInput($input);
        if ($normalizedSkills !== null) {
            $input['skills'] = $normalizedSkills;
        }

        $today = BusinessClock::todayDateString();

        $rules = [
            'title' => ['required', 'string', 'min:3', 'max:160'],
            'sector_id' => [
                'required',
                'integer',
                Rule::exists(Sector::class, 'id')->where(fn ($query) => $query->where('is_active', true)),
            ],
            'employment_type' => ['required', Rule::enum(EmploymentType::class)],
            'is_unpaid' => ['required', 'boolean'],
            'pay_min' => ['nullable', 'numeric', 'gt:0'],
            'pay_max' => ['nullable', 'numeric', 'gt:0'],
            'pay_period' => ['nullable', Rule::enum(PayPeriod::class)],
            'scheduled_hours_per_week' => ['required', 'integer', 'min:1', 'max:48'],
            'positions_to_fill' => ['required', 'integer', 'min:1', 'max:99'],
            'work_days' => ['required', 'array', 'min:1'],
            'work_days.*' => ['string', Rule::in(self::WORK_DAYS)],
            'work_starts_at' => ['required', 'date_format:H:i'],
            'work_ends_at' => ['required', 'date_format:H:i', 'after:work_starts_at'],
            'location' => ['required', 'string', 'min:2', 'max:160'],
            'ends_on' => ['required', 'date'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
        ];

        if ($normalizedSkills !== null) {
            $rules = array_merge($rules, JobSkills::rules());
        }

        $validator = Validator::make($input, $rules, array_merge([
            'pay_min.gt' => __('Pay must be greater than zero for a paid role.'),
            'pay_max.gt' => __('Maximum pay must be greater than zero.'),
            'sector_id.exists' => __('Choose a sector from the statutory list.'),
            'work_days.required' => __('Select at least one work day.'),
            'work_ends_at.after' => __('Shifts must start and end on the same day. Overnight shifts cannot be posted.'),
        ], JobSkills::messages()));

        $validator->after(function ($validator) use ($input, $today): void {
            if (($input['ends_on'] ?? null) !== null && (string) $input['ends_on'] < $today) {
                $validator->errors()->add(
                    'ends_on',
                    __('The application deadline cannot be before today.'),
                );
            }

            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $type = EmploymentType::tryFrom((string) ($input['employment_type'] ?? ''));
            $unpaid = (bool) ($input['is_unpaid'] ?? false);

            if ($unpaid && $type !== EmploymentType::Internship) {
                $validator->errors()->add(
                    'is_unpaid',
                    __('Only an internship can be unpaid. Part-time and full-time roles must be paid.'),
                );

                return;
            }

            if ($unpaid) {
                if (($input['pay_min'] ?? null) !== null || ($input['pay_max'] ?? null) !== null || ($input['pay_period'] ?? null) !== null) {
                    $validator->errors()->add('pay_min', __('An unpaid role must not have pay figures or a pay period.'));
                }
            } else {
                if (($input['pay_min'] ?? null) === null || ($input['pay_period'] ?? null) === null) {
                    $validator->errors()->add('pay_min', __('A paid role needs a minimum pay amount and pay period.'));
                }

                if (
                    ($input['pay_min'] ?? null) !== null
                    && ($input['pay_max'] ?? null) !== null
                    && (float) $input['pay_max'] < (float) $input['pay_min']
                ) {
                    $validator->errors()->add('pay_max', __('Maximum pay cannot be below minimum pay.'));
                }
            }

            $days = array_values(array_unique(array_filter(
                is_array($input['work_days'] ?? null) ? $input['work_days'] : [],
                fn ($day): bool => is_string($day) && $day !== '',
            )));
            $start = (string) ($input['work_starts_at'] ?? '');
            $end = (string) ($input['work_ends_at'] ?? '');

            if ($days !== [] && preg_match('/^\d{2}:\d{2}$/', $start) && preg_match('/^\d{2}:\d{2}$/', $end) && $end > $start) {
                $dailyMinutes = $this->minutesBetween($start, $end);
                $maxWeeklyHours = (count($days) * $dailyMinutes) / 60;
                $declared = (int) ($input['scheduled_hours_per_week'] ?? 0);

                if ($declared > $maxWeeklyHours + 0.0001) {
                    $validator->errors()->add(
                        'scheduled_hours_per_week',
                        __('Weekly hours cannot exceed the work window (:max hours from the selected days and times).', [
                            'max' => rtrim(rtrim(number_format($maxWeeklyHours, 2, '.', ''), '0'), '.'),
                        ]),
                    );
                }
            }
        });

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    protected function assertPlacesCoverHires(JobListing $listing, int $places): void
    {
        $hired = $listing->hiredCount();

        if ($places < $hired) {
            throw ValidationException::withMessages([
                'positions_to_fill' => __('People already hired: :count. The number of places cannot be lower than that.', ['count' => $hired]),
            ]);
        }
    }

    protected function minutesBetween(string $start, string $end): int
    {
        [$sh, $sm] = array_map('intval', explode(':', $start));
        [$eh, $em] = array_map('intval', explode(':', $end));

        return max(0, ($eh * 60 + $em) - ($sh * 60 + $sm));
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    public function toListingAttributes(array $validated, Employer $employer): array
    {
        $description = $validated['description'];
        $unpaid = (bool) $validated['is_unpaid'];

        return [
            'sector_id' => (int) $validated['sector_id'],
            'title' => $validated['title'],
            'company_name' => $employer->company_name,
            'location' => $validated['location'],
            'employment_type' => $validated['employment_type'],
            'is_unpaid' => $unpaid,
            'pay_min' => $unpaid ? null : $validated['pay_min'],
            'pay_max' => $unpaid ? null : ($validated['pay_max'] ?? null),
            'pay_period' => $unpaid ? null : $validated['pay_period'],
            'currency' => 'EUR',
            'scheduled_hours_per_week' => (int) $validated['scheduled_hours_per_week'],
            'positions_to_fill' => (int) $validated['positions_to_fill'],
            'work_days' => array_values(array_unique($validated['work_days'])),
            'work_starts_at' => $validated['work_starts_at'],
            'work_ends_at' => $validated['work_ends_at'],
            'ends_on' => $validated['ends_on'],
            'description' => $description,
            'summary' => Str::limit($description, 180, ''),
            'responsibilities' => null,
            'requirements' => null,
        ];
    }
}
