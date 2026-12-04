<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Complete your staff registration – KAYISE IT</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f6f5;font-family:{{ \App\Support\Letterhead::fontStack('email') }};">

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f0f4ff;padding:40px 16px;">
        <tr>
            <td align="center">

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background-color:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(26,38,87,0.10);">

                    @include('emails.partials.letterhead_header', [
                        'emailHeading' => 'Staff Registration',
                        'emailSubtitle' => 'Complete your details to join the KAYISE IT team.',
                    ])

                    <tr>
                        <td style="padding:36px 40px;">

                            <p style="margin:0 0 20px 0;color:#263a57;font-size:16px;line-height:1.6;">
                                Hello,
                            </p>
                            <p style="margin:0 0 24px 0;color:#4a5568;font-size:15px;line-height:1.7;">
                                You have been invited to register as a KAYISE IT staff member. Please use the button below to complete your registration form and set up your account.
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f0f4ff;border-radius:8px;margin-bottom:28px;overflow:hidden;">
                                <tr>
                                    <td style="padding:20px 24px;">
                                        <p style="margin:0 0 8px 0;color:#183ea4;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;">Your invite</p>
                                        <p style="margin:0;color:#263a57;font-size:14px;"><strong>Email:</strong> {{ $invite->email }}</p>
                                        <p style="margin:8px 0 0 0;color:#718096;font-size:13px;">This link expires on {{ $invite->expires_at->format('d M Y') }}.</p>
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 auto 24px auto;">
                                <tr>
                                    <td style="background-color:#183ea4;border-radius:8px;text-align:center;">
                                        <a href="{{ $invite->registrationUrl() }}" style="display:inline-block;padding:14px 36px;color:#ffffff;font-size:15px;font-weight:700;text-decoration:none;letter-spacing:0.2px;">Complete registration</a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0;color:#718096;font-size:13px;line-height:1.6;">
                                If the button does not work, copy and paste this link into your browser:<br>
                                <a href="{{ $invite->registrationUrl() }}" style="color:#183ea4;word-break:break-all;">{{ $invite->registrationUrl() }}</a>
                            </p>

                        </td>
                    </tr>

                    @include('emails.partials.letterhead_footer', ['footerNote' => 'This is an automated message. Please do not reply directly to this email.'])

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
