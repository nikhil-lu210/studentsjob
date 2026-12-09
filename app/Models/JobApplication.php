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
