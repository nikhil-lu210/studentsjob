<?php

namespace App\Livewire\Student;

use App\Actions\Student\AcceptOffer;
use App\Actions\Student\DeclineOffer;
use App\Enums\ApplicationStatus;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\JobApplication;
use App\Support\Jobs\JobIdEncoder;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Offers extends Component
{
    use InteractsWithPortal;

    public function accept(int $id, AcceptOffer $action): void
    {
        $application = JobApplication::query()->findOrFail($id);
        $action->handle(Auth::user(), $application);
        $this->toast(__('Offer accepted.'));
    }

    public function decline(int $id, DeclineOffer $action): void
    {
        $application = JobApplication::query()->findOrFail($id);
        $action->handle(Auth::user(), $application);
        $this->toast(__('Offer declined.'));
    }

    public function render()
    {
        $profile = Auth::user()?->studentProfile;
        $offers = JobApplication::query()
            ->with(['jobListing'])
            ->where('student_profile_id', $profile?->id ?? 0)
            ->where('status', ApplicationStatus::Offered)
            ->latest('offered_at')
            ->get();

        return $this->portalView(
            'livewire.student.offers',
            'offers',
            'Offers',
            'Open offers',
            [
                'offers' => $offers,
                'encoder' => app(JobIdEncoder::class),
            ],
            'Student Portal',
        );
    }
}
