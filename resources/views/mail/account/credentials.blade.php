<x-mail::message>
# {{ __('Your account is ready') }}

{{ __('Hello :name,', ['name' => $user->name]) }}

@if ($detail)
{{ __('A :account account has been created for you at :detail.', ['account' => $accountLabel, 'detail' => $detail]) }}
@else
{{ __('A :account account has been created for you on :app.', ['account' => $accountLabel, 'detail' => config('app.name'), 'app' => config('app.name')]) }}
@endif

{{ __('Use these details to sign in. Change the password after your first visit, and do not forward this email.') }}

<x-mail::panel>
**{{ __('Email') }}**
{{ $user->email }}

**{{ __('Temporary password') }}**
{{ $temporaryPassword }}
</x-mail::panel>

<x-mail::button :url="$loginUrl">
{{ __('Sign in') }}
</x-mail::button>

{{ __('If the button does not work, copy this address into your browser:') }}

{{ $loginUrl }}

{{ __('Thanks,') }}<br>
{{ config('app.name') }}
</x-mail::message>
