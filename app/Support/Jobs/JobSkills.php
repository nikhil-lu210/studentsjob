<?php

namespace App\Support\Jobs;

use App\Models\JobListing;
use App\Models\JobListingSkill;
use App\Models\Skill;
use App\Models\StudentProfile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class JobSkills
{
    public const MAX = 8;

    public const REQUIRED = 'required';

    public const PREFERRED = 'preferred';

    /**
     * @return Collection<int, Skill>
     */
    public static function catalogue(): Collection
    {
        return Skill::query()
            ->where('active', true)
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    /**
     * @return array<string, mixed>
     */
    public static function rules(): array
    {
        return [
            'skills' => ['nullable', 'array', 'max:'.self::MAX],
            'skills.*.skill_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists(Skill::class, 'id')->where(fn ($query) => $query->where('active', true)),
            ],
            'skills.*.importance' => ['required', 'string', Rule::in([self::REQUIRED, self::PREFERRED])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function messages(): array
    {
        return [
            'skills.max' => __('A job can list at most :max skills.', ['max' => self::MAX]),
            'skills.*.skill_id.exists' => __('Choose a skill from the shared list.'),
            'skills.*.skill_id.distinct' => __('Each skill can be listed only once.'),
            'skills.*.importance.in' => __('Mark each skill as required or preferred.'),
        ];
    }

    /**
     * @param  array<string, mixed>  $input
     * @return list<array{skill_id: int|null, importance: string}>|null
     */
    public static function fromInput(array $input): ?array
    {
        if (! array_key_exists('skills', $input)) {
            return null;
        }

        $rows = [];

        foreach (is_array($input['skills'] ?? null) ? $input['skills'] : [] as $row) {
            if (! is_array($row)) {
                continue;
            }

            $skillId = $row['skill_id'] ?? null;

            $rows[] = [
                'skill_id' => $skillId === null || $skillId === '' ? null : (int) $skillId,
                'importance' => (string) ($row['importance'] ?? ''),
            ];
        }

        return $rows;
    }

    /**
     * @param  list<array{skill_id: int|null, importance: string}>|null  $incoming
     */
    public static function assertUnchangedIfApplied(?JobListing $listing, ?array $incoming): void
    {
        if ($listing === null || ! $listing->exists || $incoming === null || ! $listing->hasApplications()) {
            return;
        }

        if (self::signature($listing) === self::signatureFromRows($incoming)) {
            return;
        }

        throw ValidationException::withMessages([
            'skills' => __('This listing already has applications. Skills cannot change — close it and post a new listing instead.'),
        ]);
    }

    /**
     * @param  list<array{skill_id: int|null, importance: string}>|null  $incoming
     */
    public static function syncIfPresent(JobListing $listing, ?array $incoming): void
    {
        if ($incoming === null) {
            return;
        }

        $listing->skills()->delete();

        foreach ($incoming as $row) {
            if ($row['skill_id'] === null) {
                continue;
            }

            $listing->skills()->create([
                'skill_id' => $row['skill_id'],
                'importance' => $row['importance'],
            ]);
        }
    }

    /**
     * @return list<int>
     */
    public static function studentSkillIds(?StudentProfile $profile): array
    {
        if ($profile === null) {
            return [];
        }

        $profile->loadMissing('skills');
        $catalogue = Skill::query()->get(['id', 'name']);
        $ids = [];

        foreach ($profile->skills as $row) {
            if (($row->type ?? 'skill') !== 'skill') {
                continue;
            }

            if ($row->skill_id !== null) {
                $ids[] = (int) $row->skill_id;

                continue;
            }

            $name = mb_strtolower(trim((string) $row->name));
            $match = $catalogue->first(
                fn (Skill $skill): bool => mb_strtolower($skill->name) === $name,
            );

            if ($match !== null) {
                $ids[] = (int) $match->id;
            }
        }

        return array_values(array_unique($ids));
    }

    /**
     * @return list<string>
     */
    public static function missingRequiredNames(StudentProfile $profile, JobListing $listing): array
    {
        $listing->loadMissing(['skills.skill']);
        $owned = self::studentSkillIds($profile);
        $missing = [];

        foreach ($listing->skills as $row) {
            if (! $row->isRequired()) {
                continue;
            }

            if (! in_array((int) $row->skill_id, $owned, true)) {
                $missing[] = $row->skill?->name ?? __('a required skill');
            }
        }

        return array_values(array_unique($missing));
    }

    /**
     * @param  Builder<JobListing>  $query
     * @return Builder<JobListing>
     */
    public static function rankByPreferred(Builder $query, ?StudentProfile $profile): Builder
    {
        $ids = self::studentSkillIds($profile);

        if ($ids !== []) {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $query->orderByRaw(
                '(select count(*) from job_listing_skills where job_listing_skills.job_listing_id = job_listings.id and job_listing_skills.importance = ? and job_listing_skills.skill_id in ('.$placeholders.')) desc',
                array_merge([self::PREFERRED], $ids),
            );
        }

        JobPreferences::rank($query, $profile);

        return $query->orderByDesc('published_at');
    }

    /**
     * @return list<string>
     */
    protected static function signature(JobListing $listing): array
    {
        $listing->loadMissing('skills');

        return self::signatureFromRows(
            $listing->skills
                ->map(fn (JobListingSkill $row): array => [
                    'skill_id' => (int) $row->skill_id,
                    'importance' => (string) $row->importance,
                ])
                ->all(),
        );
    }

    /**
     * @param  list<array{skill_id: int|null, importance: string}>  $rows
     * @return list<string>
     */
    protected static function signatureFromRows(array $rows): array
    {
        $signature = array_map(
            fn (array $row): string => $row['skill_id'].':'.$row['importance'],
            $rows,
        );
        sort($signature);

        return array_values($signature);
    }
}
