<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Registration Confirmed – KAYISE IT</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f6f5;font-family:{{ \App\Support\Letterhead::fontStack('email') }};">

    <!-- Wrapper -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f0f4ff;padding:40px 16px;">
        <tr>
            <td align="center">

                <!-- Card -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background-color:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(26,38,87,0.10);">

                    <!-- Header -->
                    @include('emails.partials.letterhead_header', [
                        'emailHeading' => 'Registration Confirmed!',
                        'emailSubtitle' => "We've received your interest — we'll be in touch soon.",
                    ])

                    <!-- Body -->
                    <tr>
                        <td style="padding:36px 40px;">

                            <p style="margin:0 0 20px 0;color:#263a57;font-size:16px;line-height:1.6;">
                                Dear <strong>{{ $person->name }}</strong>,
                            </p>
                            <p style="margin:0 0 24px 0;color:#4a5568;font-size:15px;line-height:1.7;">
                                Thank you for registering your interest in the <strong style="color:#183ea4;">{{ $person->program->name ?? 'KAYISE IT' }}</strong> programme.
                                We're excited to have you on board and will keep you updated as the programme develops.
                            </p>

                            <!-- Details box -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f0f4ff;border-radius:8px;margin-bottom:28px;overflow:hidden;">
                                <tr>
                                    <td style="padding:20px 24px;">
                                        <p style="margin:0 0 14px 0;color:#183ea4;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;">Your Registration Details</p>
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding:6px 0;color:#718096;font-size:13px;width:40%;">Full Name</td>
                                                <td style="padding:6px 0;color:#263a57;font-size:13px;font-weight:600;">{{ $person->full_name }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:6px 0;color:#718096;font-size:13px;border-top:1px solid #dce7ff;">ID Number</td>
                                                <td style="padding:6px 0;color:#263a57;font-size:13px;font-weight:600;border-top:1px solid #dce7ff;">{{ $person->id_number }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:6px 0;color:#718096;font-size:13px;border-top:1px solid #dce7ff;">Programme</td>
                                                <td style="padding:6px 0;color:#263a57;font-size:13px;font-weight:600;border-top:1px solid #dce7ff;">{{ $person->program->name ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:6px 0;color:#718096;font-size:13px;border-top:1px solid #dce7ff;">Location</td>
                                                <td style="padding:6px 0;color:#263a57;font-size:13px;font-weight:600;border-top:1px solid #dce7ff;">{{ $person->location_name }} ({{ $person->location_type_label }}), {{ $person->province }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 16px 0;color:#4a5568;font-size:15px;line-height:1.7;">
                                Our team will reach out to you via email at <strong>{{ $person->email }}</strong> or on <strong>{{ $person->cellphone }}</strong>
                                with more details about next steps and intake dates.
                            </p>
                            <p style="margin:0 0 28px 0;color:#4a5568;font-size:15px;line-height:1.7;">
                                In the meantime, feel free to explore our website to learn more about what KAYISE IT has to offer.
                            </p>

                            <!-- CTA Button -->
                            <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 auto 8px auto;">
                                <tr>
                                    <td style="background-color:#183ea4;border-radius:8px;text-align:center;">
                                        <a href="https://kayiseit.co.za" style="display:inline-block;padding:14px 36px;color:#ffffff;font-size:15px;font-weight:700;text-decoration:none;letter-spacing:0.2px;">Visit Our Website</a>
                                    </td>
                                </tr>
                            </table>

                        </td>
                    </tr>

                    <!-- Footer -->
                    @include('emails.partials.letterhead_footer', ['footerNote' => 'This is an automated message. Please do not reply directly to this email. You are receiving this because you registered on our website.'])

                </table>
                <!-- End Card -->

            </td>
        </tr>
    </table>

</body>
</html>
