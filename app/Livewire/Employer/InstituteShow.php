<?php

namespace App\Livewire\Employer;

use App\Enums\EmployerInstitutionStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\Employer;
use App\Models\Institution;
use App\Models\JobApplication;
use App\Models\StudentProfile;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class InstituteShow extends Component
{
    use InteractsWithPortal;

    public Institution $institution;

    public function mount(Institution $institution): void
    {
        $employer = Auth::user()?->employer;

        abort_unless($employer && $this->mayView($employer, $institution), 404);

        $this->institution = $institution;
    }

    public function render()
    {
        $employer = Auth::user()?->employer;
        $partnership = $employer?->collaborations()
            ->where('institution_id', $this->institution->id)
            ->first();

        $applicants = $employer
            ? StudentProfile::query()->appliedToEmployer($employer->id)->forInstitution($this->institution->id)->count()
            : 0;

        return $this->portalView(
            'livewire.employer.institute-show',
            'institutes',
            'Institutes',
            $this->institution->name,
            [
                'institution' => $this->institution,
                'partnership' => $partnership,
                'partnershipLabel' => $partnership
                    ? ucfirst($partnership->status instanceof EmployerInstitutionStatus ? $partnership->status->value : (string) $partnership->status)
                    : null,
                'applicants' => $applicants,
            ],
            'Employer Portal',
        );
    }

    protected function mayView(Employer $employer, Institution $institution): bool
    {
        $partner = $employer->collaborations()
            ->where('institution_id', $institution->id)
            ->where('status', EmployerInstitutionStatus::Accepted)
            ->exists();

        if ($partner) {
            return true;
        }

        return JobApplication::query()
            ->whereHas('jobListing', fn ($listing) => $listing->where('employer_id', $employer->id))
            ->whereHas('studentProfile', fn ($profile) => $profile->forInstitution($institution->id))
            ->exists();
    }
}
