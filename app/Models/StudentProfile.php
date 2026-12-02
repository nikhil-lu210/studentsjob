<?php

namespace App\Models;

use App\Enums\DocumentsStatus;
use App\Enums\StudentStatus;
use Database\Factories\StudentProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class StudentProfile extends Model
{
    /** @use HasFactory<StudentProfileFactory> */
    use HasFactory;

    use LogsActivity;

    protected $fillable = [
        'user_id',
        'student_status',
        'passport_no',
        'passport_no_hash',
        'residence_doc_no',
        'residence_doc_no_hash',
        'residence_doc_type',
        'student_id',
        'house_address',
        'passport_document_path',
        'residence_document_path',
        'phone',
        'secondary_phone',
        'emergency_contact_name',
        'emergency_contact_phone',
        'preferred_contact_method',
        'has_no_job_experience',
        'onboarding_step',
        'profile_completed_at',
        'documents_status',
        'documents_reviewed_at',
        'documents_reviewed_by',
        'documents_last_reviewed_file_hash',
        'documents_rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'student_status' => StudentStatus::class,
            'passport_no' => 'encrypted',
            'residence_doc_no' => 'encrypted',
            'has_no_job_experience' => 'boolean',
            'onboarding_step' => 'integer',
            'profile_completed_at' => 'datetime',
            'documents_status' => DocumentsStatus::class,
            'documents_reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function educations(): HasMany
    {
        return $this->hasMany(StudentEducation::class);
    }

    public function experiences(): HasMany
    {
        return $this->hasMany(StudentExperience::class);
    }

    public function skills(): HasMany
    {
        return $this->hasMany(StudentSkill::class);
    }

    public function isComplete(): bool
    {
        return $this->profile_completed_at !== null;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'student_status',
                'residence_doc_type',
                'student_id',
                'house_address',
                'emergency_contact_name',
                'preferred_contact_method',
                'has_no_job_experience',
                'onboarding_step',
                'profile_completed_at',
                'documents_status',
                'documents_reviewed_at',
                'documents_reviewed_by',
                'documents_rejection_reason',
            ])
            ->dontSubmitEmptyLogs();
    }
}
