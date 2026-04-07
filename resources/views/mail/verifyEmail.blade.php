@component('mail::message')
# Email Verification

Hello, {{ $user->first_name . ' '  . $user->last_name}}

Your account has been created on {{ config('app.name') }}. Please, click on the button below to confirm your Email.

If You haven't create this account you can safely ignore this email.

@component('mail::button', ['url' => URL::to('/verify-email', $user->confirmation_code)])
Verify Email
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
