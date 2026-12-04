@extends('emails.hr._layout')
@section('title', 'Contract declined')
@section('body')
<p style="margin:0 0 16px 0;color:#263a57;font-size:16px;">Hello {{ $employee->first_name }},</p>
<p style="margin:0 0 12px 0;">This confirms that you declined contract {{ $contract->reference }} on {{ $contract->responded_at->timezone(config('app.timezone'))->format('j F Y \a\t H:i') }}.</p>
@include('emails.hr._summary')
<p style="margin:0;">Thank you for letting us know. If you declined by mistake, please contact {{ config('company.name') }} as soon as possible.</p>
@endsection
