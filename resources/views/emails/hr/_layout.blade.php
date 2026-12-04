<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>@yield('title') – KAYISE IT</title></head>
<body style="margin:0;padding:0;background-color:#f4f6f5;font-family:{{ \App\Support\Letterhead::fontStack('email') }};">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f5;padding:40px 16px;">
<tr><td align="center">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background-color:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(17,17,17,0.08);">
    @include('emails.partials.letterhead_header')
    <tr><td style="padding:8px 32px 28px 32px;color:#1f2933;font-size:15px;line-height:1.6;font-family:{{ \App\Support\Letterhead::fontStack('email') }};">
        @yield('body')
    </td></tr>
    @include('emails.partials.letterhead_footer', ['footerNote' => "This is an automated message from the KAYISE IT staff system. Please don't reply to it directly."])
</table>
</td></tr>
</table>
</body>
</html>
