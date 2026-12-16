@props(['profile'])

@php
    use App\Enums\DocumentsStatus;
    use App\Support\Student\StudentCanApply;
@endphp

@if (
    $profile?->profile_completed_at !== null
    && ($profile->documents_status ?? null) !== DocumentsStatus::Approved
)
    <x-ui.card class="border-hairline bg-subtle/40">
        <p class="text-sm text-ink leading-relaxed">
            {{ StudentCanApply::APPLY_BLOCKED_MESSAGE }}
        </p>
    </x-ui.card>
@endif