@extends('emails.hr._layout')
@section('title', 'Your contract is ready')
@section('subtitle', $contract->reference)
@section('body')
<p style="margin:0 0 16px 0;color:#263a57;font-size:16px;">Hello {{ $employee->first_name }},</p>
<p style="margin:0 0 12px 0;">A new employment contract has been generated for you ({{ $contract->reference }}, {{ $contract->job_title_name }}).</p>
<p style="margin:0 0 12px 0;">Sign in with your Kayise IT email, open <strong>My profile → My contract</strong>, and download the contract. When it is issued you can sign it online from that same page.</p>
@include('emails.hr._button', ['url' => $url, 'label' => 'Open my contract'])
@endsection
