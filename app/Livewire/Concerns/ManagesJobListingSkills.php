<?php

namespace App\Livewire\Concerns;

use App\Models\JobListing;
use App\Support\Jobs\JobSkills;

trait ManagesJobListingSkills
{
    /** @var list<int|string> */
    public array $requiredSkillIds = [];

    /** @var list<int|string> */
    public array $preferredSkillIds = [];

    /**
     * @return list<array{skill_id: int, importance: string, name: string|null}>
     */
    public function skillPreviewRows(): array
    {
        $catalogue = JobSkills::catalogue()->keyBy('id');
        $rows = [];

        foreach ($this->requiredSkillIds as $skillId) {
            $id = (int) $skillId;
            $rows[] = [
                'skill_id' => $id,
                'importance' => JobSkills::REQUIRED,
                'name' => $catalogue->get($id)?->name,
            ];
        }

        foreach ($this->preferredSkillIds as $skillId) {
            $id = (int) $skillId;
            $rows[] = [
                'skill_id' => $id,
                'importance' => JobSkills::PREFERRED,
                'name' => $catalogue->get($id)?->name,
            ];
        }

        return $rows;
    }

    protected function fillSkillsFromListing(JobListing $listing): void
    {
        $listing->loadMissing('skills');

        $this->requiredSkillIds = $listing->skills
            ->filter(fn ($row): bool => $row->importance === JobSkills::REQUIRED)
            ->pluck('skill_id')
            ->map(fn ($id): int => (int) $id)
            ->values()
            ->all();

        $this->preferredSkillIds = $listing->skills
            ->filter(fn ($row): bool => $row->importance === JobSkills::PREFERRED)
            ->pluck('skill_id')
            ->map(fn ($id): int => (int) $id)
            ->values()
            ->all();
    }

    /**
     * @return list<array{skill_id: int|null, importance: string}>
     */
    protected function skillsPayload(): array
    {
        $rows = [];

        foreach ($this->requiredSkillIds as $skillId) {
            $rows[] = [
                'skill_id' => $skillId === null || $skillId === '' ? null : (int) $skillId,
                'importance' => JobSkills::REQUIRED,
            ];
        }

        foreach ($this->preferredSkillIds as $skillId) {
            $rows[] = [
                'skill_id' => $skillId === null || $skillId === '' ? null : (int) $skillId,
                'importance' => JobSkills::PREFERRED,
            ];
        }

        return $rows;
    }

    protected function jobSkillsAreLocked(): bool
    {
        if (! method_exists($this, 'currentListing')) {
            return false;
        }

        $listing = $this->currentListing();

        return $listing !== null && $listing->hasApplications();
    }
}
