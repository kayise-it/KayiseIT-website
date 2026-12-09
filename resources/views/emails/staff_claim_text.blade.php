Hello {{ $employee->first_name }},

Your KAYISE IT staff profile is ready. Choose a password to claim it, then sign in with your work email.

Work email: {{ $employee->email }}
@if($employee->job_title)
Role: {{ $employee->job_title }}
@endif

Claim your profile:
{{ $claimUrl }}

This link works once. If you did not expect it, you can ignore this email.

KAYISE IT
https://kayiseit.com
