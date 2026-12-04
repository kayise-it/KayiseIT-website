@extends('emails.hr._layout')
@section('title', 'Your employment contract')
@section('subtitle', 'Please respond within '.$hours.' hours')
@section('body')
<p style="margin:0 0 16px 0;color:#263a57;font-size:16px;">Hello {{ $employee->first_name }},</p>
<p style="margin:0 0 12px 0;">KAYISE IT has approved and issued your contract of employment. Please read it carefully, then accept or decline it online.</p>
@include('emails.hr._summary')
<p style="margin:0 0 6px 0;"><strong style="color:#b45309;">Respond by {{ $contract->expires_at->timezone(config('app.timezone'))->format('l j F Y \a\t H:i') }}.</strong> If we don't hear from you within {{ $hours }} hours, the offer lapses and we'll take it that you're not interested.</p>
@include('emails.hr._button', ['url' => $url, 'label' => 'Review and respond'])
<p style="margin:16px 0 0 0;font-size:13px;color:#718096;">You can also sign in to the KAYISE IT staff dashboard and open <strong>My profile → My contract</strong>.</p>
@endsection
