<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Database\Factories\JobApplicationFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class JobApplication extends Model
{
    /** @use HasFactory<JobApplicationFactory> */
    use HasFactory;

    use LogsActivity;

    protected $fillable = [
        'student_profile_id',
        'job_listing_id',
        'status',
        'note',
        'rejection_reason',
        'offered_hours_per_week',
        'offer_starts_on',
        'internship_awaiting_confirmation',
        'viewed_at',
        'offered_at',
        'decided_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => ApplicationStatus::class,
            'internship_awaiting_confirmation' => 'boolean',
            'offered_hours_per_week' => 'integer',
            'offer_starts_on' => 'date',
            'viewed_at' => 'datetime',
            'offered_at' => 'datetime',
            'decided_at' => 'datetime',
        ];
    }

    public function studentProfile(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class);
    }

    public function jobListing(): BelongsTo
    {
        return $this->belongsTo(JobListing::class);
    }

    public function scopeActiveForHours(Builder $query): Builder
    {
        return $query
            ->where('status', ApplicationStatus::Accepted)
            ->where('internship_awaiting_confirmation', false);
    }

    /**
     * Student-facing progress: which steps are done, what is happening now, and what comes next.
     *
     * @return array{
     *     steps: list<array{label: string, state: string}>,
     *     now: string,
     *     next: string,
     *     viewed_on: string|null
     * }
     */
    public function pipeline(): array
    {
        $labels = [
            __('Submitted'),
            __('Viewed'),
            __('Shortlisted'),
            __('Offer'),
            __('Accepted'),
        ];

        [$index, $stopped] = match ($this->status) {
            ApplicationStatus::Submitted => [0, false],
            ApplicationStatus::Viewed => [1, false],
            ApplicationStatus::Shortlisted => [2, false],
            ApplicationStatus::Offered => [3, false],
            ApplicationStatus::Accepted => [4, false],
            ApplicationStatus::Declined => [3, true],
            ApplicationStatus::Rejected, ApplicationStatus::Withdrawn, ApplicationStatus::Left => [$this->stoppedStepIndex(), true],
        };

        $steps = [];
        foreach ($labels as $i => $label) {
            $steps[] = [
                'label' => $label,
                'state' => match (true) {
                    $stopped && $i === $index => 'stopped',
                    $i < $index => 'done',
                    $i === $index => 'current',
                    default => 'upcoming',
                },
            ];
        }

        [$now, $next] = match ($this->status) {
            ApplicationStatus::Submitted => [
                __('Sent to the employer'),
                __('The employer opens your application. This step changes to Viewed when they do.'),
            ],
            ApplicationStatus::Viewed => [
                __('The employer opened your application'),
                __('They decide whether to shortlist you. Nothing is needed from you yet.'),
            ],
            ApplicationStatus::Shortlisted => [
                __('You are on the shortlist'),
                __('The employer may send an offer. You will accept or decline it here.'),
            ],
            ApplicationStatus::Offered => [
                __('You have an offer'),
                __('Accept it to take a place, or decline it. Accepting counts as hired.'),
            ],
            ApplicationStatus::Accepted => [
                __('You accepted this role'),
                __('Nothing further. This application is complete.'),
            ],
            ApplicationStatus::Declined => [
                __('You declined the offer'),
                __('This application is closed.'),
            ],
            ApplicationStatus::Rejected => [
                __('The employer did not continue with this application'),
                __('This application is closed.'),
            ],
            ApplicationStatus::Withdrawn => [
                __('You withdrew this application'),
                __('This application is closed.'),
            ],
            ApplicationStatus::Left => [
                __('You left this job'),
                __('This placement has ended. Those hours no longer count toward your weekly cap.'),
            ],
        };

        return [
            'steps' => $steps,
            'now' => $now,
            'next' => $next,
            'viewed_on' => $this->viewed_at?->timezone(config('app.timezone'))->format('j M Y, H:i'),
        ];
    }

    protected function stoppedStepIndex(): int
    {
        if ($this->offered_at !== null) {
            return 3;
        }

        if ($this->viewed_at !== null) {
            return 1;
        }

        return 0;
    }

    public function hoursTowardCap(): int
    {
        if ($this->offered_hours_per_week !== null) {
            return (int) $this->offered_hours_per_week;
        }

        return (int) ($this->jobListing?->scheduled_hours_per_week ?? 0);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'status',
                'offered_hours_per_week',
                'offer_starts_on',
                'internship_awaiting_confirmation',
                'rejection_reason',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
