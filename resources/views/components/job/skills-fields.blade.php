@props([
    'requiredSkillIds' => [],
    'preferredSkillIds' => [],
    'catalogueSkills' => collect(),
    'locked' => false,
])

@php
    $options = $catalogueSkills->map(fn ($skill) => ['value' => $skill->id, 'label' => $skill->name])->values()->all();
    $requiredNames = $catalogueSkills->whereIn('id', collect($requiredSkillIds)->map(fn ($id) => (int) $id)->all())->pluck('name');
    $preferredNames = $catalogueSkills->whereIn('id', collect($preferredSkillIds)->map(fn ($id) => (int) $id)->all())->pluck('name');
@endphp

<div class="space-y-4">
    <div>
        <x-form.label>{{ __('Skills') }}</x-form.label>
        <p class="mt-1 text-xs text-muted">{{ __('Choose from the shared skills list. Required skills block a student who does not have them. Preferred skills only change the order of jobs. A job can list at most :max skills.', ['max' => \App\Support\Jobs\JobSkills::MAX]) }}</p>
        @if ($locked)
            <p class="mt-1 text-xs text-ink">{{ __('This listing already has applications, so its skills cannot change.') }}</p>
        @endif
    </div>

    @if ($locked)
        <div class="space-y-3">
            <div>
                <p class="font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('Required skills') }}</p>
                <div class="mt-2 flex flex-wrap gap-2">
                    @forelse ($requiredNames as $name)
                        <x-ui.badge tone="ink">{{ $name }}</x-ui.badge>
                    @empty
                        <p class="text-xs text-muted">{{ __('No required skills.') }}</p>
                    @endforelse
                </div>
            </div>
            <div>
                <p class="font-mono text-[11px] uppercase tracking-wider text-muted">{{ __('Preferred skills') }}</p>
                <div class="mt-2 flex flex-wrap gap-2">
                    @forelse ($preferredNames as $name)
                        <x-ui.badge tone="subtle">{{ $name }}</x-ui.badge>
                    @empty
                        <p class="text-xs text-muted">{{ __('No preferred skills.') }}</p>
                    @endforelse
                </div>
            </div>
        </div>
    @else
        <x-form.field>
            <x-form.label>{{ __('Required skills') }}</x-form.label>
            <x-form.select2-multiple
                model="requiredSkillIds"
                :value="$requiredSkillIds"
                :placeholder="__('Search and choose required skills')"
                :options="$options"
            />
            <x-form.error name="requiredSkillIds" />
        </x-form.field>
        <x-form.field>
            <x-form.label>{{ __('Preferred skills') }}</x-form.label>
            <x-form.select2-multiple
                model="preferredSkillIds"
                :value="$preferredSkillIds"
                :placeholder="__('Search and choose preferred skills')"
                :options="$options"
            />
            <x-form.error name="preferredSkillIds" />
        </x-form.field>
    @endif

    <x-form.error name="skills" />
    <x-form.error name="skills.0.skill_id" />
</div>
