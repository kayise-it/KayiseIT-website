@extends('emails.hr._layout')
@section('title', 'Finish your profile')
@section('subtitle', 'Two weeks to complete onboarding')
@section('body')
<p style="margin:0 0 16px 0;color:#263a57;font-size:16px;">Hello {{ $employee->first_name }},</p>
<p style="margin:0 0 12px 0;">Please finish these items by <strong>{{ $deadline->format('l j F Y') }}</strong>:</p>
<ul style="margin:0 0 16px 20px;padding:0;">
    @foreach($items as $item)
        <li style="margin:0 0 6px 0;">{{ $item }}</li>
    @endforeach
</ul>
<p style="margin:0 0 12px 0;">You will get this reminder once a day until everything is done, or until that date passes.</p>
@include('emails.hr._button', ['url' => $url, 'label' => 'Open your profile'])
@endsection
