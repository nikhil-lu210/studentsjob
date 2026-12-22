<?php

namespace App\Support\Jobs;

use App\Actions\Student\EvaluateListingCompliance;
use App\Enums\ComplianceDecisionContext;
use App\Enums\EmploymentType;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Support\Collection;

class JobRecommendationScorer
{
    public function __construct(
        protected EvaluateListingCompliance $evaluate,
        protected JobIdEncoder $encoder,
    ) {}

    /**
     * @return array{
     *     recommended: Collection<int, array<string, mixed>>,
     *     excluded: Collection<int, array<string, mixed>>,
     *     skills_weight: float,
     *     preferences_weight: float
     * }
     */
    public function forUser(User $user): array
    {
        $profile = $user->studentProfile;
        $recommended = collect();
        $excluded = collect();

        if ($profile === null) {
            return [
                'recommended' => $recommended,
                'excluded' => $excluded,
                'skills_weight' => $this->skillsWeight(),
                'preferences_weight' => $this->preferencesWeight(),
            ];
        }

        $listings = JobListing::query()
            ->openToStudents()
            ->visibleToStudentInstitution($user->campusId())
            ->with(['sector', 'skills.skill'])
            ->orderBy('id')
            ->get();

        $appliedListingIds = JobApplication::query()
            ->where('student_profile_id', $profile->id)
            ->pluck('job_listing_id')
            ->map(fn ($id): int => (int) $id)
            ->all();

        foreach ($listings as $listing) {
            $row = [
                'listing' => $listing,
                'hash' => $this->encoder->encode($listing->id),
                'reason' => '',
            ];

            if (! $listing->is_student_eligible) {
                $excluded->push(array_merge($row, [
                    'reason' => __('This role isn’t open for student applications right now.'),
                ]));

                continue;
            }

            if (in_array((int) $listing->id, $appliedListingIds, true)) {
                $excluded->push(array_merge($row, [
                    'reason' => __('You have already applied to this listing.'),
                ]));

                continue;
            }

            $result = $this->evaluate->handle(
                $user,
                $listing,
                ComplianceDecisionContext::View,
                persist: false,
            );

            $row['reason'] = $result->primaryReason();

            if (! $result->allowsApply()) {
                $excluded->push($row);

                continue;
            }

            $score = $this->score($profile, $listing);
            $recommended->push(array_merge($row, $score, [
                'reason' => $score['reason'],
                'published_at' => $listing->published_at,
                'listing_id' => $listing->id,
            ]));
        }

        return [
            'recommended' => $this->sortRecommended($recommended),
            'excluded' => $excluded->values(),
            'skills_weight' => $this->skillsWeight(),
            'preferences_weight' => $this->preferencesWeight(),
        ];
    }

    /**
     * @return array{
     *     skills_score: float,
     *     preferences_score: float,
     *     overall_score: float,
     *     matched_skills: int,
     *     job_skills: int,
     *     preferred_category: bool,
     *     preferred_type: bool,
     *     reason: string
     * }
     */
    public function score(StudentProfile $profile, JobListing $listing): array
    {
        $profile->loadMissing(['skills', 'preferredSectors', 'preferredEmploymentTypes']);
        $listing->loadMissing(['skills', 'sector']);

        $owned = JobSkills::studentSkillIds($profile);
        $jobSkillIds = $listing->skills
            ->pluck('skill_id')
            ->filter()
            ->map(fn ($id): int => (int) $id)
            ->unique()
            ->values();

        $jobSkills = $jobSkillIds->count();
        $matched = $jobSkillIds->filter(fn (int $id): bool => in_array($id, $owned, true))->count();
        $skillsScore = $jobSkills === 0 ? 0.0 : round(($matched / $jobSkills) * 100, 2);

        $preferredSectorIds = $profile->preferredSectors
            ->pluck('id')
            ->map(fn ($id): int => (int) $id)
            ->all();
        $preferredTypes = $profile->preferredEmploymentTypes
            ->map(fn ($row): string => $row->employment_type instanceof EmploymentType
                ? $row->employment_type->value
                : (string) $row->employment_type)
            ->filter()
            ->values()
            ->all();

        $dimensions = 0;
        $matchedDimensions = 0;
        $preferredCategory = false;
        $preferredType = false;

        if ($preferredSectorIds !== []) {
            $dimensions++;
            $preferredCategory = in_array((int) $listing->sector_id, $preferredSectorIds, true);
            if ($preferredCategory) {
                $matchedDimensions++;
            }
        }

        if ($preferredTypes !== []) {
            $dimensions++;
            $type = $listing->employment_type instanceof EmploymentType
                ? $listing->employment_type->value
                : (string) $listing->employment_type;
            $preferredType = in_array($type, $preferredTypes, true);
            if ($preferredType) {
                $matchedDimensions++;
            }
        }

        $preferencesScore = $dimensions === 0 ? 0.0 : round(($matchedDimensions / $dimensions) * 100, 2);
        $overall = round(
            ($skillsScore * $this->skillsWeight()) + ($preferencesScore * $this->preferencesWeight()),
            2,
        );

        return [
            'skills_score' => $skillsScore,
            'preferences_score' => $preferencesScore,
            'overall_score' => $overall,
            'matched_skills' => $matched,
            'job_skills' => $jobSkills,
            'preferred_category' => $preferredCategory,
            'preferred_type' => $preferredType,
            'reason' => $this->reason($listing, $matched, $jobSkills, $dimensions === 0, $preferredCategory, $preferredType),
        ];
    }

    public function skillsWeight(): float
    {
        return (float) config('recommendations.skills_weight', 0.60);
    }

    public function preferencesWeight(): float
    {
        return (float) config('recommendations.preferences_weight', 0.40);
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $rows
     * @return Collection<int, array<string, mixed>>
     */
    protected function sortRecommended(Collection $rows): Collection
    {
        return $rows
            ->sort(function (array $left, array $right): int {
                return [$right['overall_score'], $right['skills_score'], $right['preferences_score'], $this->publishedTimestamp($right), -$right['listing_id']]
                    <=> [$left['overall_score'], $left['skills_score'], $left['preferences_score'], $this->publishedTimestamp($left), -$left['listing_id']];
            })
            ->values();
    }

    /**
     * @param  array<string, mixed>  $row
     */
    protected function publishedTimestamp(array $row): int
    {
        $published = $row['published_at'] ?? null;

        return $published === null ? 0 : $published->getTimestamp();
    }

    protected function reason(
        JobListing $listing,
        int $matched,
        int $jobSkills,
        bool $noPreferences,
        bool $preferredCategory,
        bool $preferredType,
    ): string {
        $parts = [];
        $hasTimes = is_array($listing->work_days)
            && $listing->work_days !== []
            && filled($listing->work_starts_at)
            && filled($listing->work_ends_at);

        $parts[] = $hasTimes
            ? __('Schedule compatible.')
            : __('No stated work times to check.');

        $parts[] = $jobSkills === 0
            ? __('This job lists no skills.')
            : __(':matched/:total skills matched.', ['matched' => $matched, 'total' => $jobSkills]);

        if ($noPreferences) {
            $parts[] = __('No preferences set.');
        } else {
            if ($preferredCategory) {
                $parts[] = __('Preferred category.');
            }

            if ($preferredType) {
                $parts[] = __('Preferred job type.');
            }

            if (! $preferredCategory && ! $preferredType) {
                $parts[] = __('No preferred category or job type.');
            }
        }

        return implode(' ', $parts);
    }
}
