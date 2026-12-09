@extends('emails.hr._layout')
@section('title', 'Upload your documents')
@section('subtitle', 'These files are still missing from your staff file')
@section('body')
<p style="margin:0 0 16px 0;color:#263a57;font-size:16px;">Hello {{ $employee->first_name }},</p>
<p style="margin:0 0 12px 0;">Please upload the documents still missing from your KAYISE IT staff file:</p>
<ul style="margin:0 0 16px 20px;padding:0;">
    @foreach($items as $item)
        <li style="margin:0 0 6px 0;">{{ $item }}</li>
    @endforeach
</ul>
<p style="margin:0 0 12px 0;">You will get this email every day until all of them are uploaded. Once they are on file, these reminders stop.</p>
@include('emails.hr._button', ['url' => $url, 'label' => 'Upload documents'])
@endsection
