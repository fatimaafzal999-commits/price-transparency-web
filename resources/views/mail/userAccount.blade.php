@component('mail::message')
# New Account

Hi {{ $user->first_name .' '. $user->last_name }}, Your account has been created. Your computer generated password is <code>{{ $password ?? '' }}</code>

Please, click the button below to login in Cloud Medix Account

@component('mail::button', ['url' => URL::to('/login')])
Login
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
