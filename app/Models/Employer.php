<?php

namespace App\Models;

use App\Enums\EmployerApprovalStatus;
use Database\Factories\EmployerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Employer extends Model
{
    /** @use HasFactory<EmployerFactory> */
    use HasFactory;

    use LogsActivity;

    protected $fillable = [
        'user_id',
        'company_name',
        'registration_id',
        'phone',
        'approval_status',
        'rejection_reason',
        'reviewed_at',
        'reviewed_by',
    ];

    protected function casts(): array
    {
        return [
            'approval_status' => EmployerApprovalStatus::class,
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function jobListings(): HasMany
    {
        return $this->hasMany(JobListing::class);
    }

    public function jobApplications(): HasManyThrough
    {
        return $this->hasManyThrough(JobApplication::class, JobListing::class);
    }

    public function collaborations(): HasMany
    {
        return $this->hasMany(EmployerInstitution::class);
    }

    public function institutions(): BelongsToMany
    {
        return $this->belongsToMany(Institution::class, 'employer_institution')
            ->withPivot(['status', 'rejection_reason', 'responded_at', 'responded_by'])
            ->withTimestamps();
    }

    public function isApproved(): bool
    {
        return $this->approval_status === EmployerApprovalStatus::Approved;
    }

    public function isPending(): bool
    {
        return $this->approval_status === EmployerApprovalStatus::Pending;
    }

    public function isRejected(): bool
    {
        return $this->approval_status === EmployerApprovalStatus::Rejected;
    }

    public function isSuspended(): bool
    {
        return $this->approval_status === EmployerApprovalStatus::Suspended;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'company_name',
                'registration_id',
                'phone',
                'approval_status',
                'rejection_reason',
                'reviewed_at',
                'reviewed_by',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
