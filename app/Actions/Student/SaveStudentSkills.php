<?php

namespace App\Actions\Student;

use App\Models\Skill;
use App\Models\StudentProfile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SaveStudentSkills
{
    /**
     * @param  list<array<string, mixed>>  $skills
     */
    public function handle(StudentProfile $profile, array $skills): void
    {
        $this->validate($skills);

        DB::transaction(function () use ($profile, $skills): void {
            $profile->skills()->delete();

            foreach ($this->normalizedRows($skills) as $row) {
                $profile->skills()->create($row);
            }
        });
    }

    /**
     * @param  list<int|string>  $skillIds
     * @param  list<int|string>  $otherExperiences
     */
    public function handleSelection(StudentProfile $profile, array $skillIds, array $otherExperiences = []): void
    {
        $this->validateSelection($skillIds, $otherExperiences);
        $this->handle($profile, $this->rowsFromSelection($skillIds, $otherExperiences));
    }

    /**
     * @param  list<int|string>  $skillIds
     * @param  list<int|string>  $otherExperiences
     */
    public function persistDraftSelection(StudentProfile $profile, array $skillIds, array $otherExperiences = []): void
    {
        DB::transaction(function () use ($profile, $skillIds, $otherExperiences): void {
            $profile->skills()->delete();

            foreach ($this->normalizedRows($this->rowsFromSelection($skillIds, $otherExperiences)) as $row) {
                $profile->skills()->create($row);
            }
        });
    }

    /**
     * @return array{selectedSkillIds: list<int>, otherExperiences: list<string>}
     */
    public function selectionFromProfile(StudentProfile $profile): array
    {
        $selectedSkillIds = [];
        $otherExperiences = [];

        foreach ($this->hydrate($profile) as $row) {
            if (($row['type'] ?? 'skill') === 'other_experience') {
                $name = trim((string) ($row['name'] ?? ''));
                if ($name !== '') {
                    $otherExperiences[] = $name;
                }

                continue;
            }

            if ($row['skill_id'] !== null) {
                $selectedSkillIds[] = (int) $row['skill_id'];
            }
        }

        return [
            'selectedSkillIds' => array_values(array_unique($selectedSkillIds)),
            'otherExperiences' => array_values(array_unique($otherExperiences)),
        ];
    }

    /**
     * @param  list<int|string>  $skillIds
     * @param  list<int|string>  $otherExperiences
     * @return list<array{name: string, type: string, skill_id: int|null}>
     */
    public function rowsFromSelection(array $skillIds, array $otherExperiences = []): array
    {
        $rows = [];

        foreach ($skillIds as $skillId) {
            $rows[] = [
                'name' => '',
                'type' => 'skill',
                'skill_id' => $skillId,
            ];
        }

        foreach ($otherExperiences as $name) {
            $name = trim((string) $name);
            if ($name === '') {
                continue;
            }

            $rows[] = [
                'name' => $name,
                'type' => 'other_experience',
                'skill_id' => null,
            ];
        }

        return $rows;
    }

    /**
     * @param  list<int|string>  $skillIds
     * @param  list<int|string>  $otherExperiences
     */
    public function validateSelection(array $skillIds, array $otherExperiences = []): void
    {
        $otherExperiences = array_values(array_filter(
            array_map(fn ($name): string => trim((string) $name), $otherExperiences),
            fn (string $name): bool => $name !== '',
        ));

        $validator = Validator::make(
            [
                'selectedSkillIds' => $skillIds,
                'otherExperiences' => $otherExperiences,
            ],
            [
                'selectedSkillIds' => ['array'],
                'selectedSkillIds.*' => [
                    'required',
                    'integer',
                    Rule::exists(Skill::class, 'id')->where(fn ($query) => $query->where('active', true)),
                ],
                'otherExperiences' => ['array'],
                'otherExperiences.*' => ['required', 'string', 'max:255'],
            ],
            [
                'selectedSkillIds.*.integer' => __('Choose a skill from the shared list.'),
                'selectedSkillIds.*.exists' => __('Choose a skill from the shared list.'),
                'selectedSkillIds.*.required' => __('Choose a skill from the shared list.'),
            ],
        );

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        if ($skillIds === [] && $otherExperiences === []) {
            throw ValidationException::withMessages([
                'selectedSkillIds' => __('Choose at least one skill from the shared list.'),
            ]);
        }

        $normalized = array_map(fn ($id): int => (int) $id, $skillIds);

        if (count($normalized) !== count(array_unique($normalized))) {
            throw ValidationException::withMessages([
                'selectedSkillIds' => __('Each skill can be listed only once.'),
            ]);
        }
    }

    /**
     * @return list<array{name: string, type: string, skill_id: int|null}>
     */
    public function hydrate(StudentProfile $profile): array
    {
        return $profile->skills()
            ->orderBy('id')
            ->get()
            ->map(function ($row): array {
                $skillId = $row->skill_id;

                if ($skillId === null && ($row->type ?? 'skill') === 'skill') {
                    $skillId = Skill::query()
                        ->where('active', true)
                        ->whereRaw('lower(name) = ?', [mb_strtolower((string) $row->name)])
                        ->value('id');
                }

                return [
                    'name' => (string) $row->name,
                    'type' => (string) ($row->type ?: 'skill'),
                    'skill_id' => $skillId !== null ? (int) $skillId : null,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return array{name: string, type: string, skill_id: null}
     */
    public function blank(): array
    {
        return [
            'name' => '',
            'type' => 'skill',
            'skill_id' => null,
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $skills
     */
    public function validate(array $skills): void
    {
        $validator = Validator::make(
            ['skills' => $skills],
            $this->rules($skills),
            $this->messages(),
        );

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $this->assertUniqueCatalogueSkills($skills);
    }

    /**
     * @param  list<array<string, mixed>>  $skills
     * @return array<string, mixed>
     */
    public function rules(array $skills): array
    {
        $rules = [
            'skills' => ['required', 'array', 'min:1'],
            'skills.*.type' => ['required', Rule::in(['skill', 'other_experience'])],
        ];

        foreach ($skills as $index => $row) {
            if (($row['type'] ?? 'skill') === 'other_experience') {
                $rules['skills.'.$index.'.name'] = ['required', 'string', 'max:255'];

                continue;
            }

            $rules['skills.'.$index.'.skill_id'] = [
                'required',
                'integer',
                Rule::exists(Skill::class, 'id')->where(fn ($query) => $query->where('active', true)),
            ];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'skills.*.skill_id.required' => __('Choose a skill from the shared list.'),
            'skills.*.skill_id.exists' => __('Choose a skill from the shared list.'),
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $skills
     */
    protected function assertUniqueCatalogueSkills(array $skills): void
    {
        $seen = [];

        foreach ($skills as $index => $row) {
            if (($row['type'] ?? 'skill') !== 'skill') {
                continue;
            }

            $skillId = (int) ($row['skill_id'] ?? 0);
            if ($skillId === 0) {
                continue;
            }

            if (isset($seen[$skillId])) {
                throw ValidationException::withMessages([
                    'skills.'.$index.'.skill_id' => __('Each skill can be listed only once.'),
                ]);
            }

            $seen[$skillId] = true;
        }
    }

    /**
     * @param  list<array<string, mixed>>  $skills
     * @return list<array{name: string, type: string, skill_id: int|null}>
     */
    protected function normalizedRows(array $skills): array
    {
        $rows = [];

        foreach ($skills as $row) {
            $normalized = $this->normalizedRow($row);

            if ($normalized !== null) {
                $rows[] = $normalized;
            }
        }

        return $rows;
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array{name: string, type: string, skill_id: int|null}|null
     */
    protected function normalizedRow(array $row): ?array
    {
        $type = ($row['type'] ?? 'skill') === 'other_experience' ? 'other_experience' : 'skill';

        if ($type === 'other_experience') {
            $name = trim((string) ($row['name'] ?? ''));

            return $name === '' ? null : [
                'name' => $name,
                'type' => $type,
                'skill_id' => null,
            ];
        }

        $skillId = (int) ($row['skill_id'] ?? 0);
        $skill = $skillId > 0
            ? Skill::query()->where('active', true)->find($skillId)
            : null;

        if ($skill === null) {
            $name = trim((string) ($row['name'] ?? ''));
            if ($name === '') {
                return null;
            }

            $skill = Skill::query()
                ->where('active', true)
                ->whereRaw('lower(name) = ?', [mb_strtolower($name)])
                ->first();
        }

        if ($skill === null) {
            return null;
        }

        return [
            'name' => $skill->name,
            'type' => 'skill',
            'skill_id' => $skill->id,
        ];
    }
}
