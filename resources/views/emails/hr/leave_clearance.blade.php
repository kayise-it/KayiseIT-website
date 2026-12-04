@extends('emails.hr._layout')
@section('title', 'Leave approved')
@section('subtitle', 'Clearance '.$leave->clearance_reference)
@section('body')
<p style="margin:0 0 16px 0;color:#263a57;font-size:16px;">Hello {{ $employee->first_name }},</p>
<p style="margin:0 0 12px 0;">Your leave has been approved. Your clearance letter is attached.</p>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f0f4ff;border-radius:8px;margin:18px 0;">
<tr><td style="padding:16px 20px;color:#263a57;font-size:14px;line-height:1.8;">
    <strong>Type:</strong> {{ $leave->typeLabel() }}<br>
    <strong>From:</strong> {{ $leave->start_date->format('l j F Y') }}<br>
    <strong>To:</strong> {{ $leave->end_date->format('l j F Y') }}<br>
    <strong>Working days:</strong> {{ rtrim(rtrim((string) $leave->days, '0'), '.') }}<br>
    <strong>Approved by:</strong> {{ $leave->decided_by_name }}
</td></tr></table>
<p style="margin:0;">Enjoy your time away.</p>
@endsection
