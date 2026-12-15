@props(['listing', 'audience' => 'student'])

@if ($listing->isFilled())
    <section {{ $attributes->class('rounded-2xl border border-hairline bg-paper px-5 py-4 text-sm shadow-card') }}>
        <p class="font-semibold text-ink">{{ __('This role is full') }}</p>
        <p class="mt-1 text-muted">
            {{ __(':hired of :places people have accepted, so no places are left.', [
                'hired' => $listing->hiredCount(),
                'places' => $listing->positions_to_fill,
            ]) }}
        </p>
        <ul class="mt-3 space-y-1.5 text-ink">
            @if ($audience === 'employer')
                <li>{{ __('Students can open this page and read that it is full.') }}</li>
                <li>{{ __('You can review people who already applied, and you can turn an application down.') }}</li>
                <li>{{ __('You cannot send another offer until a place opens.') }}</li>
            @elseif ($audience === 'institute')
                <li>{{ __('Students can open this page. They cannot apply.') }}</li>
                <li>{{ __('Someone who already has an offer cannot accept it.') }}</li>
                <li>{{ __('The employer cannot send another offer until a place opens.') }}</li>
            @else
                <li>{{ __('You can read this role.') }}</li>
                <li>{{ __('You cannot apply.') }}</li>
                <li>{{ __('If you already have an offer, you cannot accept it. You can decline it.') }}</li>
                <li>{{ __('If you are already hired, your place stays.') }}</li>
            @endif
        </ul>
    </section>
@endif
