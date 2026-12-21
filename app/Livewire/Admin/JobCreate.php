<?php

namespace App\Livewire\Admin;

use App\Actions\Employer\PublishJobListing;
use App\Actions\Employer\SaveJobListing;
use App\Enums\EmployerApprovalStatus;
use App\Enums\EmploymentType;
use App\Enums\PayPeriod;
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
use Illuminate\Validation\Rule;
use Livewire\Component;

class JobCreate extends Component
{
    use InteractsWithPortal;
    use ManagesJobListingSkills;

    public string $employerId = '';

    public string $title = '';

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

    public function mount(): void
    {
        Gate::authorize('create', JobListing::class);
        $this->employment_type = EmploymentType::PartTime->value;
        $this->pay_period = PayPeriod::Hourly->value;
        $this->ends_on = now()->addWeeks(4)->toDateString();
    }

    public function updatedEmploymentType(string $value): void
    {
        if ($value !== EmploymentType::Internship->value) {
            $this->is_unpaid = false;
        }
    }

    public function saveDraft(SaveJobListing $save): void
    {
        $listing = $this->store($save);
        $this->toast(__('Draft saved.'));
        $this->redirect(route('admin.jobs.show', app(JobIdEncoder::class)->encode($listing->id)), navigate: true);
    }

    public function publish(SaveJobListing $save, PublishJobListing $publish): void
    {
        $listing = $this->store($save);
        $publish->handle($listing, Auth::user());
        $this->toast(__('Listing published.'));
        $this->redirect(route('admin.jobs.show', app(JobIdEncoder::class)->encode($listing->id)), navigate: true);
    }

    protected function store(SaveJobListing $save): JobListing
    {
        $this->validate([
            'employerId' => ['required', 'integer', Rule::exists('employers', 'id')],
        ]);

        $employer = Employer::query()->findOrFail((int) $this->employerId);
        $sector = app(ResolveSectorSelection::class)->handle($this->sector_id);
        $this->sector_id = $sector->id;
        $unpaid = $this->employment_type === EmploymentType::Internship->value && $this->is_unpaid;

        return $save->handle(Auth::user(), [
            'title' => $this->title,
            'sector_id' => $sector->id,
            'employment_type' => $this->employment_type,
            'is_unpaid' => $unpaid,
            'pay_min' => $unpaid || $this->pay_min === null || $this->pay_min === '' ? null : $this->pay_min,
            'pay_max' => $unpaid || $this->pay_max === null || $this->pay_max === '' ? null : $this->pay_max,
            'pay_period' => $unpaid ? null : $this->pay_period,
            'scheduled_hours_per_week' => $this->scheduled_hours_per_week,
            'positions_to_fill' => $this->positions_to_fill,
            'work_days' => $this->work_days,
            'work_starts_at' => $this->work_starts_at,
            'work_ends_at' => $this->work_ends_at,
            'location' => $this->location,
            'ends_on' => $this->ends_on,
            'description' => $this->description,
            'skills' => $this->skillsPayload(),
        ], null, $employer);
    }

    public function render()
    {
        return $this->portalView(
            'livewire.admin.job-create',
            'jobs-create',
            'Vacancies',
            __('Create vacancy'),
            [
                'employers' => Employer::query()->where('approval_status', EmployerApprovalStatus::Approved)->orderBy('company_name')->get(['id', 'company_name']),
                'sectors' => Sector::query()->where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(),
                'employmentTypes' => EmploymentType::cases(),
                'payPeriods' => PayPeriod::cases(),
                'workDayOptions' => SaveJobListing::WORK_DAYS,
                'catalogueSkills' => JobSkills::catalogue(),
                'skillsLocked' => false,
            ],
            'Super Admin',
        );
    }
}
