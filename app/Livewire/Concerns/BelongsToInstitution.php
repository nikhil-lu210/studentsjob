<?php

namespace App\Livewire\Concerns;

use App\Support\Institute\InstitutePortal;
use Illuminate\Support\Facades\Auth;

trait BelongsToInstitution
{
    protected function institutionId(): int
    {
        return InstitutePortal::requireInstitutionId(Auth::user());
    }
}
