@extends('emails.hr._layout')
@section('title', 'Contract offer lapsed')
@section('body')
<p style="margin:0 0 16px 0;color:#263a57;font-size:16px;">Hello {{ $employee->first_name }},</p>
<p style="margin:0 0 12px 0;">We didn't receive a response to contract {{ $contract->reference }} within {{ $hours }} hours, so the offer has lapsed. We've recorded that you're not interested in it.</p>
@include('emails.hr._summary')
<p style="margin:0;">If this is a mistake and you're still interested, please contact {{ config('company.name') }}. We can issue a new contract.</p>
@endsection
