<?php

namespace App\Livewire\Employer;

use App\Actions\Employer\PublishJobListing;
use App\Actions\Employer\SaveJobListing;
use App\Enums\EmploymentType;
use App\Enums\PayPeriod;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Livewire\Concerns\ManagesJobListingSkills;
use App\Models\JobListing;
use App\Models\Sector;
use App\Support\Jobs\JobIdEncoder;
use App\Support\Jobs\JobSkills;
use App\Support\Jobs\ResolveSectorSelection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Locked;
use Livewire\Component;

class JobForm extends Component
{
    use InteractsWithPortal;
    use ManagesJobListingSkills;

    #[Locked]
    public ?string $hash = null;

    public bool $previewing = false;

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
        $this->employment_type = EmploymentType::PartTime->value;
        $this->pay_period = PayPeriod::Hourly->value;
        $this->ends_on = now()->addWeeks(4)->toDateString();

        if ($hash === null) {
            Gate::authorize('create', JobListing::class);

            return;
        }

        $listing = $this->resolveOwned($hash, app(JobIdEncoder::class));
        $this->hash = $hash;
        $this->fillFromListing($listing);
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

    public function saveDraft(SaveJobListing $save): void
    {
        $listing = $save->handle(Auth::user(), $this->formInput(), $this->currentListing());
        $this->hash = app(JobIdEncoder::class)->encode($listing->id);
        $this->previewing = false;
        $this->toast(__('Draft saved.'));
        $this->redirect(route('employer.jobs.edit', $this->hash), navigate: true);
    }

    public function preview(SaveJobListing $save): void
    {
        $listing = $save->handle(Auth::user(), $this->formInput(), $this->currentListing());
        $this->hash = app(JobIdEncoder::class)->encode($listing->id);
        $this->fillFromListing($listing);
        $this->previewing = true;
        $this->toast(__('Preview ready. Publish when you are happy with it.'));
    }

    public function publish(SaveJobListing $save, PublishJobListing $publish): void
    {
        $listing = $save->handle(Auth::user(), $this->formInput(), $this->currentListing());
        $publish->handle($listing, Auth::user());
        $this->toast(__('Listing published.'));
        $this->redirect(route('employer.jobs'), navigate: true);
    }

    public function backToEdit(): void
    {
        $this->previewing = false;
    }

    public function render()
    {
        return $this->portalView(
            'livewire.employer.job-form',
            $this->hash ? 'jobs' : 'jobs-create',
            'Vacancies',
            $this->hash ? 'Edit listing' : 'Post a job',
            [
                'sectors' => Sector::query()->where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(),
                'employmentTypes' => EmploymentType::cases(),
                'payPeriods' => PayPeriod::cases(),
                'workDayOptions' => SaveJobListing::WORK_DAYS,
                'employer' => Auth::user()?->employer,
                'catalogueSkills' => JobSkills::catalogue(),
                'skillsLocked' => $this->jobSkillsAreLocked(),
            ],
            'Employer Portal',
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

    protected function currentListing(): ?JobListing
    {
        if ($this->hash === null) {
            return null;
        }

        return $this->resolveOwned($this->hash, app(JobIdEncoder::class));
    }

    protected function resolveOwned(string $hash, JobIdEncoder $encoder): JobListing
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
