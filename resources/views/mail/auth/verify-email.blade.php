<x-mail::message>
# {{ __('Welcome to StudentsJob') }}

{{ __('Hello :name,', ['name' => $user->name]) }}

{{ __('Please verify your email address to begin your student profile onboarding.') }}

<x-mail::button :url="$url">
{{ __('Verify email address') }}
</x-mail::button>

{{ __('If the button does not work, copy and paste this URL into your browser:') }}

{{ $url }}

{{ __('Thanks,') }}<br>
{{ config('app.name') }}
</x-mail::message>