<?php

namespace App\Livewire\Institute;

use App\Enums\EmployerInstitutionStatus;
use App\Livewire\Concerns\BelongsToInstitution;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\JobListing;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class VacancyShow extends Component
{
    use BelongsToInstitution;
    use InteractsWithPortal;

    public JobListing $listing;

    public string $hash = '';

    public function mount(string $hash, JobIdEncoder $encoder): void
    {
        $this->institutionId();
        $id = $encoder->decode($hash);

        if ($id === null) {
            abort(404);
        }

        $institutionId = (int) Auth::user()->institution_id;

        $listing = JobListing::query()
            ->with(['employer', 'sector', 'postedByInstitution'])
            ->whereHas('employer.collaborations', function ($q) use ($institutionId): void {
                $q->where('institution_id', $institutionId)
                    ->where('status', EmployerInstitutionStatus::Accepted);
            })
            ->findOrFail($id);

        Gate::authorize('view', $listing);

        $this->listing = $listing;
        $this->hash = $hash;
    }

    public function render()
    {
        $canEdit = Gate::allows('update', $this->listing);

        return $this->portalView(
            'livewire.institute.vacancy-show',
            'vacancies',
            'Vacancies',
            'View listing',
            [
                'canEdit' => $canEdit,
            ],
            'Career Office',
        );
    }
}
