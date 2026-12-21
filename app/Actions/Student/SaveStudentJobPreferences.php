<?php

namespace App\Actions\Student;

use App\Enums\EmploymentType;
use App\Models\Sector;
use App\Models\StudentProfile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SaveStudentJobPreferences
{
    /**
     * @param  list<int|string>  $sectorIds
     * @param  list<int|string>  $employmentTypes
     */
    public function handle(StudentProfile $profile, array $sectorIds, array $employmentTypes): void
    {
        $this->validate($sectorIds, $employmentTypes);

        $normalizedSectors = $this->normalizedSectorIds($sectorIds);
        $normalizedTypes = $this->normalizedEmploymentTypes($employmentTypes);

        DB::transaction(function () use ($profile, $normalizedSectors, $normalizedTypes): void {
            $profile->preferredSectors()->sync($normalizedSectors);

            $profile->preferredEmploymentTypes()->delete();

            foreach ($normalizedTypes as $type) {
                $profile->preferredEmploymentTypes()->create([
                    'employment_type' => $type,
                ]);
            }
        });
    }

    /**
     * @param  list<int|string>  $sectorIds
     * @param  list<int|string>  $employmentTypes
     */
    public function validate(array $sectorIds, array $employmentTypes): void
    {
        $validator = Validator::make(
            [
                'preferredSectorIds' => $this->normalizedSectorIds($sectorIds),
                'preferredEmploymentTypes' => $this->normalizedEmploymentTypes($employmentTypes),
            ],
            [
                'preferredSectorIds' => ['array'],
                'preferredSectorIds.*' => [
                    'integer',
                    'distinct',
                    Rule::exists(Sector::class, 'id')->where(fn ($query) => $query->where('is_active', true)),
                ],
                'preferredEmploymentTypes' => ['array'],
                'preferredEmploymentTypes.*' => [
                    'string',
                    'distinct',
                    Rule::in(array_column(EmploymentType::cases(), 'value')),
                ],
            ],
            [
                'preferredSectorIds.*.exists' => __('Choose a job category from the shared list.'),
                'preferredSectorIds.*.distinct' => __('Each job category can be chosen only once.'),
                'preferredEmploymentTypes.*.in' => __('Choose a job type from the shared list.'),
                'preferredEmploymentTypes.*.distinct' => __('Each job type can be chosen only once.'),
            ],
        );

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }

    /**
     * @return array{preferredSectorIds: list<int>, preferredEmploymentTypes: list<string>}
     */
    public function selectionFromProfile(StudentProfile $profile): array
    {
        $profile->loadMissing(['preferredSectors', 'preferredEmploymentTypes']);

        return [
            'preferredSectorIds' => $profile->preferredSectors
                ->pluck('id')
                ->map(fn ($id): int => (int) $id)
                ->values()
                ->all(),
            'preferredEmploymentTypes' => $profile->preferredEmploymentTypes
                ->map(fn ($row): string => $row->employment_type instanceof EmploymentType
                    ? $row->employment_type->value
                    : (string) $row->employment_type)
                ->values()
                ->all(),
        ];
    }

    /**
     * @return Collection<int, Sector>
     */
    public function catalogueSectors(): Collection
    {
        return Sector::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public function employmentTypeOptions(): array
    {
        return array_map(
            fn (EmploymentType $type): array => [
                'value' => $type->value,
                'label' => $type->label(),
            ],
            EmploymentType::cases(),
        );
    }

    /**
     * @param  list<int|string>  $sectorIds
     * @return list<int>
     */
    protected function normalizedSectorIds(array $sectorIds): array
    {
        $ids = [];

        foreach ($sectorIds as $id) {
            if ($id === null || $id === '') {
                continue;
            }

            $ids[] = (int) $id;
        }

        return array_values($ids);
    }

    /**
     * @param  list<int|string>  $employmentTypes
     * @return list<string>
     */
    protected function normalizedEmploymentTypes(array $employmentTypes): array
    {
        $types = [];

        foreach ($employmentTypes as $type) {
            $value = trim((string) $type);

            if ($value === '') {
                continue;
            }

            $types[] = $value;
        }

        return array_values($types);
    }
}
