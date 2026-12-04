@extends('emails.hr._layout')
@section('title', 'Reminder: your contract is waiting')
@section('subtitle', 'The offer closes soon')
@section('body')
<p style="margin:0 0 16px 0;color:#263a57;font-size:16px;">Hello {{ $employee->first_name }},</p>
<p style="margin:0 0 12px 0;">We haven't received your response to contract {{ $contract->reference }} yet. The offer closes on <strong>{{ $contract->expires_at->timezone(config('app.timezone'))->format('l j F Y \a\t H:i') }}</strong>. After that, we'll take it that you're not interested.</p>
<p style="margin:0;">Use the new link below. The link in the earlier email no longer works.</p>
@include('emails.hr._button', ['url' => $url, 'label' => 'Review and respond'])
@endsection
