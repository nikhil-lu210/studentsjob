<?php

namespace App\Support\Jobs;

use App\Actions\Student\EvaluateListingCompliance;
use App\Enums\ComplianceDecisionContext;
use App\Enums\DocumentsStatus;
use App\Models\JobApplication;
use App\Models\JobListing;
use Illuminate\Support\Collection;

class VacancyApplicantRanker
{
    public function __construct(
        protected EvaluateListingCompliance $evaluate,
        protected JobRecommendationScorer $scorer,
    ) {}

    /**
     * Rank the applicants of one vacancy with the same hard constraints and
     * the same score as the student recommendations page.
     *
     * Eligible applicants are ordered by overall score, then skills score,
     * then preferences score, then newer listing publish time, then lower
     * listing id. Applicants of one vacancy share that listing, so the final
     * key is the lower application id. Documents approval is a label only.
     * It never changes eligibility and it is not a tie-breaker.
     *
     * @param  Collection<int, JobApplication>  $applications
     * @return array{
     *     eligible: Collection<int, JobApplication>,
     *     ineligible: Collection<int, JobApplication>
     * }
     */
    public function rank(JobListing $listing, Collection $applications): array
    {
        $listing->loadMissing(['sector', 'skills.skill']);

        $eligible = collect();
        $ineligible = collect();

        foreach ($applications as $application) {
            $this->attachRanking($application, $listing);

            if ($application->getAttribute('ranking_eligible')) {
                $eligible->push($application);
            } else {
                $ineligible->push($application);
            }
        }

        return [
            'eligible' => $this->sortEligible($eligible),
            'ineligible' => $ineligible->sortBy('id')->values(),
        ];
    }

    protected function attachRanking(JobApplication $application, JobListing $listing): void
    {
        $profile = $application->studentProfile;
        $user = $profile?->user;
        $verified = $profile?->documents_status === DocumentsStatus::Approved;

        $application->setAttribute('documents_verified', $verified);
        $application->setAttribute(
            'documents_label',
            $verified ? __('Documents approved') : __('Documents not approved'),
        );

        if ($profile === null || $user === null) {
            $application->setAttribute('ranking_eligible', false);
            $application->setAttribute('ranking_score', null);
            $application->setAttribute('ranking_skills_score', null);
            $application->setAttribute('ranking_preferences_score', null);
            $application->setAttribute(
                'ranking_reason',
                __('This application has no student profile to check.'),
            );

            return;
        }

        $profile->loadMissing(['skills', 'preferredSectors', 'preferredEmploymentTypes', 'user']);
        $listing->setRelation('skills', $listing->skills);

        $result = $this->evaluate->handle(
            $user,
            $listing,
            ComplianceDecisionContext::View,
            persist: false,
            excludeApplicationId: $application->id,
        );

        if (! $result->allowsApply()) {
            $application->setAttribute('ranking_eligible', false);
            $application->setAttribute('ranking_score', null);
            $application->setAttribute('ranking_skills_score', null);
            $application->setAttribute('ranking_preferences_score', null);
            $application->setAttribute('ranking_reason', $result->primaryReason());

            return;
        }

        $score = $this->scorer->score($profile, $listing);

        $application->setAttribute('ranking_eligible', true);
        $application->setAttribute('ranking_score', $score['overall_score']);
        $application->setAttribute('ranking_skills_score', $score['skills_score']);
        $application->setAttribute('ranking_preferences_score', $score['preferences_score']);
        $application->setAttribute('ranking_reason', $score['reason']);
        $application->setAttribute('ranking_published_at', $listing->published_at);
        $application->setAttribute('ranking_listing_id', $listing->id);
    }

    /**
     * @param  Collection<int, JobApplication>  $applications
     * @return Collection<int, JobApplication>
     */
    protected function sortEligible(Collection $applications): Collection
    {
        return $applications
            ->sort(function (JobApplication $left, JobApplication $right): int {
                return [
                    (float) $right->getAttribute('ranking_score'),
                    (float) $right->getAttribute('ranking_skills_score'),
                    (float) $right->getAttribute('ranking_preferences_score'),
                    $this->publishedTimestamp($right),
                    -((int) $right->getAttribute('ranking_listing_id')),
                    -((int) $right->id),
                ] <=> [
                    (float) $left->getAttribute('ranking_score'),
                    (float) $left->getAttribute('ranking_skills_score'),
                    (float) $left->getAttribute('ranking_preferences_score'),
                    $this->publishedTimestamp($left),
                    -((int) $left->getAttribute('ranking_listing_id')),
                    -((int) $left->id),
                ];
            })
            ->values();
    }

    protected function publishedTimestamp(JobApplication $application): int
    {
        $published = $application->getAttribute('ranking_published_at');

        return $published === null ? 0 : $published->getTimestamp();
    }
}
