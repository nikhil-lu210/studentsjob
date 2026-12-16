<?php

namespace App\Models;

use App\Enums\EmployerInstitutionStatus;
use Database\Factories\EmployerInstitutionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployerInstitution extends Model
{
    /** @use HasFactory<EmployerInstitutionFactory> */
    use HasFactory;

    protected $table = 'employer_institution';

    protected $fillable = [
        'employer_id',
        'institution_id',
        'status',
        'rejection_reason',
        'responded_at',
        'responded_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => EmployerInstitutionStatus::class,
            'responded_at' => 'datetime',
        ];
    }

    public function employer(): BelongsTo
    {
        return $this->belongsTo(Employer::class);
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function responder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responded_by');
    }
}
