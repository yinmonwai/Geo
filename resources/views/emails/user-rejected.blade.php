@component('mail::message')
# Your Account Has Been Rejected

Dear {{ $user->name }},

We are sorry to inform you that your account has been rejected.

{{ $message }}

Thank you for your understanding.

Sincerely,
The YRIC Team
@endcomponent
