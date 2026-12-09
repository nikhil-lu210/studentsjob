<?php

namespace App\Actions\Employer;

use App\Enums\EmploymentType;
use App\Enums\JobListingLifecycleStatus;
use App\Enums\PayPeriod;
use App\Models\Employer;
use App\Models\JobListing;
use App\Models\Sector;
use App\Models\User;
use App\Support\BusinessClock;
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
    public function handle(User $actor, array $input, ?JobListing $listing = null): JobListing
    {
        $employer = $actor->employer;

        if ($employer === null || ! $employer->isApproved()) {
            throw ValidationException::withMessages([
                'title' => __('Your employer account must be approved before posting jobs.'),
            ]);
        }

        if ($listing === null) {
            Gate::forUser($actor)->authorize('create', JobListing::class);
        } else {
            Gate::forUser($actor)->authorize('update', $listing);
        }

        $validated = $this->validate($input);

        $payload = $this->toListingAttributes($validated, $employer);

        if ($listing === null) {
            $listing = new JobListing([
                'employer_id' => $employer->id,
                'lifecycle_status' => JobListingLifecycleStatus::Draft,
                'is_published' => false,
                'published_at' => null,
                'is_student_eligible' => true,
                'is_recommended' => false,
                'sponsorship_offered' => false,
            ]);
        }

        $listing->fill($payload);
        $listing->save();

        return $listing->refresh();
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    protected function validate(array $input): array
    {
        $input['title'] = $this->sanitizer->clean((string) ($input['title'] ?? ''));
        $input['location'] = $this->sanitizer->clean((string) ($input['location'] ?? ''));
        $input['description'] = $this->sanitizer->clean((string) ($input['description'] ?? ''));

        $today = BusinessClock::todayDateString();

        $validator = Validator::make($input, [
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
            'work_days' => ['required', 'array', 'min:1'],
            'work_days.*' => ['string', Rule::in(self::WORK_DAYS)],
            'work_starts_at' => ['required', 'date_format:H:i'],
            'work_ends_at' => ['required', 'date_format:H:i', 'after:work_starts_at'],
            'location' => ['required', 'string', 'min:2', 'max:160'],
            'ends_on' => ['required', 'date'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
        ], [
            'pay_min.gt' => __('Pay must be greater than zero for a paid role.'),
            'pay_max.gt' => __('Maximum pay must be greater than zero.'),
            'sector_id.exists' => __('Choose a sector from the statutory list.'),
            'work_days.required' => __('Select at least one work day.'),
            'work_ends_at.after' => __('Work end time must be after the start time.'),
        ]);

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

            $unpaid = (bool) ($input['is_unpaid'] ?? false);

            if ($unpaid) {
                if (($input['pay_min'] ?? null) !== null || ($input['pay_max'] ?? null) !== null || ($input['pay_period'] ?? null) !== null) {
                    $validator->errors()->add('pay_min', __('An unpaid role must not have pay figures or a pay period.'));
                }

                return;
            }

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
    protected function toListingAttributes(array $validated, Employer $employer): array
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
