<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
</head>
<body style="margin:0;padding:0;background:#f4f6f5;font-family:{{ \App\Support\Letterhead::fontStack('email') }};">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f5;padding:24px 12px;border-collapse:collapse;">
<tr><td align="center" style="border:0;padding:0;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:640px;background:#ffffff;border-collapse:collapse;">
    @include('emails.partials.letterhead_header', ['emailHeading' => 'Invoice'])
    <tr>
        <td style="padding:8px 32px 24px 32px;border:0;font-size:14px;color:#1a1a1a;">
            <p style="margin:0 0 12px 0;text-align:right;">
                Date: {{ $quotation->created_at }}<br>
                Invoice Number: {{ $quotation->quotation_no }}
            </p>
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr>
                        <th style="padding:6px;border:1px solid #cccccc;background:#f3f4f6;text-align:left;">Description</th>
                        <th style="padding:6px;border:1px solid #cccccc;background:#f3f4f6;text-align:left;">Quantity</th>
                        <th style="padding:6px;border:1px solid #cccccc;background:#f3f4f6;text-align:left;">Unit Price</th>
                        <th style="padding:6px;border:1px solid #cccccc;background:#f3f4f6;text-align:left;">Total Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td style="padding:6px;border:1px solid #cccccc;">{{ $item->name }}</td>
                            <td style="padding:6px;border:1px solid #cccccc;">1</td>
                            <td style="padding:6px;border:1px solid #cccccc;">{{ $item->price }}</td>
                            <td style="padding:6px;border:1px solid #cccccc;">{{ $item->price }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="padding:6px;border:1px solid #cccccc;text-align:right;">Total</td>
                        <td style="padding:6px;border:1px solid #cccccc;">{{ $quotation->total_price }}</td>
                    </tr>
                </tfoot>
            </table>
        </td>
    </tr>
    @include('emails.partials.letterhead_footer', ['footerNote' => 'Thank you for your business.'])
</table>
</td></tr>
</table>
</body>
</html>
