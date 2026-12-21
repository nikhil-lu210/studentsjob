<?php

namespace App\Models;

use App\Support\Jobs\JobSkills;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobListingSkill extends Model
{
    protected $fillable = [
        'job_listing_id',
        'skill_id',
        'importance',
    ];

    public function jobListing(): BelongsTo
    {
        return $this->belongsTo(JobListing::class);
    }

    public function skill(): BelongsTo
    {
        return $this->belongsTo(Skill::class);
    }

    public function isRequired(): bool
    {
        return $this->importance === JobSkills::REQUIRED;
    }

    public function importanceLabel(): string
    {
        return $this->isRequired() ? __('Required') : __('Preferred');
    }
}
