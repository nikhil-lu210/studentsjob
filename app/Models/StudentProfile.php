<?php

namespace App\Models;

use App\Enums\DocumentsStatus;
use App\Enums\IntakeSeason;
use App\Enums\StudentStatus;
use App\Services\Identifiers\IdentifierHasher;
use App\Services\Student\StudentDocumentRequirements;
use Database\Factories\StudentProfileFactory;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\ValidationException;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class StudentProfile extends Model
{
    public const IDENTIFIER_UNIQUENESS_MESSAGE = 'These details could not be used. Please contact Career Services.';

    public const STUDENT_ID_UNIQUENESS_MESSAGE = 'This student ID is already in use. Please check the number or contact Career Services.';

    /** @use HasFactory<StudentProfileFactory> */
    use HasFactory;

    use LogsActivity;

    protected $fillable = [
        'user_id',
        'institution_id',
        'degree_type_id',
        'program_id',
        'intake_id',
        'intake_season',
        'start_year',
        'academic_session_id',
        'student_status',
        'is_first_semester',
        'max_weekly_hours',
        'passport_no',
        'passport_no_hash',
        'residence_doc_no',
        'residence_doc_no_hash',
        'residence_doc_type',
        'student_id',
        'house_address',
        'passport_document_path',
        'residence_document_path',
        'cv_path',
        'certificate_path',
        'transcript_path',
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

    protected static function booted(): void
    {
        static::saving(function (StudentProfile $profile): void {
            $profile->assertIdentifierHashesAreUnique();
            $profile->reopenDocumentsIfIdentityChanged();
        });
    }

    protected function casts(): array
    {
        return [
            'student_status' => StudentStatus::class,
            'intake_season' => IntakeSeason::class,
            'start_year' => 'integer',
            'is_first_semester' => 'boolean',
            'max_weekly_hours' => 'integer',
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

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function degreeType(): BelongsTo
    {
        return $this->belongsTo(DegreeType::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function intake(): BelongsTo
    {
        return $this->belongsTo(Intake::class);
    }

    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class);
    }

    public function timetables(): HasMany
    {
        return $this->hasMany(StudentTimetable::class);
    }

    public function availabilityPeriods(): HasMany
    {
        return $this->hasMany(StudentAvailabilityPeriod::class);
    }

    public function scheduleExceptions(): HasMany
    {
        return $this->hasMany(ScheduleException::class);
    }

    public function jobApplications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    /**
     * @param  Builder<StudentProfile>  $query
     * @return Builder<StudentProfile>
     */
    public function scopeForInstitution(Builder $query, ?int $institutionId): Builder
    {
        if ($institutionId === null) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where(function (Builder $inner) use ($institutionId): void {
            $inner->where('institution_id', $institutionId)
                ->orWhereHas('user', fn (Builder $user) => $user->where('institution_id', $institutionId));
        });
    }

    /**
     * Students an employer may see: anyone who applied to one of that employer's jobs.
     *
     * @param  Builder<StudentProfile>  $query
     * @return Builder<StudentProfile>
     */
    public function scopeAppliedToEmployer(Builder $query, ?int $employerId): Builder
    {
        if ($employerId === null) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereHas('jobApplications.jobListing', fn (Builder $listing) => $listing->where('employer_id', $employerId));
    }

    public function documentsReviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'documents_reviewed_by');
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

    public function preferredSectors(): BelongsToMany
    {
        return $this->belongsToMany(Sector::class, 'student_preferred_sectors')
            ->withTimestamps();
    }

    public function preferredEmploymentTypes(): HasMany
    {
        return $this->hasMany(StudentPreferredEmploymentType::class);
    }

    public function documentPath(string $kind): ?string
    {
        return match ($kind) {
            'passport' => $this->passport_document_path,
            'residence' => $this->residence_document_path,
            'cv' => $this->cv_path,
            'certificate' => $this->certificate_path,
            'transcript' => $this->transcript_path,
            default => null,
        };
    }

    public function isComplete(): bool
    {
        return $this->profile_completed_at !== null;
    }

    public function meetsIdentityDocumentRequirements(): bool
    {
        return app(StudentDocumentRequirements::class)->profileMeetsIdentityRequirements($this);
    }

    /**
     * @return array<string, list<string>>
     */
    public static function identifierUniquenessErrors(
        ?string $passportNo,
        ?string $residenceDocNo,
        ?int $ignoreProfileId = null,
    ): array {
        $hasher = app(IdentifierHasher::class);
        $errors = [];

        if ($passportNo !== null && $passportNo !== '') {
            $hash = $hasher->hashRaw($passportNo);

            if (static::query()
                ->where('passport_no_hash', $hash)
                ->when($ignoreProfileId !== null, fn ($query) => $query->whereKeyNot($ignoreProfileId))
                ->exists()) {
                $errors['passport_no'] = [self::IDENTIFIER_UNIQUENESS_MESSAGE];
            }
        }

        if ($residenceDocNo !== null && $residenceDocNo !== '') {
            $hash = $hasher->hashRaw($residenceDocNo);

            if (static::query()
                ->where('residence_doc_no_hash', $hash)
                ->when($ignoreProfileId !== null, fn ($query) => $query->whereKeyNot($ignoreProfileId))
                ->exists()) {
                $errors['residence_doc_no'] = [self::IDENTIFIER_UNIQUENESS_MESSAGE];
            }
        }

        return $errors;
    }

    /**
     * @return array<string, list<string>>
     */
    public static function studentIdUniquenessErrors(?string $studentId, ?int $ignoreProfileId = null): array
    {
        if ($studentId === null || $studentId === '') {
            return [];
        }

        if (static::query()
            ->where('student_id', $studentId)
            ->when($ignoreProfileId !== null, fn ($query) => $query->whereKeyNot($ignoreProfileId))
            ->exists()) {
            return ['student_id' => [self::STUDENT_ID_UNIQUENESS_MESSAGE]];
        }

        return [];
    }

    protected function passportNo(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $this->decryptIdentifier($value),
            set: fn (?string $value) => $this->prepareIdentifierAttributes($value, 'passport_no', 'passport_no_hash'),
        );
    }

    protected function residenceDocNo(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $this->decryptIdentifier($value),
            set: fn (?string $value) => $this->prepareIdentifierAttributes($value, 'residence_doc_no', 'residence_doc_no_hash'),
        );
    }

    protected function decryptIdentifier(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        try {
            return Crypt::decryptString($value);
        } catch (DecryptException) {
            return null;
        }
    }

    /**
     * @return array<string, string|null>|string|null
     */
    protected function prepareIdentifierAttributes(?string $value, string $column, string $hashColumn): array|string|null
    {
        if ($value === null || $value === '') {
            return [
                $column => null,
                $hashColumn => null,
            ];
        }

        $hasher = app(IdentifierHasher::class);
        $normalized = $hasher->normalize($value);

        return [
            $column => Crypt::encryptString($normalized),
            $hashColumn => $hasher->hash($normalized),
        ];
    }

    protected function reopenDocumentsIfIdentityChanged(): void
    {
        if (! $this->isDirty([
            'passport_no_hash',
            'residence_doc_no_hash',
            'passport_document_path',
            'residence_document_path',
        ])) {
            return;
        }

        $status = $this->documents_status;

        if ($status === null) {
            return;
        }

        if ($status === DocumentsStatus::Approved) {
            $this->documents_status = DocumentsStatus::Pending;
            $this->documents_reviewed_at = null;
            $this->documents_reviewed_by = null;
            $this->documents_rejection_reason = null;

            return;
        }

        if ($status === DocumentsStatus::Rejected) {
            $this->documents_status = DocumentsStatus::Pending;
            $this->documents_rejection_reason = null;
        }
    }

    protected function assertIdentifierHashesAreUnique(): void
    {
        $errors = [];

        if ($this->isDirty('passport_no_hash') && $this->passport_no_hash !== null) {
            if (static::query()
                ->where('passport_no_hash', $this->passport_no_hash)
                ->when($this->exists, fn ($query) => $query->whereKeyNot($this->getKey()))
                ->exists()) {
                $errors['passport_no'] = [self::IDENTIFIER_UNIQUENESS_MESSAGE];
            }
        }

        if ($this->isDirty('residence_doc_no_hash') && $this->residence_doc_no_hash !== null) {
            if (static::query()
                ->where('residence_doc_no_hash', $this->residence_doc_no_hash)
                ->when($this->exists, fn ($query) => $query->whereKeyNot($this->getKey()))
                ->exists()) {
                $errors['residence_doc_no'] = [self::IDENTIFIER_UNIQUENESS_MESSAGE];
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'student_status',
                'residence_doc_type',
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
