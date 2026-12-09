<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Claim your staff profile – KAYISE IT</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f6f5;font-family:{{ \App\Support\Letterhead::fontStack('email') }};">

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f5;padding:40px 16px;">
        <tr>
            <td align="center">

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background-color:#ffffff;border-radius:12px;overflow:hidden;">

                    @include('emails.partials.letterhead_header', [
                        'emailHeading' => 'Claim your profile',
                        'emailSubtitle' => 'Choose a password to open the KAYISE IT staff dashboard.',
                    ])

                    <tr>
                        <td style="padding:32px 32px 8px 32px;font-family:{{ \App\Support\Letterhead::fontStack('email') }};">

                            <p style="margin:0 0 16px 0;color:#263a57;font-size:16px;line-height:1.6;">
                                Hello {{ $employee->first_name }},
                            </p>
                            <p style="margin:0 0 24px 0;color:#4a5568;font-size:15px;line-height:1.7;">
                                Your KAYISE IT staff profile is ready. Use the button below to choose a password and claim it. Sign in afterwards with your work email.
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f5;border-radius:8px;margin-bottom:24px;">
                                <tr>
                                    <td style="padding:16px 24px;">
                                        <p style="margin:0 0 8px 0;color:#183ea4;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;">Your login</p>
                                        <p style="margin:0;color:#263a57;font-size:14px;"><strong>Work email:</strong> {{ $employee->email }}</p>
                                        @if(!empty($deliveryEmail) && strcasecmp($deliveryEmail, (string) $employee->email) !== 0)
                                            <p style="margin:8px 0 0 0;color:#263a57;font-size:14px;"><strong>This message was sent to:</strong> {{ $deliveryEmail }}</p>
                                        @endif
                                        @if($employee->job_title)
                                            <p style="margin:8px 0 0 0;color:#263a57;font-size:14px;"><strong>Role:</strong> {{ $employee->job_title }}</p>
                                        @endif
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 auto 24px auto;">
                                <tr>
                                    <td style="background-color:#183ea4;border-radius:8px;text-align:center;">
                                        <a href="{{ $claimUrl }}" style="display:inline-block;padding:14px 32px;color:#ffffff;font-size:15px;font-weight:700;text-decoration:none;">Claim your profile</a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 8px 0;color:#718096;font-size:13px;line-height:1.6;">
                                If the button does not open, copy this link into your browser:<br>
                                <a href="{{ $claimUrl }}" style="color:#183ea4;word-break:break-all;">{{ $claimUrl }}</a>
                            </p>
                            <p style="margin:0;color:#718096;font-size:13px;line-height:1.6;">
                                This link works once. If you did not expect it, you can ignore this email.
                            </p>

                        </td>
                    </tr>

                    @include('emails.partials.letterhead_footer', ['footerNote' => 'This is an automated message from KAYISE IT. Please do not reply directly to this email.'])

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
