<?php

namespace App\Livewire\Student;

use App\Livewire\Concerns\InteractsWithPortal;
use App\Support\Jobs\JobRecommendationScorer;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Recommendations extends Component
{
    use InteractsWithPortal;

    public function render(JobRecommendationScorer $scorer)
    {
        $user = Auth::user();
        $result = $user === null
            ? [
                'recommended' => collect(),
                'excluded' => collect(),
                'skills_weight' => $scorer->skillsWeight(),
                'preferences_weight' => $scorer->preferencesWeight(),
            ]
            : $scorer->forUser($user);

        return $this->portalView(
            'livewire.student.recommendations',
            'recommendations',
            'Jobs',
            'Recommendations',
            [
                'recommended' => $result['recommended'],
                'excluded' => $result['excluded'],
                'skillsPercent' => (int) round($result['skills_weight'] * 100),
                'preferencesPercent' => (int) round($result['preferences_weight'] * 100),
                'studentProfile' => $user?->studentProfile,
            ],
            'Student Portal',
        );
    }
}
