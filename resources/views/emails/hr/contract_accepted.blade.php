@extends('emails.hr._layout')
@section('title', 'Contract accepted')
@section('subtitle', 'Confirmation of your digital signature')
@section('body')
<p style="margin:0 0 16px 0;color:#263a57;font-size:16px;">Hello {{ $employee->first_name }},</p>
<p style="margin:0 0 12px 0;">This confirms that you accepted your contract of employment with KAYISE IT. Your signed copy is attached as a PDF. Please keep it for your records.</p>
@include('emails.hr._summary')
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e2e8f0;border-radius:8px;">
<tr><td style="padding:14px 18px;font-size:13px;color:#4a5568;line-height:1.7;">
    <strong>Signed as:</strong> {{ $contract->signed_name }}<br>
    <strong>Date and time:</strong> {{ $contract->responded_at->timezone(config('app.timezone'))->format('j F Y H:i:s') }}<br>
    <strong>IP address:</strong> {{ $contract->signed_ip }}<br>
    <strong>Approved for the Company by:</strong> {{ $contract->approved_by_name }} on {{ $contract->approved_at->format('j F Y') }}<br>
    <strong>Document fingerprint:</strong> <span style="font-family:monospace;font-size:11px;word-break:break-all;">{{ $contract->content_hash }}</span>
</td></tr></table>
<p style="margin:16px 0 0 0;">If you didn't accept this contract yourself, please contact us immediately.</p>
@endsection
