<?php

namespace App\Livewire\Institute;

use App\Enums\EmployerInstitutionStatus;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class EmployerShow extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;

    public Employer $employer;

    public function mount(Employer $employer): void
    {
        $institutionId = (int) Auth::user()->institution_id;

        $partner = EmployerInstitution::query()
            ->where('employer_id', $employer->id)
            ->where('institution_id', $institutionId)
            ->exists();

        $postedHere = JobListing::query()
            ->where('employer_id', $employer->id)
            ->where('posted_by_institution_id', $institutionId)
            ->exists();

        $studentApplied = JobApplication::query()
            ->whereHas('studentProfile', fn ($profile) => $profile->where('institution_id', $institutionId))
            ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employer->id))
            ->exists();

        if (! $partner && ! $postedHere && ! $studentApplied) {
            abort(404);
        }

        $this->employer = $employer->load('user');
    }

    public function render(JobIdEncoder $encoder)
    {
        $institutionId = (int) Auth::user()->institution_id;

        $partnership = EmployerInstitution::query()
            ->where('employer_id', $this->employer->id)
            ->where('institution_id', $institutionId)
            ->first();

        $listings = JobListing::query()
            ->with('sector')
            ->withHiredCount()
            ->where('employer_id', $this->employer->id)
            ->where(function ($query) use ($institutionId): void {
                $query->where('posted_by_institution_id', $institutionId)
                    ->orWhereHas('employer.collaborations', function ($collab) use ($institutionId): void {
                        $collab->where('institution_id', $institutionId)
                            ->where('status', EmployerInstitutionStatus::Accepted);
                    })
                    ->orWhereHas('applications.studentProfile', function ($profile) use ($institutionId): void {
                        $profile->where('institution_id', $institutionId);
                    });
            })
            ->latest()
            ->limit(20)
            ->get();

        return $this->portalView(
            'livewire.institute.employer-show',
            'employers',
            'Employers',
            'Profile',
            [
                'partnership' => $partnership,
                'listings' => $listings,
                'encoder' => $encoder,
            ],
            'Career Office',
        );
    }
}
