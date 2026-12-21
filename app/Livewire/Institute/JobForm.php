<?php

namespace App\Livewire\Institute;

use App\Actions\Employer\PublishJobListing;
use App\Actions\Employer\SaveJobListing;
use App\Actions\Employer\UnpublishJobListing;
use App\Actions\Institute\SaveInstituteJobListing;
use App\Enums\EmployerApprovalStatus;
use App\Enums\EmploymentType;
use App\Enums\JobListingLifecycleStatus;
use App\Enums\PayPeriod;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\ManagesJobListingSkills;
use App\Models\Employer;
use App\Models\JobListing;
use App\Models\Sector;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Jobs\JobSkills;
use App\Support\Jobs\ResolveSectorSelection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;

class JobForm extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;
    use ManagesJobListingSkills;

    #[Locked]
    public ?string $hash = null;

    public bool $previewing = false;

    public ?int $employer_id = null;

    public bool $unregistered_company = false;

    public string $company_name = '';

    public string $title = '';

    /** Existing sector id, or a new sector name from Select2 tags. */
    public int|string|null $sector_id = null;

    public string $employment_type = '';

    public bool $is_unpaid = false;

    public ?string $pay_min = null;

    public ?string $pay_max = null;

    public ?string $pay_period = null;

    public int $scheduled_hours_per_week = 15;

    public int $positions_to_fill = 1;

    /** @var list<string> */
    public array $work_days = [];

    public string $work_starts_at = '09:00';

    public string $work_ends_at = '17:00';

    public string $location = '';

    public string $ends_on = '';

    public string $description = '';

    public function mount(?string $hash = null): void
    {
        $this->institutionId();
        $this->employment_type = EmploymentType::PartTime->value;
        $this->pay_period = PayPeriod::Hourly->value;
        $this->ends_on = now()->addWeeks(4)->toDateString();

        if ($hash === null) {
            Gate::authorize('create', JobListing::class);

            return;
        }

        $listing = $this->resolveManaged($hash, app(JobIdEncoder::class));
        $this->hash = $hash;
        $this->employer_id = $listing->employer_id;
        $this->unregistered_company = $listing->employer_id === null;
        $this->company_name = (string) $listing->company_name;
        $this->fillFromListing($listing);
    }

    public function updatedUnregisteredCompany(bool $value): void
    {
        if ($value) {
            $this->employer_id = null;
        }
    }

    public function updatedEmployerId(): void
    {
        if ($this->employer_id) {
            $this->unregistered_company = false;
            $employer = Employer::query()->find($this->employer_id);
            if ($employer) {
                $this->company_name = $employer->company_name;
            }
        }
    }

    public function updatedEmploymentType(string $value): void
    {
        if ($value !== EmploymentType::Internship->value) {
            $this->is_unpaid = false;
            $this->restorePayPeriod();
        }
    }

    public function updatedIsUnpaid(bool $value): void
    {
        if ($this->employment_type !== EmploymentType::Internship->value) {
            $this->is_unpaid = false;
            $this->restorePayPeriod();

            return;
        }

        if ($value) {
            $this->pay_min = null;
            $this->pay_max = null;
            $this->pay_period = null;
        } else {
            $this->restorePayPeriod();
        }
    }

    protected function restorePayPeriod(): void
    {
        if ($this->pay_period === null || $this->pay_period === '') {
            $this->pay_period = PayPeriod::Hourly->value;
        }
    }

    protected function internshipIsUnpaid(): bool
    {
        return $this->employment_type === EmploymentType::Internship->value && $this->is_unpaid;
    }

    public function saveDraft(SaveInstituteJobListing $save): void
    {
        try {
            $listing = $this->persist($save);
        } catch (ValidationException $exception) {
            $this->setErrorBag($exception->validator->getMessageBag());

            return;
        }

        $this->hash = app(JobIdEncoder::class)->encode($listing->id);
        $this->previewing = false;
        $this->toast(__('Draft saved.'));
        $this->redirect(route('institute.vacancies.edit', $this->hash), navigate: true);
    }

    public function preview(SaveInstituteJobListing $save): void
    {
        try {
            $listing = $this->persist($save);
        } catch (ValidationException $exception) {
            $this->setErrorBag($exception->validator->getMessageBag());

            return;
        }

        $this->hash = app(JobIdEncoder::class)->encode($listing->id);
        $this->fillFromListing($listing);
        $this->previewing = true;
        $this->toast(__('Preview ready. Publish when you are happy with it.'));
    }

    public function publish(SaveInstituteJobListing $save, PublishJobListing $publish): void
    {
        try {
            $listing = $this->persist($save);
            $publish->handle($listing, Auth::user());
        } catch (ValidationException $exception) {
            $this->setErrorBag($exception->validator->getMessageBag());

            return;
        }

        $this->toast(__('Listing published.'));
        $this->redirect(route('institute.vacancies'), navigate: true);
    }

    public function unpublish(UnpublishJobListing $action): void
    {
        $listing = $this->currentListing();

        if ($listing === null) {
            abort(404);
        }

        $action->handle($listing, Auth::user(), JobListingLifecycleStatus::Paused->value);
        $this->toast(__('Listing unpublished.'));
        $this->redirect(route('institute.vacancies'), navigate: true);
    }

    public function backToEdit(): void
    {
        $this->previewing = false;
    }

    public function render()
    {
        $institutionId = Auth::user()?->institution_id;
        $partners = collect();

        if ($institutionId !== null) {
            $partners = Employer::query()
                ->where('approval_status', EmployerApprovalStatus::Approved)
                ->orderBy('company_name')
                ->get();
        }

        $selected = $this->employer_id
            ? $partners->firstWhere('id', $this->employer_id)
            : null;

        return $this->portalView(
            'livewire.institute.job-form',
            $this->hash ? 'vacancies' : 'vacancies-create',
            'Vacancies',
            $this->hash ? 'Edit listing' : 'Post a job',
            [
                'partners' => $partners,
                'selectedEmployer' => $selected,
                'sectors' => Sector::query()->where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(),
                'employmentTypes' => EmploymentType::cases(),
                'payPeriods' => PayPeriod::cases(),
                'workDayOptions' => SaveJobListing::WORK_DAYS,
                'catalogueSkills' => JobSkills::catalogue(),
                'skillsLocked' => $this->jobSkillsAreLocked(),
            ],
            'Career Office',
        );
    }

    /**
     * @return array<string, mixed>
     */
    protected function formInput(): array
    {
        $sector = app(ResolveSectorSelection::class)->handle($this->sector_id);
        $this->sector_id = $sector->id;

        return [
            'title' => $this->title,
            'sector_id' => $sector->id,
            'employment_type' => $this->employment_type,
            'is_unpaid' => $this->internshipIsUnpaid(),
            'pay_min' => $this->internshipIsUnpaid() || $this->pay_min === null || $this->pay_min === '' ? null : $this->pay_min,
            'pay_max' => $this->internshipIsUnpaid() || $this->pay_max === null || $this->pay_max === '' ? null : $this->pay_max,
            'pay_period' => $this->internshipIsUnpaid() ? null : $this->pay_period,
            'scheduled_hours_per_week' => $this->scheduled_hours_per_week,
            'positions_to_fill' => $this->positions_to_fill,
            'work_days' => $this->work_days,
            'work_starts_at' => $this->work_starts_at,
            'work_ends_at' => $this->work_ends_at,
            'location' => $this->location,
            'ends_on' => $this->ends_on,
            'description' => $this->description,
            'skills' => $this->skillsPayload(),
        ];
    }

    protected function persist(SaveInstituteJobListing $save): JobListing
    {
        $employer = null;
        $companyName = trim($this->company_name);

        if (! $this->unregistered_company) {
            if ($this->employer_id === null) {
                throw ValidationException::withMessages([
                    'employer_id' => __('Choose a registered employer, or mark the company as not on the portal.'),
                ]);
            }

            $employer = Employer::query()->find($this->employer_id);
            if ($employer === null) {
                throw ValidationException::withMessages([
                    'employer_id' => __('Choose a registered employer, or mark the company as not on the portal.'),
                ]);
            }
            $companyName = $employer->company_name;
        }

        return $save->handleForCompany(Auth::user(), $employer, $companyName, $this->formInput(), $this->currentListing());
    }

    protected function currentListing(): ?JobListing
    {
        if ($this->hash === null) {
            return null;
        }

        return $this->resolveManaged($this->hash, app(JobIdEncoder::class));
    }

    protected function resolveManaged(string $hash, JobIdEncoder $encoder): JobListing
    {
        $id = $encoder->decode($hash);

        if ($id === null) {
            abort(404);
        }

        $listing = JobListing::query()->findOrFail($id);
        Gate::authorize('update', $listing);

        return $listing;
    }

    protected function fillFromListing(JobListing $listing): void
    {
        $this->title = (string) $listing->title;
        $this->sector_id = $listing->sector_id;
        $this->employment_type = $listing->employment_type->value;
        $this->is_unpaid = (bool) $listing->is_unpaid;
        $this->pay_min = $listing->pay_min !== null ? (string) $listing->pay_min : null;
        $this->pay_max = $listing->pay_max !== null ? (string) $listing->pay_max : null;
        $this->pay_period = $listing->pay_period?->value;
        $this->scheduled_hours_per_week = (int) $listing->scheduled_hours_per_week;
        $this->positions_to_fill = (int) ($listing->positions_to_fill ?: 1);
        $this->work_days = array_values($listing->work_days ?? []);
        $this->work_starts_at = (string) ($listing->work_starts_at ?? '09:00');
        $this->work_ends_at = (string) ($listing->work_ends_at ?? '17:00');
        $this->location = (string) $listing->location;
        $this->ends_on = $listing->ends_on?->toDateString() ?? now()->addWeeks(4)->toDateString();
        $this->description = (string) $listing->description;
        $this->fillSkillsFromListing($listing);
    }
}
