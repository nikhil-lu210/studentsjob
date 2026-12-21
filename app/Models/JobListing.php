<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\EmploymentType;
use App\Enums\JobListingLifecycleStatus;
use App\Enums\PayPeriod;
use App\Enums\Role;
use App\Support\BusinessClock;
use App\Support\Jobs\JobPayFormatter;
use App\Support\Student\StudentWorkAllowance;
use Database\Factories\JobListingFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class JobListing extends Model
{
    /** @use HasFactory<JobListingFactory> */
    use HasFactory;

    protected $fillable = [
        'employer_id',
        'created_by',
        'posted_by_institution_id',
        'lifecycle_status',
        'sector_id',
        'title',
        'company_name',
        'location',
        'employment_type',
        'sponsorship_offered',
        'is_unpaid',
        'is_student_eligible',
        'is_recommended',
        'is_published',
        'published_at',
        'summary',
        'description',
        'responsibilities',
        'requirements',
        'pay_min',
        'pay_max',
        'currency',
        'pay_period',
        'scheduled_hours_per_week',
        'positions_to_fill',
        'work_days',
        'work_starts_at',
        'work_ends_at',
        'starts_on',
        'ends_on',
        'scenario_key',
    ];

    protected function casts(): array
    {
        return [
            'employment_type' => EmploymentType::class,
            'pay_period' => PayPeriod::class,
            'lifecycle_status' => JobListingLifecycleStatus::class,
            'sponsorship_offered' => 'boolean',
            'is_unpaid' => 'boolean',
            'is_student_eligible' => 'boolean',
            'is_recommended' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'responsibilities' => 'array',
            'requirements' => 'array',
            'work_days' => 'array',
            'pay_min' => 'decimal:2',
            'pay_max' => 'decimal:2',
            'starts_on' => 'date',
            'ends_on' => 'date',
            'scheduled_hours_per_week' => 'integer',
            'positions_to_fill' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (JobListing $listing): void {
            $listing->assertPayRules();
        });
    }

    public function sector(): BelongsTo
    {
        return $this->belongsTo(Sector::class);
    }

    public function employer(): BelongsTo
    {
        return $this->belongsTo(Employer::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function postedByInstitution(): BelongsTo
    {
        return $this->belongsTo(Institution::class, 'posted_by_institution_id');
    }

    public function wasPostedByInstitution(int $institutionId): bool
    {
        return $this->posted_by_institution_id !== null
            && (int) $this->posted_by_institution_id === $institutionId;
    }

    public function reports(): HasMany
    {
        return $this->hasMany(JobListingReport::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function skills(): HasMany
    {
        return $this->hasMany(JobListingSkill::class);
    }

    public function hasApplications(): bool
    {
        if ($this->relationLoaded('applications')) {
            return $this->applications->isNotEmpty();
        }

        return $this->applications()->exists();
    }

    /**
     * Single published rule: flag on, published_at set, and not in the future.
     *
     * @param  Builder<JobListing>  $query
     * @return Builder<JobListing>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /**
     * Catalogue / apply visibility: published and not past ends_on.
     * Stays open through the whole of ends_on (business timezone). Future starts_on does not hide.
     *
     * @param  Builder<JobListing>  $query
     * @return Builder<JobListing>
     */
    public function scopeOpenToStudents(Builder $query): Builder
    {
        $today = BusinessClock::todayDateString();

        return $query
            ->published()
            ->where(function (Builder $inner) use ($today): void {
                $inner->whereNull('ends_on')
                    ->orWhereDate('ends_on', '>=', $today);
            })
            ->whereRaw(
                '(select count(*) from job_applications where job_applications.job_listing_id = job_listings.id and job_applications.status = ?) < job_listings.positions_to_fill',
                [ApplicationStatus::Accepted->value],
            );
    }

    /**
     * Hide roles that ask for more hours, or an employment type, than this person may work.
     * Alumni and thesis students are not filtered.
     *
     * @param  Builder<JobListing>  $query
     * @return Builder<JobListing>
     */
    public function scopeWithinWorkAllowance(Builder $query, ?User $user): Builder
    {
        if ($user === null || ! $user->hasAnyRole([Role::Student->value, Role::Alumni->value])) {
            return $query;
        }

        $allowance = app(StudentWorkAllowance::class)->resolve($user);

        if ($allowance['unlimited']) {
            return $query;
        }

        if ($allowance['max_hours'] <= 0) {
            return $query->whereRaw('1 = 0');
        }

        $query->where('scheduled_hours_per_week', '<=', $allowance['max_hours']);

        if ($allowance['blocked_employment_types'] !== []) {
            $query->whereNotIn('employment_type', $allowance['blocked_employment_types']);
        }

        return $query;
    }

    /**
     * Career Office posts stay with the institution that created them.
     * An employer's own posts are visible only to students of a partner institution.
     *
     * @param  Builder<JobListing>  $query
     * @return Builder<JobListing>
     */
    public function scopeVisibleToStudentInstitution(Builder $query, ?int $institutionId): Builder
    {
        return $query->where(function (Builder $inner) use ($institutionId): void {
            $inner->where(function (Builder $unassigned) {
                $unassigned->whereNull('employer_id')->whereNull('posted_by_institution_id');
            });

            if ($institutionId === null) {
                return;
            }

            $inner->orWhere('posted_by_institution_id', $institutionId)
                ->orWhere(function (Builder $partner) use ($institutionId): void {
                    $partner->whereNotNull('employer_id')
                        ->whereNull('posted_by_institution_id')
                        ->whereHas('employer.collaborations', function ($collaboration) use ($institutionId): void {
                            $collaboration->where('institution_id', $institutionId)
                                ->where('status', EmployerInstitutionStatus::Accepted);
                        });
                });
        });
    }

    public function isCurrentlyPublished(): bool
    {
        return $this->is_published
            && $this->published_at !== null
            && $this->published_at->lte(now());
    }

    public function isOpenToStudents(): bool
    {
        if (! $this->isCurrentlyPublished() || $this->isFilled()) {
            return false;
        }

        if ($this->ends_on === null) {
            return true;
        }

        return $this->ends_on->toDateString() >= BusinessClock::todayDateString();
    }

    public function hiredCount(): int
    {
        if (! $this->exists) {
            return 0;
        }

        if (array_key_exists('hired_count', $this->attributes)) {
            return (int) $this->attributes['hired_count'];
        }

        return (int) $this->applications()
            ->where('status', ApplicationStatus::Accepted)
            ->count();
    }

    public function placesRemaining(): int
    {
        return max(0, (int) $this->positions_to_fill - $this->hiredCount());
    }

    public function isFilled(): bool
    {
        return $this->hiredCount() >= (int) ($this->positions_to_fill ?: 1);
    }

    /**
     * @param  Builder<JobListing>  $query
     * @return Builder<JobListing>
     */
    public function scopeWithHiredCount(Builder $query): Builder
    {
        return $query->withCount([
            'applications as hired_count' => fn (Builder $applications) => $applications->where('status', ApplicationStatus::Accepted),
        ]);
    }

    public function payLabel(): string
    {
        return app(JobPayFormatter::class)->format($this);
    }

    public function roleKindLabel(): string
    {
        return $this->employment_type?->kindLabel((bool) $this->is_unpaid) ?? __('Role');
    }

    public function assertPayRules(): void
    {
        if ($this->is_unpaid) {
            if ($this->employment_type !== EmploymentType::Internship) {
                throw ValidationException::withMessages([
                    'is_unpaid' => __('Only an internship can be unpaid. Part-time and full-time roles must be paid.'),
                ]);
            }

            if ($this->pay_min !== null || $this->pay_max !== null || $this->pay_period !== null) {
                throw ValidationException::withMessages([
                    'pay_min' => __('An unpaid role must not have pay figures or a pay period.'),
                ]);
            }

            return;
        }

        if ($this->pay_min === null) {
            throw ValidationException::withMessages([
                'pay_min' => __('A paid role needs a minimum pay amount.'),
            ]);
        }

        if ((float) $this->pay_min <= 0) {
            throw ValidationException::withMessages([
                'pay_min' => __('A paid role needs a pay amount greater than zero.'),
            ]);
        }

        if ($this->pay_max !== null && (float) $this->pay_max <= 0) {
            throw ValidationException::withMessages([
                'pay_max' => __('Maximum pay must be greater than zero.'),
            ]);
        }

        if ($this->pay_period === null) {
            throw ValidationException::withMessages([
                'pay_period' => __('A paid role needs a pay period (hourly, daily, or monthly).'),
            ]);
        }

        if ($this->pay_max !== null && (float) $this->pay_max < (float) $this->pay_min) {
            throw ValidationException::withMessages([
                'pay_max' => __('Maximum pay cannot be below minimum pay.'),
            ]);
        }
    }
}
