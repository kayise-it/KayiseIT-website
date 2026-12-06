<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign-in code</title>
</head>
<body style="margin:0;padding:24px;background:#f4f6f5;font-family:Arial,sans-serif;color:#263a57;">
    <p style="margin:0 0 16px;">Hello {{ $user->name }},</p>
    <p style="margin:0 0 16px;">Use this code to finish signing in. It expires in {{ (int) config('security.two_factor_expires_minutes', 10) }} minutes.</p>
    <p style="margin:0 0 16px;font-size:28px;letter-spacing:6px;font-weight:700;">{{ $code }}</p>
    <p style="margin:0;color:#4a5568;">If you did not try to sign in, you can ignore this email.</p>
</body>
</html>
